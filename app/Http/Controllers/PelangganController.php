<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Favorit;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $favoritIds = Favorit::where('user_id', $user->id)->pluck('barang_id')->all();

        $search = trim((string) $request->query('q', ''));
        $filter = (string) $request->query('filter', 'semua');
        $sort = (string) $request->query('sort', 'default');

        $query = Barang::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        switch ($filter) {
            case 'terlaris':
                $query->where('is_terlaris', true);
                break;
            case 'favorit':
                $query->whereIn('id', $favoritIds ?: [0]);
                break;
            case 'terbatas':
                $query->where('stok', '<=', 10);
                break;
            case 'Bakso':
            case 'Nugget':
            case 'Dimsum':
            case 'Sosis':
            case 'Lainnya':
                $query->where('kategori', $filter);
                break;
        }

        match ($sort) {
            'harga_asc' => $query->orderBy('harga', 'asc'),
            'harga_desc' => $query->orderBy('harga', 'desc'),
            'nama_asc' => $query->orderBy('nama_barang', 'asc'),
            'stok_desc' => $query->orderBy('stok', 'desc'),
            default => $query->orderByDesc('is_terlaris')->orderBy('nama_barang', 'asc'),
        };

        $barang = $query->get();

        $pesananMenungguCount = Transaksi::where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->count();

        $activeTab = $request->routeIs('pelanggan.pesanan') ? 'pesanan' : 'menu';
        $pesanan = Transaksi::with(['detail.barang'])
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        return view('pelanggan.index', compact(
            'barang',
            'favoritIds',
            'search',
            'filter',
            'sort',
            'pesananMenungguCount',
            'pesanan',
            'activeTab'
        ));
    }

    public function pesanan(Request $request)
    {
        return $this->index($request);
    }

    public function toggleFavorit(Request $request, Barang $barang)
    {
        $user = Auth::user();
        $existing = Favorit::where('user_id', $user->id)
            ->where('barang_id', $barang->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $isFavorit = false;
            $message = $barang->nama_barang . ' dihapus dari favorit.';
        } else {
            Favorit::create([
                'user_id' => $user->id,
                'barang_id' => $barang->id,
            ]);
            $isFavorit = true;
            $message = $barang->nama_barang . ' ditambahkan ke favorit.';
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'favorit' => $isFavorit,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.barang_id' => ['required', 'integer', 'exists:barang,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1', 'max:999'],
        ], [
            'items.required' => 'Keranjang belanja masih kosong.',
            'items.min' => 'Tambahkan minimal 1 produk sebelum checkout.',
        ]);

        // Gabungkan duplikat barang_id agar validasi stok akurat
        $grouped = [];
        foreach ($validated['items'] as $row) {
            $id = (int) $row['barang_id'];
            $grouped[$id] = ($grouped[$id] ?? 0) + (int) $row['jumlah'];
        }

        try {
            $transaksi = DB::transaction(function () use ($grouped) {
                $barangIds = array_keys($grouped);
                $produkMap = Barang::whereIn('id', $barangIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $total = 0;
                $detailPayloads = [];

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

                    $detailPayloads[] = [
                        'barang_id' => $barang->id,
                        'jumlah' => $qty,
                        'harga_satuan' => $barang->harga,
                        'subtotal' => $subtotal,
                    ];
                }

                $trx = Transaksi::create([
                    'kode_transaksi' => Transaksi::generateKodeTransaksi('aplikasi'),
                    'user_id' => Auth::id(),
                    'kasir_id' => null,
                    'tanggal' => Carbon::today()->toDateString(),
                    'jalur' => 'aplikasi',
                    'total_bayar' => $total,
                    'uang_tunai' => 0,
                    'kembalian' => 0,
                    'status' => 'menunggu',
                ]);

                foreach ($detailPayloads as $payload) {
                    $payload['transaksi_id'] = $trx->id;
                    DetailTransaksi::create($payload);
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
            'message' => 'Pesanan berhasil dibuat! Silakan bayar di kasir dengan kode ' . $transaksi->kode_transaksi,
            'kode_transaksi' => $transaksi->kode_transaksi,
            'redirect' => route('pelanggan.pesanan'),
        ]);
    }

    public function batalPesanan(Transaksi $transaksi)
    {
        if ($transaksi->user_id !== Auth::id()) {
            abort(403, 'Anda tidak dapat membatalkan pesanan milik pelanggan lain.');
        }

        if ($transaksi->status !== 'menunggu') {
            return back()->with('error', 'Pesanan yang sudah diproses atau dibatalkan tidak bisa diubah.');
        }

        $transaksi->update(['status' => 'dibatalkan']);

        return redirect()->route('pelanggan.pesanan')
            ->with('success', "Pesanan {$transaksi->kode_transaksi} berhasil dibatalkan.");
    }
}
