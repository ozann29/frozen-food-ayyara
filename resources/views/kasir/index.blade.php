@extends('layouts.app')

@section('title', 'Kasir POS')

@push('styles')
<style>
    .pos-product-card {
        background: #FFFFFF;
        border: 1.5px solid var(--border);
        border-radius: 16px;
        overflow: hidden;
        cursor: pointer;
        height: 100%;
        display: flex;
        flex-direction: column;
        text-align: left;
        padding: 0;
        transition: all 0.14s ease;
        box-shadow: var(--shadow-card);
    }
    .pos-product-card:hover:not(:disabled) {
        border-color: var(--sky);
        transform: translateY(-2px);
        box-shadow: var(--shadow-lift);
    }
    .pos-product-card:active:not(:disabled) {
        transform: scale(0.985);
    }
    .pos-product-card:disabled {
        opacity: 0.55;
        cursor: not-allowed;
        filter: grayscale(0.35);
    }
    .pos-img-box {
        position: relative;
        aspect-ratio: 4 / 3;
        background: #F0F9FF;
        overflow: hidden;
    }
    .pos-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .pos-sticky-panel {
        position: sticky;
        top: 78px;
    }
    .quick-cash-btn {
        border: 1px solid #BAE6FD;
        background: #F0F9FF;
        color: var(--sky-deep);
        border-radius: 9px;
        padding: 6px 8px;
        font-size: 0.78rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        transition: all 0.14s ease;
    }
    .quick-cash-btn:hover {
        background: #0284C7;
        color: #FFFFFF;
        border-color: #0284C7;
    }
    .order-row-selectable {
        cursor: pointer;
        transition: background 0.12s ease;
    }
    .order-row-selectable.selected td {
        background: #EFF6FF !important;
    }
</style>
@endpush

