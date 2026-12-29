<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index(Request $request)
    {
        return $this->renderPos($request, 'langsung');
    }

    public function pesanan(Request $request)
    {
        return $this->renderPos($request, 'aplikasi');
    }

    private function renderPos(Request $request, string $activeTab)
    {
        $searchProduk = trim((string) $request->query('q_produk', ''));
        $kategori = (string) $request->query('kategori', 'Semua');
        $searchPesanan = trim((string) $request->query('q_pesanan', ''));

        $produkQuery = Barang::query();
        if ($searchProduk !== '') {
            $produkQuery->where(function ($q) use ($searchProduk) {
                $q->where('nama_barang', 'like', "%{$searchProduk}%")
                  ->orWhere('kode_barang', 'like', "%{$searchProduk}%");
            });
        }
        if ($kategori !== '' && $kategori !== 'Semua') {
            $produkQuery->where('kategori', $kategori);
        }
        $barang = $produkQuery->orderBy('nama_barang')->get();

        $pesananQuery = Transaksi::with(['pelanggan', 'kasir', 'detail.barang'])
            ->where('jalur', 'aplikasi')
            ->orderByRaw("CASE WHEN status = 'menunggu' THEN 0 WHEN status = 'selesai' THEN 1 ELSE 2 END")
            ->orderByDesc('created_at');

        if ($searchPesanan !== '') {
            $pesananQuery->where(function ($q) use ($searchPesanan) {
                $q->where('kode_transaksi', 'like', "%{$searchPesanan}%")
                  ->orWhereHas('pelanggan', function ($pq) use ($searchPesanan) {
                      $pq->where('nama', 'like', "%{$searchPesanan}%")
                         ->orWhere('kode_akun', 'like', "%{$searchPesanan}%");
                  });
            });
        }

        $pesananAplikasi = $pesananQuery->get();
        $menungguCount = Transaksi::where('jalur', 'aplikasi')
            ->where('status', 'menunggu')
            ->count();

        $selectedId = $request->query('detail');
        $selectedPesanan = $selectedId
            ? $pesananAplikasi->firstWhere('id', (int) $selectedId)
            : $pesananAplikasi->firstWhere('status', 'menunggu') ?? $pesananAplikasi->first();

        return view('kasir.index', compact(
            'activeTab',
            'barang',
            'searchProduk',
            'kategori',
            'pesananAplikasi',
            'searchPesanan',
            'menungguCount',
            'selectedPesanan'
        ));
    }

    public function storeLangsung(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.barang_id' => ['required', 'integer', 'exists:barang,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1', 'max:999'],
            'uang_tunai' => ['required', 'integer', 'min:0'],
        ], [
            'items.required' => 'Pilih minimal 1 produk untuk transaksi.',
            'uang_tunai.required' => 'Masukkan nominal uang tunai.',
        ]);

        $grouped = [];
        foreach ($validated['items'] as $row) {
            $id = (int) $row['barang_id'];
            $grouped[$id] = ($grouped[$id] ?? 0) + (int) $row['jumlah'];
        }

        try {
            $transaksi = DB::transaction(function () use ($grouped, $validated) {
                $produkMap = Barang::whereIn('id', array_keys($grouped))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $total = 0;
                $details = [];

                foreach ($grouped as $barangId => $qty) {
                    $barang = $produkMap->get($barangId);
                    if (! $barang) {
                        throw new \RuntimeException('Produk tidak ditemukan.');
                    }
                    if ($barang->stok < $qty) {
                        throw new \RuntimeException("Stok {$barang->nama_barang} tidak mencukupi (sisa {$barang->stok} {$barang->satuan}).");
                    }

                    $subtotal = $barang->harga * $qty;
                    $total += $subtotal;
                    $details[] = [
                        'barang' => $barang,
                        'jumlah' => $qty,
                        'harga_satuan' => $barang->harga,
                        'subtotal' => $subtotal,
                    ];
                }

                $tunai = (int) $validated['uang_tunai'];
                if ($tunai < $total) {
                    throw new \RuntimeException('Uang tunai kurang dari total bayar (Rp ' . number_format($total, 0, ',', '.') . ').');
                }

                $trx = Transaksi::create([
                    'kode_transaksi' => Transaksi::generateKodeTransaksi('langsung'),
                    'user_id' => null,
                    'kasir_id' => Auth::id(),
                    'tanggal' => Carbon::today()->toDateString(),
                    'jalur' => 'langsung',
                    'total_bayar' => $total,
                    'uang_tunai' => $tunai,
                    'kembalian' => $tunai - $total,
                    'status' => 'selesai',
                ]);

                foreach ($details as $d) {
                    DetailTransaksi::create([
                        'transaksi_id' => $trx->id,
                        'barang_id' => $d['barang']->id,
                        'jumlah' => $d['jumlah'],
                        'harga_satuan' => $d['harga_satuan'],
                        'subtotal' => $d['subtotal'],
                    ]);

                    // Kurangi stok secara atomik
                    $d['barang']->decrement('stok', $d['jumlah']);
                }

                return $trx;
            });
        } catch (\RuntimeException $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'ok' => true,
            'message' => "Transaksi {$transaksi->kode_transaksi} berhasil disimpan.",
            'struk_url' => route('kasir.struk', $transaksi),
            'kode_transaksi' => $transaksi->kode_transaksi,
        ]);
    }

    public function konfirmasiAplikasi(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'uang_tunai' => ['required', 'integer', 'min:0'],
        ], [
            'uang_tunai.required' => 'Masukkan nominal uang tunai terlebih dahulu.',
        ]);

        try {
            DB::transaction(function () use ($transaksi, $validated) {
                $trx = Transaksi::with('detail')
                    ->where('id', $transaksi->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($trx->jalur !== 'aplikasi' || $trx->status !== 'menunggu') {
                    throw new \RuntimeException('Pesanan ini sudah diproses atau tidak berstatus menunggu.');
                }

                $tunai = (int) $validated['uang_tunai'];
                if ($tunai < $trx->total_bayar) {
                    throw new \RuntimeException('Uang tunai kurang dari total tagihan (Rp ' . number_format($trx->total_bayar, 0, ',', '.') . ').');
                }

                $barangIds = $trx->detail->pluck('barang_id')->all();
                $produkMap = Barang::whereIn('id', $barangIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($trx->detail as $detail) {
                    $barang = $produkMap->get($detail->barang_id);
                    if (! $barang) {
                        throw new \RuntimeException('Salah satu produk pada pesanan tidak ditemukan.');
                    }
                    if ($barang->stok < $detail->jumlah) {
                        throw new \RuntimeException("Stok {$barang->nama_barang} tidak mencukupi (sisa {$barang->stok} {$barang->satuan}, dibutuhkan {$detail->jumlah}).");
                    }
                }

                foreach ($trx->detail as $detail) {
                    $produkMap->get($detail->barang_id)->decrement('stok', $detail->jumlah);
                }

                $trx->update([
                    'kasir_id' => Auth::id(),
                    'uang_tunai' => $tunai,
                    'kembalian' => $tunai - $trx->total_bayar,
                    'status' => 'selesai',
                ]);
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('kasir.pesanan', ['detail' => $transaksi->id])
                ->with('error', $e->getMessage());
        }

        return redirect()->route('kasir.struk', $transaksi);
    }

    public function batalAplikasi(Transaksi $transaksi)
    {
        if ($transaksi->jalur !== 'aplikasi' || $transaksi->status !== 'menunggu') {
            return back()->with('error', 'Hanya pesanan aplikasi berstatus menunggu yang dapat dibatalkan.');
        }

        $transaksi->update([
            'kasir_id' => Auth::id(),
            'status' => 'dibatalkan',
        ]);

        return redirect()->route('kasir.pesanan')
            ->with('success', "Pesanan {$transaksi->kode_transaksi} telah dibatalkan.");
    }

    public function struk(Transaksi $transaksi)
    {
        $transaksi->load(['detail.barang', 'pelanggan', 'kasir']);

        return view('kasir.struk', compact('transaksi'));
    }
}
