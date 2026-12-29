<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\LaporanKeuangan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OwnerController extends Controller
{
    public function index(Request $request)
    {
        $activeTab = (string) $request->query('tab', 'pembelian');
        $allowedTabs = ['pembelian', 'grafik', 'stok', 'keuangan'];
        if (! in_array($activeTab, $allowedTabs, true)) {
            $activeTab = 'pembelian';
        }

        // KPI Header
        $totalPendapatan = (int) Transaksi::where('status', 'selesai')->sum('total_bayar');
        $totalTransaksi = Transaksi::where('status', 'selesai')->count();
        $sisaStokTotal = (int) Barang::sum('stok');
        $stokKritisCount = Barang::where('stok', '<=', 10)->count();

        // Tab Laporan Pembelian (Filter periode & pencarian)
        $tglMulai = $request->query('tgl_mulai');
        $tglSelesai = $request->query('tgl_selesai');
        $qPembelian = trim((string) $request->query('q_pembelian', ''));

        $pembelianQuery = Transaksi::with(['pelanggan', 'kasir', 'detail.barang'])
            ->where('status', 'selesai');

        if ($tglMulai) {
            $pembelianQuery->whereDate('tanggal', '>=', $tglMulai);
        }
        if ($tglSelesai) {
            $pembelianQuery->whereDate('tanggal', '<=', $tglSelesai);
        }
        if ($qPembelian !== '') {
            $pembelianQuery->where(function ($q) use ($qPembelian) {
                $q->where('kode_transaksi', 'like', "%{$qPembelian}%")
                  ->orWhere('jalur', 'like', "%{$qPembelian}%")
                  ->orWhereHas('pelanggan', fn ($pq) => $pq->where('nama', 'like', "%{$qPembelian}%"))
                  ->orWhereHas('kasir', fn ($kq) => $kq->where('nama', 'like', "%{$qPembelian}%"));
            });
        }

        $pembelian = $pembelianQuery->orderByDesc('tanggal')->orderByDesc('id')->get();
        $pendapatanTerfilter = (int) $pembelian->sum('total_bayar');

        // Tab Grafik Penjualan (Chart.js)
        $topProduk = DetailTransaksi::select('barang_id', DB::raw('SUM(jumlah) as total_terjual'))
            ->whereHas('transaksi', fn ($q) => $q->where('status', 'selesai'))
            ->groupBy('barang_id')
            ->orderByDesc('total_terjual')
            ->with('barang')
            ->limit(5)
            ->get();

        $topLabels = $topProduk->map(fn ($r) => $r->barang?->nama_barang ?? 'Produk')->values();
        $topData = $topProduk->map(fn ($r) => (int) $r->total_terjual)->values();

        $jalurAplikasiCount = Transaksi::where('status', 'selesai')->where('jalur', 'aplikasi')->count();
        $jalurLangsungCount = Transaksi::where('status', 'selesai')->where('jalur', 'langsung')->count();

        // Tab Monitoring Sisa Barang
        $statusStok = (string) $request->query('status_stok', 'semua');
        $qStok = trim((string) $request->query('q_stok', ''));

        $stokQuery = Barang::query();
        if ($statusStok === 'aman') {
            $stokQuery->where('stok', '>', 10);
        } elseif ($statusStok === 'kritis') {
            $stokQuery->where('stok', '<=', 10);
        }
        if ($qStok !== '') {
            $stokQuery->where(function ($q) use ($qStok) {
                $q->where('nama_barang', 'like', "%{$qStok}%")
                  ->orWhere('kode_barang', 'like', "%{$qStok}%")
                  ->orWhere('kategori', 'like', "%{$qStok}%");
            });
        }
        $stokBarang = $stokQuery->orderBy('stok', 'asc')->get();

        // Tab Laporan Keuangan
        $laporanKeuangan = LaporanKeuangan::with('pembuat')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();
        $totalPengeluaran = (int) $laporanKeuangan->sum('pengeluaran');
        $labaBersihTotal = $totalPendapatan - $totalPengeluaran;

        return view('owner.index', compact(
            'activeTab',
            'totalPendapatan',
            'totalTransaksi',
            'sisaStokTotal',
            'stokKritisCount',
            'pembelian',
            'pendapatanTerfilter',
            'tglMulai',
            'tglSelesai',
            'qPembelian',
            'topLabels',
            'topData',
            'jalurAplikasiCount',
            'jalurLangsungCount',
            'stokBarang',
            'statusStok',
            'qStok',
            'laporanKeuangan',
            'totalPengeluaran',
            'labaBersihTotal'
        ));
    }

    public function cetakPembelian(Request $request)
    {
        $tglMulai = $request->query('tgl_mulai');
        $tglSelesai = $request->query('tgl_selesai');
        $qPembelian = trim((string) $request->query('q_pembelian', ''));

        $query = Transaksi::with(['pelanggan', 'kasir', 'detail.barang'])->where('status', 'selesai');
        if ($tglMulai) {
            $query->whereDate('tanggal', '>=', $tglMulai);
        }
        if ($tglSelesai) {
            $query->whereDate('tanggal', '<=', $tglSelesai);
        }
        if ($qPembelian !== '') {
            $query->where(function ($q) use ($qPembelian) {
                $q->where('kode_transaksi', 'like', "%{$qPembelian}%")
                  ->orWhere('jalur', 'like', "%{$qPembelian}%");
            });
        }

        $pembelian = $query->orderByDesc('tanggal')->orderByDesc('id')->get();
        $pendapatanTerfilter = (int) $pembelian->sum('total_bayar');

        return view('print.pembelian', compact('pembelian', 'pendapatanTerfilter', 'tglMulai', 'tglSelesai'));
    }

    public function cetakStok(Request $request)
    {
        $statusStok = (string) $request->query('status_stok', 'semua');
        $query = Barang::query();
        if ($statusStok === 'aman') {
            $query->where('stok', '>', 10);
        } elseif ($statusStok === 'kritis') {
            $query->where('stok', '<=', 10);
        }
        $stokBarang = $query->orderBy('stok', 'asc')->get();

        return view('print.stok', compact('stokBarang', 'statusStok'));
    }

    public function cetakKeuangan()
    {
        $laporanKeuangan = LaporanKeuangan::with('pembuat')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();
        $totalPemasukan = (int) Transaksi::where('status', 'selesai')->sum('total_bayar');
        $totalPengeluaran = (int) $laporanKeuangan->sum('pengeluaran');
        $labaBersihTotal = $totalPemasukan - $totalPengeluaran;

        return view('print.keuangan', compact('laporanKeuangan', 'totalPemasukan', 'totalPengeluaran', 'labaBersihTotal'));
    }
}