@section('topbar')
<header class="topbar-ayyara">
    <div class="container-fluid px-3 px-lg-4 py-2">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <a href="{{ route('kasir.dashboard') }}" class="brand-lockup">
                <span class="brand-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="2" x2="12" y2="22"/>
                        <path d="M20 12H4"/>
                        <path d="m17 7-5 5-5-5"/>
                        <path d="m17 17-5-5-5 5"/>
                    </svg>
                </span>
                <span class="d-flex flex-column">
                    <span class="brand-title">Ayyara POS</span>
                    <span class="brand-sub">Kasir Panel</span>
                </span>
            </a>

            <nav class="nav-pill-track">
                <a href="{{ route('kasir.dashboard') }}" class="nav-pill-link {{ $activeTab === 'langsung' ? 'active' : '' }}">
                    <i class="bi bi-calculator-fill"></i> Kasir Langsung
                </a>
                <a href="{{ route('kasir.pesanan') }}" class="nav-pill-link {{ $activeTab === 'aplikasi' ? 'active' : '' }}">
                    <i class="bi bi-phone-fill"></i> Pesanan Aplikasi
                    @if($menungguCount > 0)
                        <span class="nav-pill-badge">{{ $menungguCount }}</span>
                    @endif
                </a>
            </nav>

            <div class="d-flex align-items-center gap-2">
                <div class="user-chip d-none d-sm-inline-flex">
                    <span class="user-avatar">{{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}</span>
                    <span class="lh-sm">
                        <span class="d-block fw-bold" style="font-size: 0.78rem;">{{ Auth::user()->nama }}</span>
                        <span class="d-block text-secondary" style="font-size: 0.68rem;">Kasir &bull; {{ Auth::user()->kode_akun }}</span>
                    </span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-soft-muted btn-sm" title="Keluar">
                        <i class="bi bi-box-arrow-right"></i> <span class="d-none d-md-inline">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
@endsection

@section('content')
<div class="container-fluid px-3 px-lg-4 py-3">

    @if($activeTab === 'langsung')
        <div class="row g-3">
            {{-- KIRI: Grid Produk --}}
            <div class="col-lg-8">
                <div class="card-ayyara-sm p-3 mb-3">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                        <div class="input-group" style="max-width: 340px;">
                            <span class="input-group-text bg-white border-end-0 text-secondary" style="border-radius: 10px 0 0 10px;">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" id="posSearch" class="form-control form-control-ayyara border-start-0 ps-0"
                                   style="border-radius: 0 10px 10px 0;" placeholder="Cari produk atau kode (B001)...">
                        </div>
                        <div class="d-flex gap-1 overflow-auto pb-1" id="posKategoriBar">
                            @foreach(['Semua', 'Bakso', 'Nugget', 'Dimsum', 'Sosis', 'Lainnya'] as $kat)
                                <button type="button" class="filter-pill {{ $kat === 'Semua' ? 'active' : '' }}"
                                        onclick="filterPosKategori(this, '{{ $kat }}')">{{ $kat }}</button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="row g-2 g-md-3" id="posProductGrid">
                    @foreach($barang as $item)
                        @php
                            $kritis = $item->stok <= 10;
                            $posPayload = [
                                'barang_id' => $item->id,
                                'kode' => $item->kode_barang,
                                'nama' => $item->nama_barang,
                                'harga' => $item->harga,
                                'stok' => $item->stok,
                                'satuan' => $item->satuan,
                            ];
                        @endphp
                        <div class="col-6 col-sm-4 col-xl-3 pos-item-col"
                             data-name="{{ strtolower($item->nama_barang) }}"
                             data-kode="{{ strtolower($item->kode_barang) }}"
                             data-kat="{{ $item->kategori }}">
                            <button type="button"
                                    class="pos-product-card w-100"
                                    @disabled($item->stok <= 0)
                                    onclick='posAddItem(@json($posPayload))'>
                                <div class="pos-img-box w-100">
                                    @if($item->gambar_url)
                                        <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_barang }}" loading="lazy">
                                    @else
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-primary opacity-50">
                                            <i class="bi bi-box-seam fs-2"></i>
                                        </div>
                                    @endif
                                    <span class="position-absolute top-0 end-0 m-2 pill-badge {{ $item->stok <= 0 ? 'pill-danger' : ($kritis ? 'pill-warning' : 'pill-success') }}"
                                          style="font-size: 0.68rem;">
                                        {{ $item->stok <= 0 ? 'Habis' : 'Stok ' . $item->stok }}
                                    </span>
                                </div>
                                <div class="p-2 p-md-3 w-100">
                                    <div class="text-secondary fw-semibold" style="font-size: 0.68rem;">{{ $item->kode_barang }} &bull; {{ $item->kategori }}</div>
                                    <div class="fw-bold text-truncate small mb-1" style="color: var(--ink);">{{ $item->nama_barang }}</div>
                                    <div class="fw-extrabold tabular-nums" style="color: var(--sky-hover); font-size: 0.96rem; font-weight: 800;">
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </div>
                                </div>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- KANAN: Panel Keranjang Mengambang --}}
            <div class="col-lg-4">
                <div class="card-ayyara pos-sticky-panel overflow-hidden">
                    <div class="px-3 py-3 border-bottom d-flex justify-content-between align-items-center" style="background: #F0F9FF;">
                        <div>
                            <h6 class="fw-extrabold mb-0" style="font-weight: 800;">
                                <i class="bi bi-receipt me-1" style="color: var(--sky);"></i> Keranjang Transaksi
                            </h6>
                            <div class="text-secondary" style="font-size: 0.73rem;">Jalur: Kasir Langsung &bull; {{ now()->translatedFormat('d M Y') }}</div>
                        </div>
                        <button type="button" class="btn btn-sm text-danger fw-semibold" onclick="posClear()">
                            <i class="bi bi-trash3"></i> Reset
                        </button>
                    </div>

                    <div class="p-3">
                        <div id="posCartList" class="d-flex flex-column gap-2 mb-3" style="max-height: 290px; overflow-y: auto;"></div>
                        <div id="posCartEmpty" class="text-center py-4 text-secondary small">
                            <i class="bi bi-hand-index-thumb fs-3 d-block mb-1 opacity-50"></i>
                            Klik produk di sebelah kiri untuk memasukkan ke keranjang.
                        </div>

                        <div class="rounded-4 p-3 mb-3" style="background: #F8FAFC; border: 1px solid var(--border);">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small fw-semibold text-secondary">Total Bayar</span>
                                <span class="fw-extrabold fs-4 tabular-nums" style="color: var(--sky-deep); font-weight: 800;" id="posTotalRp">Rp 0</span>
                            </div>

                            <label for="posCashInput" class="form-label-ayyara mb-1">Uang Tunai (Rp)</label>
                            <input type="number" id="posCashInput" min="0" step="500"
                                   class="form-control form-control-ayyara fw-bold fs-5 tabular-nums mb-2"
                                   placeholder="0" oninput="updatePosKembalian()">

                            <div class="row g-1 mb-3">
                                <div class="col-3"><button type="button" class="quick-cash-btn w-100" onclick="setPosCash('pas')">Uang Pas</button></div>
                                <div class="col-3"><button type="button" class="quick-cash-btn w-100" onclick="setPosCash(50000)">50.000</button></div>
                                <div class="col-3"><button type="button" class="quick-cash-btn w-100" onclick="setPosCash(100000)">100.000</button></div>
                                <div class="col-3"><button type="button" class="quick-cash-btn w-100" onclick="setPosCash(200000)">200.000</button></div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="small fw-bold text-secondary">Kembalian</span>
                                <span class="fw-extrabold fs-5 tabular-nums text-success" id="posKembalianRp">Rp 0</span>
                            </div>
                        </div>

                        <button type="button" id="btnPosSubmit" class="btn btn-orange w-100 py-2 fs-6" onclick="submitPosLangsung()">
                            <i class="bi bi-printer-fill me-1"></i> Bayar &amp; Cetak Struk
                        </button>
                    </div>
                </div>
            </div>
        </div>

    @else
        {{-- TAB PESANAN APLIKASI --}}
        <div class="row g-3">
            <div class="col-lg-7">
                <div class="card-ayyara overflow-hidden">
                    <div class="p-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h6 class="fw-extrabold mb-0" style="font-weight: 800;">Daftar Pesanan Aplikasi</h6>
                            <div class="small text-secondary">{{ $menungguCount }} pesanan menunggu pembayaran</div>
                        </div>
                        <form action="{{ route('kasir.pesanan') }}" method="GET" class="d-flex gap-2">
                            <input type="search" name="q_pesanan" value="{{ $searchPesanan }}"
                                   class="form-control form-control-sm form-control-ayyara"
                                   placeholder="Cari kode APP / nama...">
                            <button type="submit" class="btn btn-sky btn-sm">Cari</button>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-ayyara">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pesananAplikasi as $p)
                                    <tr class="order-row-selectable {{ $selectedPesanan?->id === $p->id ? 'selected' : '' }}"
                                        onclick="window.location='{{ route('kasir.pesanan', ['detail' => $p->id, 'q_pesanan' => $searchPesanan]) }}'">
                                        <td>
                                            <div class="fw-bold tabular-nums" style="color: var(--sky-deep);">{{ $p->kode_transaksi }}</div>
                                            <div class="text-secondary" style="font-size: 0.72rem;">{{ $p->tanggal->format('d/m/Y') }} &bull; {{ $p->created_at->format('H:i') }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $p->pelanggan?->nama ?? '-' }}</div>
                                            <div class="text-secondary" style="font-size: 0.72rem;">{{ $p->pelanggan?->kode_akun }}</div>
                                        </td>
                                        <td class="fw-bold tabular-nums">Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                                        <td>
                                            @if($p->status === 'menunggu')
                                                <span class="pill-badge pill-warning">Menunggu</span>
                                            @elseif($p->status === 'selesai')
                                                <span class="pill-badge pill-success">Selesai</span>
                                            @else
                                                <span class="pill-badge pill-danger">Dibatalkan</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('kasir.pesanan', ['detail' => $p->id, 'q_pesanan' => $searchPesanan]) }}"
                                               class="btn btn-ice btn-sm py-1 px-2">Detail</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-secondary">Belum ada pesanan via aplikasi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- PANEL DETAIL PESANAN APLIKASI --}}
            <div class="col-lg-5">
                <div class="card-ayyara pos-sticky-panel p-3 p-md-4">
                    @if(!$selectedPesanan)
                        <div class="text-center py-5 text-secondary">
                            <i class="bi bi-inbox fs-1 opacity-50 d-block mb-2"></i>
                            Pilih salah satu pesanan dari daftar di sebelah kiri.
                        </div>
                    @else
                        <div class="d-flex justify-content-between align-items-start pb-3 border-bottom mb-3">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="fw-extrabold fs-5 tabular-nums" style="color: var(--sky-deep); font-weight: 800;">
                                        {{ $selectedPesanan->kode_transaksi }}
                                    </span>
                                    @if($selectedPesanan->status === 'menunggu')
                                        <span class="pill-badge pill-warning">Menunggu</span>
                                    @elseif($selectedPesanan->status === 'selesai')
                                        <span class="pill-badge pill-success">Selesai</span>
                                    @else
                                        <span class="pill-badge pill-danger">Dibatalkan</span>
                                    @endif
                                </div>
                                <div class="small text-secondary">
                                    Pelanggan: <strong>{{ $selectedPesanan->pelanggan?->nama ?? '-' }}</strong> ({{ $selectedPesanan->pelanggan?->kode_akun }})
                                </div>
                            </div>
                            <span class="pill-badge pill-app">Via Aplikasi</span>
                        </div>

                        <div class="mb-3">
                            <div class="small fw-bold text-secondary text-uppercase mb-2" style="letter-spacing: 0.05em;">Rincian Item</div>
                            <div class="d-flex flex-column gap-2">
                                @foreach($selectedPesanan->detail as $d)
                                    @php $stokKurang = $selectedPesanan->status === 'menunggu' && ($d->barang?->stok ?? 0) < $d->jumlah; @endphp
                                    <div class="d-flex justify-content-between align-items-center p-2 rounded-3 {{ $stokKurang ? 'bg-danger-subtle border border-danger-subtle' : 'bg-light' }}">
                                        <div>
                                            <div class="fw-bold small">{{ $d->barang?->nama_barang ?? 'Produk dihapus' }}</div>
                                            <div class="text-secondary tabular-nums" style="font-size: 0.75rem;">
                                                {{ $d->jumlah }} &times; Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}
                                                @if($selectedPesanan->status === 'menunggu')
                                                    &bull; <span class="{{ $stokKurang ? 'text-danger fw-bold' : '' }}">Sisa stok: {{ $d->barang?->stok ?? 0 }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="fw-bold small tabular-nums">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center py-2 px-3 rounded-3 mb-3" style="background: #EFF6FF;">
                            <span class="fw-bold" style="color: var(--sky-deep);">Total Tagihan</span>
                            <span class="fw-extrabold fs-4 tabular-nums" style="color: var(--sky-deep); font-weight: 800;">
                                Rp {{ number_format($selectedPesanan->total_bayar, 0, ',', '.') }}
                            </span>
                        </div>

                        @if($selectedPesanan->status === 'menunggu')
                            <form action="{{ route('kasir.pesanan.konfirmasi', $selectedPesanan) }}" method="POST" id="confirmAppForm">
                                @csrf
                                <label for="appCashInput" class="form-label-ayyara">Uang Tunai Diterima (Rp)</label>
                                <input type="number" name="uang_tunai" id="appCashInput" min="{{ $selectedPesanan->total_bayar }}"
                                       class="form-control form-control-ayyara fw-bold fs-5 tabular-nums mb-2"
                                       placeholder="Masukkan uang tunai" required
                                       oninput="updateAppKembalian({{ $selectedPesanan->total_bayar }})">

                                <div class="row g-1 mb-3">
                                    <div class="col-4"><button type="button" class="quick-cash-btn w-100" onclick="setAppCash({{ $selectedPesanan->total_bayar }}, {{ $selectedPesanan->total_bayar }})">Uang Pas</button></div>
                                    <div class="col-4"><button type="button" class="quick-cash-btn w-100" onclick="setAppCash(50000, {{ $selectedPesanan->total_bayar }})">50.000</button></div>
                                    <div class="col-4"><button type="button" class="quick-cash-btn w-100" onclick="setAppCash(100000, {{ $selectedPesanan->total_bayar }})">100.000</button></div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-3 p-2 border rounded-3">
                                    <span class="small fw-bold text-secondary">Kembalian</span>
                                    <span class="fw-extrabold fs-5 tabular-nums text-success" id="appKembalianRp">Rp 0</span>
                                </div>

                                <button type="submit" class="btn btn-orange w-100 py-2 mb-2">
                                    <i class="bi bi-check2-circle me-1"></i> Konfirmasi Bayar &amp; Cetak
                                </button>
                            </form>

                            <form action="{{ route('kasir.pesanan.batal', $selectedPesanan) }}" method="POST"
                                  data-confirm="Batalkan pesanan {{ $selectedPesanan->kode_transaksi }}?"
                                  data-confirm-title="Batalkan Pesanan Aplikasi"
                                  data-confirm-ok="Ya, Batalkan">
                                @csrf
                                <button type="submit" class="btn btn-soft-danger w-100 py-2">
                                    <i class="bi bi-x-circle me-1"></i> Batalkan Pesanan
                                </button>
                            </form>
                        @elseif($selectedPesanan->status === 'selesai')
                            <div class="small text-secondary mb-3 p-3 rounded-3 bg-light">
                                <div class="d-flex justify-content-between mb-1"><span>Kasir</span><strong>{{ $selectedPesanan->kasir?->nama ?? '-' }}</strong></div>
                                <div class="d-flex justify-content-between mb-1"><span>Uang Tunai</span><strong class="tabular-nums">Rp {{ number_format($selectedPesanan->uang_tunai, 0, ',', '.') }}</strong></div>
                                <div class="d-flex justify-content-between"><span>Kembalian</span><strong class="tabular-nums text-success">Rp {{ number_format($selectedPesanan->kembalian, 0, ',', '.') }}</strong></div>
                            </div>
                            <a href="{{ route('kasir.struk', $selectedPesanan) }}" class="btn btn-sky w-100 py-2">
                                <i class="bi bi-printer-fill me-1"></i> Lihat &amp; Cetak Struk
                            </a>
                        @else
                            <div class="alert border-0 small mb-0 rounded-3" style="background: #FEE2E2; color: #991B1B;">
                                <i class="bi bi-x-octagon-fill me-1"></i> Pesanan ini telah dibatalkan. Stok produk tidak dikurangi.
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    let posCart = [];
    let activePosKat = 'Semua';

    // Filter live grid kasir langsung
    document.getElementById('posSearch')?.addEventListener('input', applyPosFilters);
    function filterPosKategori(btn, kat) {
        activePosKat = kat;
        document.querySelectorAll('#posKategoriBar .filter-pill').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        applyPosFilters();
    }
    function applyPosFilters() {
        const q = (document.getElementById('posSearch')?.value || '').trim().toLowerCase();
        document.querySelectorAll('.pos-item-col').forEach(col => {
            const matchQ = !q || col.dataset.name.includes(q) || col.dataset.kode.includes(q);
            const matchK = activePosKat === 'Semua' || col.dataset.kat === activePosKat;
            col.style.display = (matchQ && matchK) ? '' : 'none';
        });
    }

    function posAddItem(item) {
        const existing = posCart.find(c => c.barang_id === item.barang_id);
        if (existing) {
            if (existing.jumlah + 1 > item.stok) {
                window.ayyaraToast('Stok ' + item.nama + ' hanya tersisa ' + item.stok + '.', 'warning');
                return;
            }
            existing.jumlah += 1;
        } else {
            posCart.push({ ...item, jumlah: 1 });
        }
        renderPosCart();
    }

    function posUpdateQty(barangId, delta) {
        const idx = posCart.findIndex(c => c.barang_id === barangId);
        if (idx === -1) return;
        const next = posCart[idx].jumlah + delta;
        if (next <= 0) {
            posCart.splice(idx, 1);
        } else if (next > posCart[idx].stok) {
            window.ayyaraToast('Melebihi sisa stok (' + posCart[idx].stok + ').', 'warning');
            return;
        } else {
            posCart[idx].jumlah = next;
        }
        renderPosCart();
    }

    function posClear() {
        posCart = [];
        const cash = document.getElementById('posCashInput');
        if (cash) cash.value = '';
        renderPosCart();
    }

    function getPosTotal() {
        return posCart.reduce((s, i) => s + i.harga * i.jumlah, 0);
    }

    function renderPosCart() {
        const list = document.getElementById('posCartList');
        const empty = document.getElementById('posCartEmpty');
        if (!list) return;

        if (posCart.length === 0) {
            list.innerHTML = '';
            empty.style.display = 'block';
        } else {
            empty.style.display = 'none';
            list.innerHTML = posCart.map(item => `
                <div class="d-flex align-items-center justify-content-between gap-2 p-2 rounded-3 border bg-white">
                    <div class="min-w-0 flex-grow-1">
                        <div class="fw-bold small text-truncate">${item.nama}</div>
                        <div class="text-secondary tabular-nums" style="font-size: 0.74rem;">${window.formatRp(item.harga)}</div>
                    </div>
                    <div class="stepper" style="height: 28px;">
                        <button type="button" onclick="posUpdateQty(${item.barang_id}, -1)" style="width: 24px;">&minus;</button>
                        <input type="text" value="${item.jumlah}" readonly style="width: 26px; font-size: 0.78rem;">
                        <button type="button" onclick="posUpdateQty(${item.barang_id}, 1)" style="width: 24px;">+</button>
                    </div>
                    <div class="fw-bold small tabular-nums text-end" style="min-width: 72px;">
                        ${window.formatRp(item.harga * item.jumlah)}
                    </div>
                </div>
            `).join('');
        }

        document.getElementById('posTotalRp').textContent = window.formatRp(getPosTotal());
        updatePosKembalian();
    }

    function setPosCash(val) {
        const input = document.getElementById('posCashInput');
        if (!input) return;
        input.value = val === 'pas' ? getPosTotal() : val;
        updatePosKembalian();
    }

    function updatePosKembalian() {
        const total = getPosTotal();
        const cash = parseInt(document.getElementById('posCashInput')?.value || '0', 10) || 0;
        const diff = cash - total;
        const el = document.getElementById('posKembalianRp');
        if (!el) return;
        if (total > 0 && cash > 0 && diff < 0) {
            el.textContent = 'Kurang ' + window.formatRp(Math.abs(diff));
            el.className = 'fw-extrabold fs-6 tabular-nums text-danger';
        } else {
            el.textContent = window.formatRp(Math.max(0, diff));
            el.className = 'fw-extrabold fs-5 tabular-nums text-success';
        }
    }

    async function submitPosLangsung() {
        if (posCart.length === 0) {
            window.ayyaraToast('Tambahkan minimal 1 produk terlebih dahulu.', 'warning');
            return;
        }
        const total = getPosTotal();
        const tunai = parseInt(document.getElementById('posCashInput').value || '0', 10) || 0;
        if (tunai < total) {
            window.ayyaraToast('Uang tunai kurang dari total bayar.', 'danger');
            document.getElementById('posCashInput').focus();
            return;
        }

        const btn = document.getElementById('btnPosSubmit');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';

        try {
            const res = await fetch(`{{ route('kasir.transaksi.store') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    uang_tunai: tunai,
                    items: posCart.map(c => ({ barang_id: c.barang_id, jumlah: c.jumlah }))
                })
            });
            const data = await res.json();
            if (res.ok && data.ok) {
                window.location.href = data.struk_url;
            } else {
                window.ayyaraToast(data.message || 'Transaksi gagal disimpan.', 'danger');
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-printer-fill me-1"></i> Bayar &amp; Cetak Struk';
            }
        } catch {
            window.ayyaraToast('Kesalahan jaringan saat menyimpan transaksi.', 'danger');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-printer-fill me-1"></i> Bayar &amp; Cetak Struk';
        }
    }

    // Tab Pesanan Aplikasi helpers
    function setAppCash(val, total) {
        const input = document.getElementById('appCashInput');
        if (!input) return;
        input.value = val;
        updateAppKembalian(total);
    }
    function updateAppKembalian(total) {
        const cash = parseInt(document.getElementById('appCashInput')?.value || '0', 10) || 0;
        const diff = cash - total;
        const el = document.getElementById('appKembalianRp');
        if (!el) return;
        if (cash > 0 && diff < 0) {
            el.textContent = 'Kurang ' + window.formatRp(Math.abs(diff));
            el.className = 'fw-extrabold fs-6 tabular-nums text-danger';
        } else {
            el.textContent = window.formatRp(Math.max(0, diff));
            el.className = 'fw-extrabold fs-5 tabular-nums text-success';
        }
    }
</script>
@endpush
