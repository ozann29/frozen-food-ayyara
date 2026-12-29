@extends('layouts.app')

@section('title', 'Menu Frozen Food')
@section('body-class', 'has-bottom-nav')

@push('styles')
<style>
    .hero-promo {
        background:
            radial-gradient(circle at 86% 24%, rgba(255, 198, 128, 0.32) 0%, transparent 45%),
            linear-gradient(125deg, #0284C7 0%, #0369A1 62%, #0C4A6E 100%);
        border-radius: 22px;
        color: #FFFFFF;
        overflow: hidden;
        position: relative;
        box-shadow: 0 18px 36px -22px rgba(12, 74, 110, 0.48);
    }
    .hero-dots {
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255,255,255,0.14) 1px, transparent 1px);
        background-size: 18px 18px;
        pointer-events: none;
    }
    .hero-mini-thumb {
        width: 72px;
        height: 72px;
        border-radius: 16px;
        object-fit: cover;
        border: 2px solid rgba(255,255,255,0.75);
        background: #F0F9FF;
        box-shadow: 0 10px 20px -10px rgba(0,0,0,0.35);
    }
    .product-card {
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 18px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
        box-shadow: var(--shadow-card);
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }
    .product-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lift);
        border-color: #BAE6FD;
    }
    .product-img-wrap {
        position: relative;
        aspect-ratio: 1 / 1;
        background: linear-gradient(180deg, #F0F9FF 0%, #E0F2FE 100%);
        overflow: hidden;
    }
    .product-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.28s ease;
    }
    .product-card:hover .product-img-wrap img {
        transform: scale(1.04);
    }
    .fav-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 34px;
        height: 34px;
        border-radius: 999px;
        border: 1px solid rgba(255,255,255,0.85);
        background: rgba(255,255,255,0.92);
        backdrop-filter: blur(6px);
        color: #94A3B8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px -4px rgba(15, 23, 42, 0.22);
        transition: transform 0.16s ease, color 0.16s ease, background 0.16s ease;
    }
    .fav-btn:hover { transform: scale(1.08); color: #EF4444; }
    .fav-btn.active { color: #EF4444; background: #FFF1F2; border-color: #FECDD3; }
    .fav-btn.pop { animation: heartPop 0.28s ease; }
    @keyframes heartPop {
        0% { transform: scale(1); }
        50% { transform: scale(1.26); }
        100% { transform: scale(1); }
    }
    .top-badges {
        position: absolute;
        top: 10px;
        left: 10px;
        display: flex;
        flex-direction: column;
        gap: 4px;
        align-items: flex-start;
    }
    .cart-trigger-btn {
        background: linear-gradient(180deg, #FF8E24 0%, #FF7A00 100%);
        color: #FFFFFF;
        border: none;
        border-radius: 999px;
        padding: 7px 14px;
        font-size: 0.85rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        box-shadow: 0 2px 0 var(--orange-lip), 0 8px 16px -8px rgba(255,122,0,0.65);
        transition: transform 0.12s ease;
    }
    .cart-trigger-btn:hover { color: #fff; transform: translateY(-1px); }
    .cart-count-pill {
        background: #FFFFFF;
        color: var(--orange-lip);
        font-size: 0.72rem;
        font-weight: 800;
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .filter-scroll {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 4px;
        scrollbar-width: none;
    }
    .filter-scroll::-webkit-scrollbar { display: none; }
    .order-card {
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 18px 20px;
        box-shadow: var(--shadow-card);
    }
    .order-card.pending {
        border-left: 4px solid #EAB308;
    }
    @media (max-width: 575.98px) {
        .product-card .p-3 { padding: 10px !important; }
        .product-title { font-size: 0.88rem !important; }
        .product-price { font-size: 0.94rem !important; }
        .add-btn-text { display: none; }
        .stepper { height: 30px; }
        .stepper button { width: 24px; }
        .stepper input { width: 26px; font-size: 0.8rem; }
    }
</style>
@endpush

@section('topbar')
<header class="topbar-ayyara">
    <div class="container py-2">
        <div class="d-flex align-items-center justify-content-between gap-2 gap-lg-3">
            {{-- Brand --}}
            <a href="{{ route('pelanggan.dashboard') }}" class="brand-lockup flex-shrink-0">
                <span class="brand-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="2" x2="12" y2="22"/>
                        <path d="M20 12H4"/>
                        <path d="m17 7-5 5-5-5"/>
                        <path d="m17 17-5-5-5 5"/>
                    </svg>
                </span>
                <span class="d-none d-sm-flex flex-column">
                    <span class="brand-title">Ayyara</span>
                    <span class="brand-sub">Frozen Food</span>
                </span>
            </a>

            {{-- Search bar di desktop/tablet --}}
            <form action="{{ route('pelanggan.menu') }}" method="GET" class="flex-grow-1 d-none d-md-flex" style="max-width: 390px;">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <input type="hidden" name="sort" value="{{ $sort }}">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-secondary" style="border-radius: 999px 0 0 999px; border-color: var(--border-strong);">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="search" name="q" value="{{ $search }}"
                           class="form-control form-control-ayyara border-start-0 ps-0"
                           style="border-radius: 0 999px 999px 0; font-size: 0.87rem;"
                           placeholder="Cari bakso, nugget, dimsum...">
                </div>
            </form>

            {{-- Pill Nav Desktop --}}
            <nav class="nav-pill-track d-none d-md-inline-flex flex-shrink-0">
                <a href="{{ route('pelanggan.menu') }}" class="nav-pill-link {{ $activeTab === 'menu' ? 'active' : '' }}">
                    <i class="bi bi-grid-fill"></i> Daftar Menu
                </a>
                <a href="{{ route('pelanggan.pesanan') }}" class="nav-pill-link {{ $activeTab === 'pesanan' ? 'active' : '' }}">
                    <i class="bi bi-bag-check-fill"></i> Pesanan Saya
                    @if($pesananMenungguCount > 0)
                        <span class="nav-pill-badge">{{ $pesananMenungguCount }}</span>
                    @endif
                </a>
            </nav>

            {{-- Right actions --}}
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <button type="button" class="cart-trigger-btn" data-bs-toggle="offcanvas" data-bs-target="#cartDrawer">
                    <i class="bi bi-cart3"></i>
                    <span class="d-none d-sm-inline">Keranjang</span>
                    <span class="cart-count-pill tabular-nums" id="navCartCount">0</span>
                </button>

                <div class="dropdown">
                    <button class="user-chip border-1" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                        <span class="user-avatar">{{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}</span>
                        <span class="d-none d-lg-block text-start lh-sm">
                            <span class="d-block fw-bold" style="font-size: 0.8rem; color: var(--ink);">{{ Str::words(Auth::user()->nama, 1, '') }}</span>
                            <span class="d-block text-secondary" style="font-size: 0.68rem;">{{ Auth::user()->kode_akun }}</span>
                        </span>
                        <i class="bi bi-chevron-down small text-secondary d-none d-lg-inline"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 p-2 mt-2" style="min-width: 210px;">
                        <li class="px-3 py-2 border-bottom mb-1">
                            <div class="fw-bold small">{{ Auth::user()->nama }}</div>
                            <div class="text-secondary" style="font-size: 0.74rem;">Pelanggan &bull; {{ Auth::user()->kode_akun }}</div>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item rounded-3 text-danger fw-semibold small py-2">
                                    <i class="bi bi-box-arrow-right me-2"></i> Keluar Akun
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Search bar HP --}}
        @if($activeTab === 'menu')
            <form action="{{ route('pelanggan.menu') }}" method="GET" class="mt-2 d-md-none">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <input type="hidden" name="sort" value="{{ $sort }}">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-secondary" style="border-radius: 999px 0 0 999px;">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="search" name="q" value="{{ $search }}"
                           class="form-control form-control-ayyara border-start-0 ps-0"
                           style="border-radius: 0 999px 999px 0; font-size: 0.86rem;"
                           placeholder="Cari produk frozen food...">
                </div>
            </form>
        @endif
    </div>
</header>
@endsection

@section('content')
<div class="container py-3 py-md-4" id="topBeranda">

    @if($activeTab === 'menu')
        {{-- HERO BANNER PROMO --}}
        <section class="hero-promo p-3 p-md-4 mb-4">
            <div class="hero-dots"></div>
            <div class="row align-items-center g-3 position-relative">
                <div class="col-lg-8">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2"
                         style="background: #FF7A00; font-size: 0.72rem; font-weight: 800; letter-spacing: 0.04em;">
                        <i class="bi bi-lightning-charge-fill"></i> PESAN CEPAT &bull; AMBIL &amp; BAYAR DI KASIR
                    </div>
                    <h2 class="text-white fw-extrabold mb-2 fs-3 fs-md-2" style="font-weight: 800;">
                        Stok Frozen Food Segar Setiap Hari di Ayyara
                    </h2>
                    <p class="mb-3 opacity-90 small" style="max-width: 560px; font-size: 0.92rem;">
                        Halo <strong>{{ Auth::user()->nama }}</strong>, pilih bakso, nugget, dimsum, dan aneka olahan favoritmu. Checkout tanpa ribet, lalu cukup tunjukkan kode pesanan <strong>APP</strong> di meja kasir.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#katalogProduk" class="btn btn-orange btn-sm px-3 py-2">
                            <i class="bi bi-compass me-1"></i> Belanja Sekarang
                        </a>
                        <a href="{{ route('pelanggan.menu', ['filter' => 'terlaris']) }}" class="btn btn-sm px-3 py-2 fw-bold rounded-3"
                           style="background: rgba(255,255,255,0.18); color: #fff; border: 1px solid rgba(255,255,255,0.32);">
                            <i class="bi bi-fire me-1"></i> Lihat Terlaris
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 d-none d-lg-flex justify-content-end gap-2">
                    @foreach($barang->where('is_terlaris', true)->take(3) as $spot)
                        @if($spot->gambar_url)
                            <img src="{{ $spot->gambar_url }}" alt="{{ $spot->nama_barang }}" class="hero-mini-thumb" title="{{ $spot->nama_barang }}">
                        @endif
                    @endforeach
                </div>
            </div>
        </section>

        {{-- FILTER PILLS & URUTKAN --}}
        <div id="katalogProduk" class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3">
            <div class="filter-scroll flex-grow-1">
                @php
                    $filters = [
                        'semua' => ['label' => 'Semua', 'icon' => 'bi-grid'],
                        'terlaris' => ['label' => 'Terlaris', 'icon' => 'bi-fire'],
                        'favorit' => ['label' => 'Favorit', 'icon' => 'bi-heart-fill'],
                        'terbatas' => ['label' => 'Stok Terbatas', 'icon' => 'bi-exclamation-circle'],
                        'Bakso' => ['label' => 'Bakso', 'icon' => null],
                        'Nugget' => ['label' => 'Nugget', 'icon' => null],
                        'Dimsum' => ['label' => 'Dimsum', 'icon' => null],
                        'Sosis' => ['label' => 'Sosis', 'icon' => null],
                        'Lainnya' => ['label' => 'Lainnya', 'icon' => null],
                    ];
                @endphp
                @foreach($filters as $key => $meta)
                    <a href="{{ route('pelanggan.menu', ['filter' => $key, 'sort' => $sort, 'q' => $search]) }}"
                       class="filter-pill {{ $filter === $key ? 'active' : '' }}">
                        @if($meta['icon'])<i class="bi {{ $meta['icon'] }}"></i>@endif
                        {{ $meta['label'] }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('pelanggan.menu') }}" method="GET" class="flex-shrink-0">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <input type="hidden" name="q" value="{{ $search }}">
                <select name="sort" onchange="this.form.submit()" class="form-select form-select-sm form-select-ayyara fw-semibold" style="min-width: 170px;">
                    <option value="default" @selected($sort === 'default')>Urutkan: Rekomendasi</option>
                    <option value="harga_asc" @selected($sort === 'harga_asc')>Harga: Termurah</option>
                    <option value="harga_desc" @selected($sort === 'harga_desc')>Harga: Termahal</option>
                    <option value="nama_asc" @selected($sort === 'nama_asc')>Nama: A - Z</option>
                    <option value="stok_desc" @selected($sort === 'stok_desc')>Stok: Terbanyak</option>
                </select>
            </form>
        </div>

        {{-- GRID PRODUK --}}
        @if($barang->isEmpty())
            <div class="card-ayyara p-5 text-center my-4">
                <div class="mx-auto mb-3 rounded-circle d-inline-flex align-items-center justify-content-center"
                     style="width: 64px; height: 64px; background: #E0F2FE; color: #0284C7;">
                    <i class="bi bi-search fs-3"></i>
                </div>
                <h5 class="fw-bold mb-1">Produk tidak ditemukan</h5>
                <p class="text-secondary small mb-3">Coba ubah kata kunci pencarian atau pilih filter "Semua".</p>
                <a href="{{ route('pelanggan.menu') }}" class="btn btn-sky btn-sm px-4">Reset Filter</a>
            </div>
        @else
            <div class="row g-2 g-sm-3 g-lg-4">
                @foreach($barang as $item)
                    @php
                        $isFav = in_array($item->id, $favoritIds, true);
                        $stokPct = min(100, max(0, (int) round(($item->stok / 50) * 100)));
                        $isKritis = $item->stok <= 10;
                    @endphp
                    <div class="col-6 col-md-4 col-lg-3">
                        <article class="product-card">
                            <div class="product-img-wrap">
                                @if($item->gambar_url)
                                    <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_barang }}" loading="lazy">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-primary opacity-50">
                                        <i class="bi bi-box-seam fs-1"></i>
                                    </div>
                                @endif

                                <div class="top-badges">
                                    @if($item->is_terlaris)
                                        <span class="pill-badge" style="background: #FF7A00; color: #fff;">
                                            <i class="bi bi-fire"></i> Terlaris
                                        </span>
                                    @endif
                                    @if($item->stok <= 0)
                                        <span class="pill-badge pill-danger">Habis</span>
                                    @elseif($isKritis)
                                        <span class="pill-badge pill-danger">Sisa {{ $item->stok }}</span>
                                    @endif
                                </div>

                                <button type="button"
                                        class="fav-btn {{ $isFav ? 'active' : '' }}"
                                        data-fav-id="{{ $item->id }}"
                                        title="Simpan ke Favorit"
                                        onclick="toggleFavorit(this, {{ $item->id }})">
                                    <i class="bi {{ $isFav ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                </button>
                            </div>

                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="small text-secondary fw-semibold mb-1" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.05em;">
                                    {{ $item->kategori }} &bull; {{ $item->kode_barang }}
                                </div>
                                <h6 class="product-title fw-bold mb-1 text-truncate" title="{{ $item->nama_barang }}" style="font-size: 0.96rem;">
                                    {{ $item->nama_barang }}
                                </h6>
                                <div class="product-price fw-extrabold tabular-nums mb-2" style="color: var(--sky-hover); font-size: 1.05rem; font-weight: 800;">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    <span class="text-secondary fw-medium" style="font-size: 0.76rem;">/ {{ $item->satuan }}</span>
                                </div>

                                {{-- Bar stok --}}
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 0.72rem;">
                                        <span class="text-secondary fw-semibold">Stok tersedia</span>
                                        <span class="fw-bold tabular-nums {{ $isKritis ? 'text-danger' : 'text-success' }}">
                                            {{ $item->stok }} {{ $item->satuan }}
                                        </span>
                                    </div>
                                    <div class="stock-bar">
                                        <div class="stock-bar-fill" style="width: {{ $stokPct }}%; background: {{ $isKritis ? '#EF4444' : '#0284C7' }};"></div>
                                    </div>
                                </div>

                                {{-- Stepper & Tombol Tambah --}}
                                @php
                                    $cartPayload = [
                                        'barang_id' => $item->id,
                                        'nama' => $item->nama_barang,
                                        'harga' => $item->harga,
                                        'satuan' => $item->satuan,
                                        'stok' => $item->stok,
                                        'gambar' => $item->gambar_url,
                                    ];
                                @endphp
                                <div class="mt-auto d-flex align-items-center gap-2">
                                    <div class="stepper">
                                        <button type="button" onclick="stepCardQty({{ $item->id }}, -1, {{ $item->stok }})" aria-label="Kurangi">&minus;</button>
                                        <input type="text" id="qty-{{ $item->id }}" value="1" readonly>
                                        <button type="button" onclick="stepCardQty({{ $item->id }}, 1, {{ $item->stok }})" aria-label="Tambah">+</button>
                                    </div>
                                    <button type="button"
                                            class="btn btn-sky flex-fill py-1 px-2 d-inline-flex align-items-center justify-content-center gap-1"
                                            style="height: 34px; font-size: 0.82rem;"
                                            @disabled($item->stok <= 0)
                                            onclick='addToCart(@json($cartPayload))'>
                                        <i class="bi bi-plus-lg"></i>
                                        <span class="add-btn-text">Tambah</span>
                                    </button>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        @endif

    @else
        {{-- TAB PESANAN SAYA --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h4 class="fw-extrabold mb-0" style="font-weight: 800;">Pesanan Saya</h4>
                <p class="text-secondary small mb-0">Tunjukkan kode pesanan <strong>APP</strong> kepada kasir saat melakukan pembayaran.</p>
            </div>
            <a href="{{ route('pelanggan.menu') }}" class="btn btn-sky btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Pesan Produk Lain
            </a>
        </div>

        @if($pesanan->isEmpty())
            <div class="card-ayyara p-5 text-center">
                <div class="mx-auto mb-3 rounded-circle d-inline-flex align-items-center justify-content-center"
                     style="width: 68px; height: 68px; background: #E0F2FE; color: #0284C7;">
                    <i class="bi bi-bag-x fs-2"></i>
                </div>
                <h5 class="fw-bold mb-1">Belum ada pesanan</h5>
                <p class="text-secondary small mb-3">Yuk pilih produk frozen food favorit Anda dan buat pesanan pertama!</p>
                <a href="{{ route('pelanggan.menu') }}" class="btn btn-orange px-4">Mulai Belanja</a>
            </div>
        @else
            <div class="d-flex flex-column gap-3">
                @foreach($pesanan as $order)
                    @php
                        $reorderItems = $order->detail->map(fn ($d) => [
                            'barang_id' => $d->barang_id,
                            'nama' => $d->barang?->nama_barang ?? 'Produk',
                            'harga' => $d->barang?->harga ?? $d->harga_satuan,
                            'satuan' => $d->barang?->satuan ?? 'pack',
                            'stok' => $d->barang?->stok ?? 0,
                            'gambar' => $d->barang?->gambar_url,
                            'jumlah' => $d->jumlah,
                        ])->values();
                    @endphp
                    <div class="order-card {{ $order->status === 'menunggu' ? 'pending' : '' }}">
                        <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 pb-3 border-bottom">
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <span class="fw-extrabold tabular-nums" style="font-size: 1rem; color: var(--sky-deep);">
                                        {{ $order->kode_transaksi }}
                                    </span>
                                    <span class="pill-badge pill-app"><i class="bi bi-phone"></i> Via Aplikasi</span>
                                    @if($order->status === 'menunggu')
                                        <span class="pill-badge pill-warning">
                                            <i class="bi bi-hourglass-split"></i> Menunggu pembayaran di kasir
                                        </span>
                                    @elseif($order->status === 'selesai')
                                        <span class="pill-badge pill-success">
                                            <i class="bi bi-check-circle-fill"></i> Selesai
                                        </span>
                                    @else
                                        <span class="pill-badge pill-danger">
                                            <i class="bi bi-x-circle-fill"></i> Dibatalkan
                                        </span>
                                    @endif
                                </div>
                                <div class="small text-secondary">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $order->tanggal->translatedFormat('d M Y') }} &bull; {{ $order->created_at->format('H:i') }} WIB
                                </div>
                            </div>
                            <div class="text-md-end">
                                <div class="small text-secondary fw-semibold">Total Bayar</div>
                                <div class="fw-extrabold fs-5 tabular-nums" style="color: var(--ink); font-weight: 800;">
                                    Rp {{ number_format($order->total_bayar, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>

                        <div class="py-3">
                            <div class="row g-2">
                                @foreach($order->detail as $d)
                                    <div class="col-md-6 col-lg-4">
                                        <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background: #F8FAFC; border: 1px solid #F1F5F9;">
                                            @if($d->barang?->gambar_url)
                                                <img src="{{ $d->barang->gambar_url }}" alt="" class="rounded-2 object-fit-cover flex-shrink-0" style="width: 42px; height: 42px;">
                                            @else
                                                <div class="rounded-2 bg-white border d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px; color: var(--sky);">
                                                    <i class="bi bi-box"></i>
                                                </div>
                                            @endif
                                            <div class="flex-grow-1 min-w-0">
                                                <div class="fw-bold small text-truncate">{{ $d->barang?->nama_barang ?? 'Produk dihapus' }}</div>
                                                <div class="text-secondary tabular-nums" style="font-size: 0.76rem;">
                                                    {{ $d->jumlah }} &times; Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}
                                                </div>
                                            </div>
                                            <div class="fw-bold small tabular-nums text-end">
                                                Rp {{ number_format($d->subtotal, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-2 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div class="small text-secondary">
                                @if($order->status === 'selesai')
                                    Tunai: <strong class="tabular-nums">Rp {{ number_format($order->uang_tunai, 0, ',', '.') }}</strong> &bull;
                                    Kembali: <strong class="tabular-nums text-success">Rp {{ number_format($order->kembalian, 0, ',', '.') }}</strong>
                                @elseif($order->status === 'menunggu')
                                    <i class="bi bi-info-circle text-warning me-1"></i>Stok akan otomatis dipotong saat kasir mengonfirmasi pembayaran.
                                @endif
                            </div>
                            <div class="d-flex gap-2">
                                @if($order->status === 'menunggu')
                                    <form action="{{ route('pelanggan.pesanan.batal', $order) }}" method="POST"
                                          data-confirm="Yakin ingin membatalkan pesanan {{ $order->kode_transaksi }}?"
                                          data-confirm-title="Batalkan Pesanan"
                                          data-confirm-ok="Ya, Batalkan">
                                        @csrf
                                        <button type="submit" class="btn btn-soft-danger btn-sm">
                                            <i class="bi bi-x-lg me-1"></i> Batalkan
                                        </button>
                                    </form>
                                @endif
                                <button type="button" class="btn btn-ice btn-sm" onclick='reorder(@json($reorderItems))'>
                                    <i class="bi bi-arrow-repeat me-1"></i> Pesan Lagi
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @endif
</div>

{{-- OFFCANVAS KERANJANG BELANJA --}}
<div class="offcanvas offcanvas-end border-0 shadow-lg" tabindex="-1" id="cartDrawer" style="width: min(410px, 100vw);">
    <div class="offcanvas-header border-bottom py-3 px-4" style="background: #F0F9FF;">
        <div class="d-flex align-items-center gap-2">
            <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: var(--orange); color: #fff;">
                <i class="bi bi-cart3"></i>
            </span>
            <div>
                <h6 class="offcanvas-title fw-extrabold mb-0" style="font-weight: 800;">Keranjang Belanja</h6>
                <div class="text-secondary" style="font-size: 0.74rem;">Bayar langsung di meja kasir Ayyara</div>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>

    <div class="offcanvas-body p-3 d-flex flex-column">
        <div id="cartItemsList" class="flex-grow-1 overflow-auto d-flex flex-column gap-2 pe-1"></div>

        <div id="cartEmptyState" class="text-center py-5 my-auto">
            <div class="mx-auto mb-3 rounded-circle d-inline-flex align-items-center justify-content-center"
                 style="width: 64px; height: 64px; background: #EFF6FF; color: #0284C7;">
                <i class="bi bi-basket2 fs-2"></i>
            </div>
            <div class="fw-bold mb-1">Keranjang masih kosong</div>
            <p class="text-secondary small mb-0">Tambahkan produk frozen food pilihan Anda untuk mulai memesan.</p>
        </div>

        <div class="border-top pt-3 mt-3" id="cartFooter" style="display: none;">
            <div class="d-flex justify-content-between align-items-center mb-1 small text-secondary">
                <span>Total Item</span>
                <span class="fw-bold tabular-nums" id="cartTotalQty">0 item</span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fw-bold">Total Bayar</span>
                <span class="fw-extrabold fs-4 tabular-nums" style="color: var(--sky-deep); font-weight: 800;" id="cartTotalRp">Rp 0</span>
            </div>
            <button type="button" id="btnCheckoutPelanggan" class="btn btn-orange w-100 py-2" onclick="submitCheckout()">
                <i class="bi bi-bag-check-fill me-1"></i> Checkout Sekarang
            </button>
            <button type="button" class="btn btn-link btn-sm text-danger text-decoration-none w-100 mt-1 fw-semibold" onclick="clearCart()">
                Kosongkan Keranjang
            </button>
        </div>
    </div>
</div>
@endsection

@section('bottom-nav')
<nav class="mobile-bottom-nav d-md-none">
    <div class="row g-1 text-center">
        <div class="col-3">
            <a href="{{ route('pelanggan.menu') }}" class="mobile-bottom-item {{ $activeTab === 'menu' && $filter === 'semua' ? 'active' : '' }}">
                <i class="bi bi-house-door-fill"></i>
                <span>Beranda</span>
            </a>
        </div>
        <div class="col-3">
            <a href="{{ route('pelanggan.menu', ['filter' => 'terlaris']) }}#katalogProduk" class="mobile-bottom-item {{ $activeTab === 'menu' && $filter !== 'semua' ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i>
                <span>Menu</span>
            </a>
        </div>
        <div class="col-3">
            <button type="button" class="mobile-bottom-item" data-bs-toggle="offcanvas" data-bs-target="#cartDrawer">
                <i class="bi bi-cart3"></i>
                <span>Keranjang</span>
                <span id="mobileCartBadge" class="position-absolute badge rounded-pill"
                      style="top: 2px; right: 16%; background: #FF7A00; font-size: 0.62rem; display: none;">0</span>
            </button>
        </div>
        <div class="col-3">
            <a href="{{ route('pelanggan.pesanan') }}" class="mobile-bottom-item {{ $activeTab === 'pesanan' ? 'active' : '' }}">
                <i class="bi bi-bag-check-fill"></i>
                <span>Pesanan</span>
                @if($pesananMenungguCount > 0)
                    <span class="position-absolute badge rounded-pill" style="top: 2px; right: 16%; background: #EAB308; color: #422006; font-size: 0.62rem;">
                        {{ $pesananMenungguCount }}
                    </span>
                @endif
            </a>
        </div>
    </div>
</nav>
@endsection

@push('scripts')
<script>
    const CART_KEY = 'ayyara_cart_user_{{ Auth::id() }}';
    let cart = [];

    function loadCart() {
        try { cart = JSON.parse(localStorage.getItem(CART_KEY) || '[]'); } catch { cart = []; }
        renderCart();
    }

    function saveCart() {
        localStorage.setItem(CART_KEY, JSON.stringify(cart));
        renderCart();
    }

    function stepCardQty(id, delta, maxStok) {
        const input = document.getElementById('qty-' + id);
        if (!input) return;
        let v = parseInt(input.value || '1', 10) + delta;
        if (v < 1) v = 1;
        if (maxStok > 0 && v > maxStok) {
            v = maxStok;
            window.ayyaraToast('Maksimal sesuai stok tersedia (' + maxStok + ').', 'warning');
        }
        input.value = v;
    }

    function addToCart(item) {
        const qtyInput = document.getElementById('qty-' + item.barang_id);
        const qty = Math.max(1, parseInt(qtyInput?.value || '1', 10));
        if (item.stok <= 0) {
            window.ayyaraToast('Maaf, stok ' + item.nama + ' sedang habis.', 'danger');
            return;
        }
        const existing = cart.find(c => c.barang_id === item.barang_id);
        if (existing) {
            const nextQty = existing.jumlah + qty;
            if (nextQty > item.stok) {
                existing.jumlah = item.stok;
                window.ayyaraToast('Jumlah disesuaikan ke sisa stok (' + item.stok + ').', 'warning');
            } else {
                existing.jumlah = nextQty;
                window.ayyaraToast(item.nama + ' (+' + qty + ') ditambahkan ke keranjang.', 'success');
            }
        } else {
            cart.push({
                barang_id: item.barang_id,
                nama: item.nama,
                harga: item.harga,
                satuan: item.satuan,
                stok: item.stok,
                gambar: item.gambar,
                jumlah: Math.min(qty, item.stok),
            });
            window.ayyaraToast(item.nama + ' ditambahkan ke keranjang.', 'success');
        }
        if (qtyInput) qtyInput.value = 1;
        saveCart();
    }

    function updateCartQty(barangId, delta) {
        const idx = cart.findIndex(c => c.barang_id === barangId);
        if (idx === -1) return;
        const item = cart[idx];
        const next = item.jumlah + delta;
        if (next <= 0) {
            cart.splice(idx, 1);
        } else if (next > item.stok) {
            window.ayyaraToast('Stok maksimal ' + item.stok + ' ' + item.satuan, 'warning');
            return;
        } else {
            item.jumlah = next;
        }
        saveCart();
    }

    function removeCartItem(barangId) {
        cart = cart.filter(c => c.barang_id !== barangId);
        saveCart();
    }

    function clearCart() {
        cart = [];
        saveCart();
    }

    function reorder(items) {
        let added = 0;
        items.forEach(item => {
            if (item.stok <= 0) return;
            const existing = cart.find(c => c.barang_id === item.barang_id);
            const qty = Math.min(item.jumlah, item.stok);
            if (existing) {
                existing.jumlah = Math.min(existing.jumlah + qty, item.stok);
            } else {
                cart.push({ ...item, jumlah: qty });
            }
            added++;
        });
        saveCart();
        if (added > 0) {
            const drawer = bootstrap.Offcanvas.getOrCreateInstance(document.getElementById('cartDrawer'));
            drawer.show();
            window.ayyaraToast('Item pesanan sebelumnya dimuat ke keranjang.', 'info');
        } else {
            window.ayyaraToast('Maaf, stok produk dari pesanan tersebut sedang habis.', 'warning');
        }
    }

    function renderCart() {
        const listEl = document.getElementById('cartItemsList');
        const emptyEl = document.getElementById('cartEmptyState');
        const footerEl = document.getElementById('cartFooter');
        const navBadge = document.getElementById('navCartCount');
        const mobBadge = document.getElementById('mobileCartBadge');

        const totalQty = cart.reduce((s, i) => s + i.jumlah, 0);
        const totalRp = cart.reduce((s, i) => s + i.harga * i.jumlah, 0);

        navBadge.textContent = totalQty;
        if (mobBadge) {
            mobBadge.textContent = totalQty;
            mobBadge.style.display = totalQty > 0 ? 'inline-block' : 'none';
        }

        if (cart.length === 0) {
            listEl.innerHTML = '';
            emptyEl.style.display = 'block';
            footerEl.style.display = 'none';
            return;
        }

        emptyEl.style.display = 'none';
        footerEl.style.display = 'block';
        document.getElementById('cartTotalQty').textContent = totalQty + ' item';
        document.getElementById('cartTotalRp').textContent = window.formatRp(totalRp);

        listEl.innerHTML = cart.map(item => `
            <div class="d-flex align-items-center gap-2 p-2 rounded-3 border bg-white">
                <div class="rounded-2 overflow-hidden flex-shrink-0 bg-light d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    ${item.gambar ? `<img src="${item.gambar}" class="w-100 h-100 object-fit-cover" alt="">` : `<i class="bi bi-box text-primary"></i>`}
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="fw-bold small text-truncate">${item.nama}</div>
                    <div class="text-secondary tabular-nums" style="font-size: 0.76rem;">${window.formatRp(item.harga)} / ${item.satuan}</div>
                    <div class="d-flex align-items-center justify-content-between mt-1">
                        <div class="stepper" style="height: 28px;">
                            <button type="button" onclick="updateCartQty(${item.barang_id}, -1)" style="width: 24px;">&minus;</button>
                            <input type="text" value="${item.jumlah}" readonly style="width: 28px; font-size: 0.78rem;">
                            <button type="button" onclick="updateCartQty(${item.barang_id}, 1)" style="width: 24px;">+</button>
                        </div>
                        <span class="fw-bold small tabular-nums" style="color: var(--sky-deep);">${window.formatRp(item.harga * item.jumlah)}</span>
                    </div>
                </div>
                <button type="button" class="btn btn-sm text-danger p-1 align-self-start" onclick="removeCartItem(${item.barang_id})" title="Hapus">
                    <i class="bi bi-trash3"></i>
                </button>
            </div>
        `).join('');
    }

    async function toggleFavorit(btn, barangId) {
        try {
            const res = await fetch(`{{ url('/pelanggan/favorit') }}/${barangId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': window.csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                }
            });
            const data = await res.json();
            if (data.ok) {
                const icon = btn.querySelector('i');
                btn.classList.toggle('active', data.favorit);
                btn.classList.remove('pop');
                void btn.offsetWidth;
                btn.classList.add('pop');
                icon.className = data.favorit ? 'bi bi-heart-fill' : 'bi bi-heart';
                window.ayyaraToast(data.message, data.favorit ? 'success' : 'info');
            }
        } catch {
            window.ayyaraToast('Gagal memperbarui favorit.', 'danger');
        }
    }

    async function submitCheckout() {
        if (cart.length === 0) return;
        const btn = document.getElementById('btnCheckoutPelanggan');
        btn.disabled = true;
        const oldHtml = btn.innerHTML;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';

        try {
            const res = await fetch(`{{ route('pelanggan.checkout') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    items: cart.map(c => ({ barang_id: c.barang_id, jumlah: c.jumlah }))
                })
            });
            const data = await res.json();
            if (res.ok && data.ok) {
                cart = [];
                saveCart();
                window.ayyaraToast(data.message, 'success');
                setTimeout(() => { window.location.href = data.redirect; }, 650);
            } else {
                window.ayyaraToast(data.message || 'Gagal melakukan checkout.', 'danger');
                btn.disabled = false;
                btn.innerHTML = oldHtml;
            }
        } catch {
            window.ayyaraToast('Terjadi kesalahan jaringan. Coba lagi.', 'danger');
            btn.disabled = false;
            btn.innerHTML = oldHtml;
        }
    }

    loadCart();
</script>
@endpush
