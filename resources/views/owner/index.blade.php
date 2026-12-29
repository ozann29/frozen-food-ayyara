@extends('layouts.app')

@section('title', 'Owner Dashboard')

@push('styles')
<style>
    .kpi-card {
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 18px 20px;
        box-shadow: var(--shadow-card);
        height: 100%;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }
    .kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lift);
    }
    .kpi-icon-ring {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.32rem;
        flex-shrink: 0;
    }
    .kpi-label {
        font-size: 0.74rem;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 2px;
    }
    .kpi-value {
        font-size: 1.38rem;
        font-weight: 800;
        color: var(--ink);
        font-variant-numeric: tabular-nums;
        line-height: 1.15;
    }
</style>
@endpush

@section('topbar')
<header class="topbar-ayyara no-print">
    <div class="container-fluid px-3 px-lg-4 py-2">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <a href="{{ route('owner.dashboard') }}" class="brand-lockup">
                <span class="brand-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="2" x2="12" y2="22"/>
                        <path d="M20 12H4"/>
                        <path d="m17 7-5 5-5-5"/>
                        <path d="m17 17-5-5-5 5"/>
                    </svg>
                </span>
                <span class="d-flex flex-column">
                    <span class="brand-title">Ayyara Owner</span>
                    <span class="brand-sub">Executive View</span>
                </span>
            </a>

            <nav class="nav-pill-track">
                @php
                    $tabs = [
                        'pembelian' => ['label' => 'Laporan Pembelian', 'icon' => 'bi-receipt'],
                        'grafik' => ['label' => 'Grafik Penjualan', 'icon' => 'bi-bar-chart-fill'],
                        'stok' => ['label' => 'Monitoring Stok', 'icon' => 'bi-boxes'],
                        'keuangan' => ['label' => 'Laporan Keuangan', 'icon' => 'bi-wallet2'],
                    ];
                @endphp
                @foreach($tabs as $key => $t)
                    <a href="{{ route('owner.dashboard', ['tab' => $key]) }}"
                       class="nav-pill-link {{ $activeTab === $key ? 'active' : '' }}">
                        <i class="bi {{ $t['icon'] }}"></i>
                        <span>{{ $t['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="d-flex align-items-center gap-2">
                <div class="user-chip d-none d-lg-inline-flex">
                    <span class="user-avatar" style="background: #FFF4E8; color: #C25700;">{{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}</span>
                    <span class="lh-sm">
                        <span class="d-block fw-bold" style="font-size: 0.78rem;">{{ Auth::user()->nama }}</span>
                        <span class="d-block text-secondary" style="font-size: 0.68rem;">Owner &bull; {{ Auth::user()->kode_akun }}</span>
                    </span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-soft-muted btn-sm">
                        <i class="bi bi-box-arrow-right"></i> <span class="d-none d-md-inline">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
@endsection

@section('content')
<div class="container-fluid px-3 px-lg-4 py-3 py-md-4">

    {{-- HEADER 4 KARTU KPI --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="kpi-card">
                <span class="kpi-icon-ring" style="background: #DBEAFE; color: #0284C7;">
                    <i class="bi bi-currency-dollar"></i>
                </span>
                <div class="min-w-0">
                    <div class="kpi-label">Total Pendapatan</div>
                    <div class="kpi-value text-truncate">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="kpi-card">
                <span class="kpi-icon-ring" style="background: #DCFCE7; color: #166534;">
                    <i class="bi bi-bag-check-fill"></i>
                </span>
                <div>
                    <div class="kpi-label">Total Transaksi</div>
                    <div class="kpi-value">{{ number_format($totalTransaksi, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="kpi-card">
                <span class="kpi-icon-ring" style="background: #E0F2FE; color: #0369A1;">
                    <i class="bi bi-box-seam-fill"></i>
                </span>
                <div>
                    <div class="kpi-label">Sisa Stok</div>
                    <div class="kpi-value">{{ number_format($sisaStokTotal, 0, ',', '.') }} <span class="fs-6 fw-semibold text-secondary">pack</span></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="kpi-card">
                <span class="kpi-icon-ring" style="background: #FEE2E2; color: #991B1B;">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </span>
                <div>
                    <div class="kpi-label">Stok Kritis (&le; 10)</div>
                    <div class="kpi-value {{ $stokKritisCount > 0 ? 'text-danger' : 'text-success' }}">{{ $stokKritisCount }} <span class="fs-6 fw-semibold text-secondary">item</span></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= TAB 1: LAPORAN PEMBELIAN ================= --}}
    @if($activeTab === 'pembelian')
        <div class="card-ayyara overflow-hidden">
            <div class="p-3 border-bottom d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
                <div>
                    <h6 class="fw-extrabold mb-0" style="font-weight: 800;">Laporan Pembelian / Penjualan</h6>
                    <div class="small text-secondary">
                        Total Pendapatan Terfilter:
                        <strong class="tabular-nums" style="color: var(--sky-deep);">Rp {{ number_format($pendapatanTerfilter, 0, ',', '.') }}</strong>
                        ({{ $pembelian->count() }} transaksi)
                    </div>
                </div>

                <form action="{{ route('owner.dashboard') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2 no-print">
                    <input type="hidden" name="tab" value="pembelian">
                    <input type="date" name="tgl_mulai" value="{{ $tglMulai }}" class="form-control form-control-sm form-control-ayyara" title="Tanggal Mulai">
                    <span class="text-secondary small">s/d</span>
                    <input type="date" name="tgl_selesai" value="{{ $tglSelesai }}" class="form-control form-control-sm form-control-ayyara" title="Tanggal Selesai">
                    <input type="search" name="q_pembelian" value="{{ $qPembelian }}" class="form-control form-control-sm form-control-ayyara" placeholder="Cari kode / jalur..." style="width: 170px;">
                    <button type="submit" class="btn btn-sky btn-sm">Filter</button>
                    <a href="{{ route('owner.cetak.pembelian', ['tgl_mulai' => $tglMulai, 'tgl_selesai' => $tglSelesai, 'q_pembelian' => $qPembelian]) }}"
                       target="_blank" class="btn btn-orange btn-sm">
                        <i class="bi bi-printer-fill me-1"></i> Cetak Laporan
                    </a>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-ayyara">
                    <thead>
                        <tr>
                            <th>Kode Transaksi</th>
                            <th>Tanggal</th>
                            <th>Jalur</th>
                            <th>Pelanggan / Kasir</th>
                            <th>Rincian Item</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pembelian as $trx)
                            <tr>
                                <td class="fw-bold tabular-nums" style="color: var(--sky-deep);">{{ $trx->kode_transaksi }}</td>
                                <td class="tabular-nums small">{{ $trx->tanggal->format('d/m/Y') }}</td>
                                <td>
                                    @if($trx->jalur === 'aplikasi')
                                        <span class="pill-badge pill-app"><i class="bi bi-phone"></i> Via Aplikasi</span>
                                    @else
                                        <span class="pill-badge pill-pos"><i class="bi bi-shop"></i> Langsung</span>
                                    @endif
                                </td>
                                <td class="small">
                                    <div class="fw-semibold text-dark">{{ $trx->pelanggan?->nama ?? 'Pembeli Umum' }}</div>
                                    <div class="text-secondary">Kasir: {{ $trx->kasir?->nama ?? '-' }}</div>
                                </td>
                                <td class="small">
                                    @foreach($trx->detail as $d)
                                        <span class="d-inline-block me-2">{{ $d->barang?->nama_barang }} <strong>(&times;{{ $d->jumlah }})</strong></span>
                                    @endforeach
                                </td>
                                <td class="text-end fw-extrabold tabular-nums">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-5 text-secondary">Tidak ada data transaksi pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    {{-- ================= TAB 2: GRAFIK PENJUALAN ================= --}}
    @elseif($activeTab === 'grafik')
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <div>
                <h6 class="fw-extrabold mb-0" style="font-weight: 800;">Analitik Grafik Penjualan</h6>
                <div class="small text-secondary">Ringkasan produk terlaris &amp; distribusi jalur pembelian</div>
            </div>
            <button type="button" class="btn btn-orange btn-sm" onclick="window.print()">
                <i class="bi bi-printer-fill me-1"></i> Cetak Grafik
            </button>
        </div>

        <div class="row g-3">
            <div class="col-lg-7">
                <div class="card-ayyara p-3 p-md-4 h-100">
                    <h6 class="fw-extrabold mb-1" style="font-weight: 800;">5 Produk Terlaris</h6>
                    <div class="small text-secondary mb-3">Berdasarkan total jumlah kemasan terjual (transaksi selesai)</div>
                    <div style="height: 310px; position: relative;">
                        <canvas id="topProdukChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card-ayyara p-3 p-md-4 h-100 d-flex flex-column">
                    <h6 class="fw-extrabold mb-1" style="font-weight: 800;">Perbandingan Jalur Penjualan</h6>
                    <div class="small text-secondary mb-3">Transaksi Via Aplikasi vs Kasir Langsung</div>
                    <div style="height: 250px; position: relative;" class="my-auto">
                        <canvas id="jalurChart"></canvas>
                    </div>
                    <div class="d-flex justify-content-center gap-3 mt-3 pt-3 border-top small fw-bold">
                        <span class="pill-badge pill-app">Via Aplikasi: {{ $jalurAplikasiCount }}</span>
                        <span class="pill-badge pill-pos">Kasir Langsung: {{ $jalurLangsungCount }}</span>
                    </div>
                </div>
            </div>
        </div>

    {{-- ================= TAB 3: MONITORING SISA BARANG ================= --}}
    @elseif($activeTab === 'stok')
        <div class="card-ayyara overflow-hidden">
            <div class="p-3 border-bottom d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <a href="{{ route('owner.dashboard', ['tab' => 'stok', 'status_stok' => 'semua', 'q_stok' => $qStok]) }}"
                       class="filter-pill {{ $statusStok === 'semua' ? 'active' : '' }}">Semua</a>
                    <a href="{{ route('owner.dashboard', ['tab' => 'stok', 'status_stok' => 'aman', 'q_stok' => $qStok]) }}"
                       class="filter-pill {{ $statusStok === 'aman' ? 'active' : '' }}">Aman (&gt; 10)</a>
                    <a href="{{ route('owner.dashboard', ['tab' => 'stok', 'status_stok' => 'kritis', 'q_stok' => $qStok]) }}"
                       class="filter-pill {{ $statusStok === 'kritis' ? 'active' : '' }}">Kritis (&le; 10)</a>
                </div>

                <div class="d-flex flex-wrap gap-2 no-print">
                    <form action="{{ route('owner.dashboard') }}" method="GET" class="d-flex gap-2">
                        <input type="hidden" name="tab" value="stok">
                        <input type="hidden" name="status_stok" value="{{ $statusStok }}">
                        <input type="search" name="q_stok" value="{{ $qStok }}" class="form-control form-control-sm form-control-ayyara" placeholder="Cari barang...">
                        <button type="submit" class="btn btn-sky btn-sm">Cari</button>
                    </form>
                    <a href="{{ route('owner.cetak.stok', ['status_stok' => $statusStok]) }}" target="_blank" class="btn btn-orange btn-sm">
                        <i class="bi bi-printer-fill me-1"></i> Cetak Laporan Stok
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-ayyara">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th style="min-width: 190px;">Indikator Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stokBarang as $item)
                            @php
                                $pct = min(100, max(0, (int) round(($item->stok / 50) * 100)));
                                $kritis = $item->stok <= 10;
                            @endphp
                            <tr>
                                <td class="fw-bold tabular-nums">{{ $item->kode_barang }}</td>
                                <td class="fw-bold text-dark">{{ $item->nama_barang }}</td>
                                <td><span class="pill-badge pill-neutral">{{ $item->kategori }}</span></td>
                                <td class="tabular-nums">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td>
                                    <div class="d-flex justify-content-between small mb-1 tabular-nums">
                                        <span class="fw-bold {{ $kritis ? 'text-danger' : 'text-dark' }}">{{ $item->stok }} {{ $item->satuan }}</span>
                                        <span class="text-secondary">{{ $pct }}%</span>
                                    </div>
                                    <div class="stock-bar" style="height: 8px;">
                                        <div class="stock-bar-fill" style="width: {{ $pct }}%; background: {{ $kritis ? '#DC2626' : '#16A34A' }};"></div>
                                    </div>
                                </td>
                                <td>
                                    @if($kritis)
                                        <span class="pill-badge pill-danger"><i class="bi bi-exclamation-circle-fill"></i> Kritis</span>
                                    @else
                                        <span class="pill-badge pill-success"><i class="bi bi-check-circle-fill"></i> Aman</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4 text-secondary">Tidak ada barang sesuai filter.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    {{-- ================= TAB 4: LAPORAN KEUANGAN ================= --}}
    @else
        <div class="card-ayyara overflow-hidden">
            <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h6 class="fw-extrabold mb-0" style="font-weight: 800;">Rekap Laporan Keuangan (dari Input Admin)</h6>
                    <div class="small text-secondary mt-1">
                        Total Pengeluaran: <strong class="text-danger tabular-nums">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</strong> &bull;
                        Laba Bersih Akumulasi: <strong class="{{ $labaBersihTotal >= 0 ? 'text-success' : 'text-danger' }} tabular-nums">Rp {{ number_format($labaBersihTotal, 0, ',', '.') }}</strong>
                    </div>
                </div>
                <a href="{{ route('owner.cetak.keuangan') }}" target="_blank" class="btn btn-orange btn-sm no-print">
                    <i class="bi bi-printer-fill me-1"></i> Cetak Laporan
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-ayyara">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Diinput Oleh</th>
                            <th class="text-end">Pemasukan</th>
                            <th class="text-end">Pengeluaran</th>
                            <th class="text-end">Laba Bersih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporanKeuangan as $lk)
                            <tr>
                                <td class="tabular-nums small">{{ $lk->tanggal->format('d/m/Y') }}</td>
                                <td class="fw-semibold text-dark">{{ $lk->keterangan }}</td>
                                <td class="small text-secondary">{{ $lk->pembuat?->nama ?? '-' }}</td>
                                <td class="text-end tabular-nums">Rp {{ number_format($lk->pemasukan, 0, ',', '.') }}</td>
                                <td class="text-end tabular-nums text-danger fw-semibold">Rp {{ number_format($lk->pengeluaran, 0, ',', '.') }}</td>
                                <td class="text-end tabular-nums fw-extrabold {{ $lk->laba_bersih >= 0 ? 'text-success' : 'text-danger' }}">
                                    Rp {{ number_format($lk->laba_bersih, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4 text-secondary">Belum ada catatan laporan keuangan dari Admin.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection

@if($activeTab === 'grafik')
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, sans-serif";
        Chart.defaults.color = '#475569';

        const topCtx = document.getElementById('topProdukChart');
        if (topCtx) {
            new Chart(topCtx, {
                type: 'bar',
                data: {
                    labels: @json($topLabels),
                    datasets: [{
                        label: 'Jumlah Terjual (pack)',
                        data: @json($topData),
                        backgroundColor: ['#0284C7', '#FF7A00', '#0EA5E9', '#FB923C', '#38BDF8'],
                        borderRadius: 10,
                        borderSkipped: false,
                        barPercentage: 0.62,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0F172A',
                            padding: 12,
                            cornerRadius: 10,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 },
                            grid: { color: '#E2E8F0', drawBorder: false }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        const jalurCtx = document.getElementById('jalurChart');
        if (jalurCtx) {
            new Chart(jalurCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Via Aplikasi', 'Kasir Langsung'],
                    datasets: [{
                        data: [{{ $jalurAplikasiCount }}, {{ $jalurLangsungCount }}],
                        backgroundColor: ['#0284C7', '#FF7A00'],
                        borderWidth: 4,
                        borderColor: '#FFFFFF',
                        hoverOffset: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '66%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { padding: 18, usePointStyle: true, pointStyle: 'circle', font: { weight: '700' } }
                        }
                    }
                }
            });
        }
    </script>
    @endpush
@endif
