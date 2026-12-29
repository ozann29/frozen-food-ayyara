@extends('layouts.app')

@section('title', 'Admin Panel')

@push('styles')
<style>
    .thumb-round {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #E0F2FE;
        background: #F0F9FF;
    }
    .summary-strip {
        background: linear-gradient(135deg, #FFFFFF 0%, #F0F9FF 100%);
        border: 1px solid #BAE6FD;
        border-radius: 16px;
        padding: 16px 20px;
    }
    .icon-circle {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
    .img-preview-box {
        width: 72px;
        height: 72px;
        border-radius: 14px;
        border: 1.5px dashed #BAE6FD;
        background: #F0F9FF;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--sky);
        flex-shrink: 0;
    }
    .img-preview-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>
@endpush

@section('topbar')
<header class="topbar-ayyara">
    <div class="container-fluid px-3 px-lg-4 py-2">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <a href="{{ route('admin.dashboard') }}" class="brand-lockup">
                <span class="brand-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="2" x2="12" y2="22"/>
                        <path d="M20 12H4"/>
                        <path d="m17 7-5 5-5-5"/>
                        <path d="m17 17-5-5-5 5"/>
                    </svg>
                </span>
                <span class="d-flex flex-column">
                    <span class="brand-title">Ayyara Admin</span>
                    <span class="brand-sub">Kelola Data</span>
                </span>
            </a>

            <nav class="nav-pill-track">
                @php
                    $tabs = [
                        'barang' => ['label' => 'Kelola Barang', 'icon' => 'bi-box-seam-fill'],
                        'pelanggan' => ['label' => 'Pelanggan', 'icon' => 'bi-people-fill'],
                        'transaksi' => ['label' => 'Riwayat Transaksi', 'icon' => 'bi-receipt-cutoff'],
                        'keuangan' => ['label' => 'Laporan Keuangan', 'icon' => 'bi-wallet2'],
                        'pegawai' => ['label' => 'Akun Pegawai', 'icon' => 'bi-person-badge-fill'],
                    ];
                @endphp
                @foreach($tabs as $key => $t)
                    <a href="{{ route('admin.dashboard', ['tab' => $key]) }}"
                       class="nav-pill-link {{ $activeTab === $key ? 'active' : '' }}">
                        <i class="bi {{ $t['icon'] }}"></i>
                        <span>{{ $t['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="d-flex align-items-center gap-2">
                <div class="user-chip d-none d-xl-inline-flex">
                    <span class="user-avatar">{{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}</span>
                    <span class="lh-sm">
                        <span class="d-block fw-bold" style="font-size: 0.78rem;">{{ Auth::user()->nama }}</span>
                        <span class="d-block text-secondary" style="font-size: 0.68rem;">Admin &bull; {{ Auth::user()->kode_akun }}</span>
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

    {{-- ================= TAB 1: KELOLA BARANG ================= --}}
    @if($activeTab === 'barang')
        <div class="row g-3">
            <div class="col-lg-4">
                <div class="card-ayyara p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-extrabold mb-0" id="barangFormTitle" style="font-weight: 800;">Tambah Produk Baru</h6>
                        <span class="pill-badge pill-app tabular-nums" id="barangKodeBadge">{{ $nextKodeBarang }}</span>
                    </div>

                    <form id="barangForm" action="{{ route('admin.barang.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="_method" id="barangMethod" value="POST">

                        <div class="mb-2">
                            <label class="form-label-ayyara">Nama Barang</label>
                            <input type="text" name="nama_barang" id="b_nama" class="form-control form-control-ayyara" placeholder="Contoh: Bakso Ikan Cedea" required>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label-ayyara">Kategori</label>
                                <select name="kategori" id="b_kategori" class="form-select form-select-ayyara" required>
                                    @foreach(['Bakso', 'Nugget', 'Dimsum', 'Sosis', 'Lainnya'] as $kat)
                                        <option value="{{ $kat }}">{{ $kat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label-ayyara">Satuan</label>
                                <select name="satuan" id="b_satuan" class="form-select form-select-ayyara" required>
                                    <option value="pack">pack</option>
                                    <option value="kg">kg</option>
                                    <option value="pcs">pcs</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-7">
                                <label class="form-label-ayyara">Harga (Rp)</label>
                                <input type="number" name="harga" id="b_harga" min="100" class="form-control form-control-ayyara tabular-nums" placeholder="25000" required>
                            </div>
                            <div class="col-5">
                                <label class="form-label-ayyara">Stok</label>
                                <input type="number" name="stok" id="b_stok" min="0" class="form-control form-control-ayyara tabular-nums" placeholder="20" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label-ayyara">Gambar Produk <span class="text-secondary fw-normal">(maks. 300 KB)</span></label>
                            <div class="d-flex align-items-center gap-3">
                                <div class="img-preview-box" id="b_previewBox">
                                    <i class="bi bi-image fs-4 opacity-50"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <input type="file" name="gambar" id="b_gambar" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm form-control-ayyara">
                                    <div class="text-secondary mt-1" style="font-size: 0.72rem;" id="b_fileHint">JPG, PNG, WEBP &bull; Maks 300 KB.</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="is_terlaris" id="b_terlaris" value="1">
                            <label class="form-check-label small fw-semibold" for="b_terlaris">Tandai sebagai Produk Terlaris</label>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" id="barangSubmitBtn" class="btn btn-sky flex-fill">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Barang
                            </button>
                            <button type="button" class="btn btn-soft-muted px-3" onclick="resetBarangForm()">Reset</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card-ayyara overflow-hidden">
                    <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h6 class="fw-extrabold mb-0" style="font-weight: 800;">Daftar Katalog Frozen Food</h6>
                            <div class="small text-secondary">{{ $barang->count() }} produk terdaftar</div>
                        </div>
                        <form action="{{ route('admin.dashboard') }}" method="GET" class="d-flex gap-2">
                            <input type="hidden" name="tab" value="barang">
                            <input type="search" name="q_barang" value="{{ $qBarang }}" class="form-control form-control-sm form-control-ayyara" placeholder="Cari produk...">
                            <button class="btn btn-ice btn-sm" type="submit">Cari</button>
                        </form>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-ayyara">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($barang as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if($item->gambar_url)
                                                    <img src="{{ $item->gambar_url }}" alt="" class="thumb-round">
                                                @else
                                                    <div class="thumb-round d-flex align-items-center justify-content-center text-primary">
                                                        <i class="bi bi-box-seam"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-bold text-dark">
                                                        {{ $item->nama_barang }}
                                                        @if($item->is_terlaris)
                                                            <span class="ms-1 pill-badge" style="background: #FFF4E8; color: #C25700; font-size: 0.65rem;">
                                                                <i class="bi bi-fire"></i> Terlaris
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="text-secondary small tabular-nums">{{ $item->kode_barang }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="pill-badge pill-neutral">{{ $item->kategori }}</span></td>
                                        <td class="fw-bold tabular-nums">Rp {{ number_format($item->harga, 0, ',', '.') }}<span class="text-secondary fw-normal">/{{ $item->satuan }}</span></td>
                                        <td>
                                            <span class="pill-badge tabular-nums {{ $item->stok <= 10 ? 'pill-danger' : 'pill-success' }}">
                                                {{ $item->stok }} {{ $item->satuan }}
                                            </span>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            @php
                                                $editBarangData = [
                                                    'id' => $item->id,
                                                    'kode' => $item->kode_barang,
                                                    'nama' => $item->nama_barang,
                                                    'kategori' => $item->kategori,
                                                    'harga' => $item->harga,
                                                    'stok' => $item->stok,
                                                    'satuan' => $item->satuan,
                                                    'is_terlaris' => $item->is_terlaris,
                                                    'gambar_url' => $item->gambar_url,
                                                ];
                                            @endphp
                                            <button type="button" class="btn btn-ice btn-sm py-1 px-2"
                                                    onclick='editBarang(@json($editBarangData))'>
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </button>
                                            <form action="{{ route('admin.barang.destroy', $item) }}" method="POST" class="d-inline"
                                                  data-confirm="Hapus produk {{ $item->nama_barang }}?"
                                                  data-confirm-title="Hapus Barang"
                                                  data-confirm-ok="Ya, Hapus">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-soft-danger btn-sm py-1 px-2">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center py-4 text-secondary">Data barang tidak ditemukan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    {{-- ================= TAB 2: KELOLA PELANGGAN ================= --}}
    @elseif($activeTab === 'pelanggan')
        <div class="row g-3">
            <div class="col-lg-4">
                <div class="card-ayyara p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-extrabold mb-0" id="pelFormTitle" style="font-weight: 800;">Tambah Pelanggan</h6>
                        <span class="pill-badge pill-app tabular-nums" id="pelKodeBadge">{{ $nextKodePelanggan }}</span>
                    </div>
                    <form id="pelForm" action="{{ route('admin.pelanggan.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="_method" id="pelMethod" value="POST">
                        <div class="mb-2">
                            <label class="form-label-ayyara">Nama Lengkap</label>
                            <input type="text" name="nama" id="p_nama" class="form-control form-control-ayyara" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label-ayyara">Username</label>
                            <input type="text" name="username" id="p_username" class="form-control form-control-ayyara" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-ayyara">Password <span class="text-secondary fw-normal" id="p_pwdHint">(min. 6 karakter)</span></label>
                            <input type="password" name="password" id="p_password" class="form-control form-control-ayyara" required>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" id="pelSubmitBtn" class="btn btn-sky flex-fill">Simpan Pelanggan</button>
                            <button type="button" class="btn btn-soft-muted px-3" onclick="resetPelForm()">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card-ayyara overflow-hidden">
                    <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h6 class="fw-extrabold mb-0" style="font-weight: 800;">Data Pelanggan</h6>
                            <div class="small text-secondary">{{ $pelanggan->count() }} akun terdaftar</div>
                        </div>
                        <form action="{{ route('admin.dashboard') }}" method="GET" class="d-flex gap-2">
                            <input type="hidden" name="tab" value="pelanggan">
                            <input type="search" name="q_pelanggan" value="{{ $qPelanggan }}" class="form-control form-control-sm form-control-ayyara" placeholder="Cari nama / kode...">
                            <button class="btn btn-ice btn-sm" type="submit">Cari</button>
                        </form>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-ayyara">
                            <thead>
                                <tr>
                                    <th>Kode Akun</th>
                                    <th>Nama Lengkap</th>
                                    <th>Username</th>
                                    <th>Terdaftar</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pelanggan as $p)
                                    <tr>
                                        <td><span class="pill-badge pill-app tabular-nums">{{ $p->kode_akun }}</span></td>
                                        <td class="fw-bold text-dark">{{ $p->nama }}</td>
                                        <td><code>{{ $p->username }}</code></td>
                                        <td class="text-secondary small">{{ $p->created_at?->format('d/m/Y') }}</td>
                                        <td class="text-end text-nowrap">
                                            @php $editPelData = ['id' => $p->id, 'kode' => $p->kode_akun, 'nama' => $p->nama, 'username' => $p->username]; @endphp
                                            <button type="button" class="btn btn-ice btn-sm py-1 px-2"
                                                    onclick='editPelanggan(@json($editPelData))'>
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </button>
                                            <form action="{{ route('admin.pelanggan.destroy', $p) }}" method="POST" class="d-inline"
                                                  data-confirm="Hapus akun pelanggan {{ $p->nama }}?"
                                                  data-confirm-title="Hapus Pelanggan"
                                                  data-confirm-ok="Ya, Hapus">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-soft-danger btn-sm py-1 px-2">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center py-4 text-secondary">Belum ada data pelanggan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    {{-- ================= TAB 3: RIWAYAT TRANSAKSI ================= --}}
    @elseif($activeTab === 'transaksi')
        <div class="summary-strip d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div class="d-flex align-items-center gap-3">
                <span class="icon-circle" style="background: #DCFCE7; color: #166534;">
                    <i class="bi bi-cash-stack"></i>
                </span>
                <div>
                    <div class="small fw-bold text-secondary text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Total Pemasukan (Transaksi Selesai)</div>
                    <div class="fw-extrabold fs-3 tabular-nums" style="font-weight: 800; color: var(--ink);">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                </div>
            </div>
            <form action="{{ route('admin.dashboard') }}" method="GET" class="d-flex gap-2">
                <input type="hidden" name="tab" value="transaksi">
                <input type="search" name="q_transaksi" value="{{ $qTransaksi }}" class="form-control form-control-sm form-control-ayyara" placeholder="Cari kode / kasir / jalur...">
                <button class="btn btn-sky btn-sm" type="submit">Cari</button>
            </form>
        </div>

        <div class="card-ayyara overflow-hidden">
            <div class="table-responsive">
                <table class="table table-ayyara">
                    <thead>
                        <tr>
                            <th>Kode Transaksi</th>
                            <th>Tanggal</th>
                            <th>Jalur</th>
                            <th>Pelanggan / Kasir</th>
                            <th>Item</th>
                            <th class="text-end">Total Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi as $trx)
                            <tr>
                                <td class="fw-bold tabular-nums" style="color: var(--sky-deep);">{{ $trx->kode_transaksi }}</td>
                                <td class="tabular-nums small">{{ $trx->tanggal->format('d/m/Y') }}</td>
                                <td>
                                    @if($trx->jalur === 'aplikasi')
                                        <span class="pill-badge pill-app">Via Aplikasi</span>
                                    @else
                                        <span class="pill-badge pill-pos">Langsung</span>
                                    @endif
                                </td>
                                <td class="small">
                                    <div><strong>{{ $trx->pelanggan?->nama ?? 'Pembeli Umum' }}</strong></div>
                                    <div class="text-secondary">Kasir: {{ $trx->kasir?->nama ?? '-' }}</div>
                                </td>
                                <td class="small">
                                    @foreach($trx->detail as $d)
                                        <span class="d-inline-block me-2">{{ $d->barang?->nama_barang }} <strong>(&times;{{ $d->jumlah }})</strong></span>
                                    @endforeach
                                </td>
                                <td class="text-end fw-extrabold tabular-nums" style="color: var(--ink);">
                                    Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4 text-secondary">Tidak ada riwayat transaksi selesai.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    {{-- ================= TAB 4: LAPORAN KEUANGAN ================= --}}
    @elseif($activeTab === 'keuangan')
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="card-ayyara-sm p-3 d-flex align-items-center gap-3">
                    <span class="icon-circle" style="background: #DBEAFE; color: #1E40AF;"><i class="bi bi-arrow-down-left-circle-fill"></i></span>
                    <div>
                        <div class="small text-secondary fw-semibold">Total Pemasukan</div>
                        <div class="fw-extrabold fs-5 tabular-nums" style="font-weight: 800;">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-ayyara-sm p-3 d-flex align-items-center gap-3">
                    <span class="icon-circle" style="background: #FEE2E2; color: #991B1B;"><i class="bi bi-arrow-up-right-circle-fill"></i></span>
                    <div>
                        <div class="small text-secondary fw-semibold">Total Pengeluaran</div>
                        <div class="fw-extrabold fs-5 tabular-nums text-danger" style="font-weight: 800;">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-ayyara-sm p-3 d-flex align-items-center gap-3">
                    <span class="icon-circle" style="background: #DCFCE7; color: #166534;"><i class="bi bi-wallet2"></i></span>
                    <div>
                        <div class="small text-secondary fw-semibold">Laba Bersih Akumulasi</div>
                        <div class="fw-extrabold fs-5 tabular-nums {{ $labaBersihTotal >= 0 ? 'text-success' : 'text-danger' }}" style="font-weight: 800;">
                            Rp {{ number_format($labaBersihTotal, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-4">
                <div class="card-ayyara p-3 p-md-4">
                    <h6 class="fw-extrabold mb-3" id="keuFormTitle" style="font-weight: 800;">Input Pengeluaran Operasional</h6>
                    <form id="keuForm" action="{{ route('admin.keuangan.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="_method" id="keuMethod" value="POST">

                        <div class="mb-2">
                            <label class="form-label-ayyara">Pemasukan Otomatis (dari Transaksi Selesai)</label>
                            <input type="text" class="form-control form-control-ayyara bg-light fw-bold tabular-nums"
                                   value="Rp {{ number_format($totalPemasukan, 0, ',', '.') }}" readonly>
                        </div>
                        <div class="mb-2">
                            <label class="form-label-ayyara">Tanggal</label>
                            <input type="date" name="tanggal" id="k_tanggal" value="{{ date('Y-m-d') }}" class="form-control form-control-ayyara" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label-ayyara">Pengeluaran (Rp)</label>
                            <input type="number" name="pengeluaran" id="k_pengeluaran" min="0" value="0"
                                   class="form-control form-control-ayyara tabular-nums" required
                                   oninput="calcLabaPreview({{ $totalPemasukan }})">
                        </div>
                        <div class="mb-2">
                            <label class="form-label-ayyara">Keterangan</label>
                            <input type="text" name="keterangan" id="k_keterangan" class="form-control form-control-ayyara" placeholder="Contoh: Listrik Freezer, Plastik Kemasan" required>
                        </div>
                        <div class="p-2 px-3 rounded-3 mb-3 d-flex justify-content-between align-items-center" style="background: #F0F9FF; border: 1px solid #BAE6FD;">
                            <span class="small fw-bold" style="color: var(--sky-deep);">Preview Laba Bersih</span>
                            <span class="fw-extrabold tabular-nums" id="k_labaPreview" style="color: #166534;">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" id="keuSubmitBtn" class="btn btn-sky flex-fill">Simpan Laporan</button>
                            <button type="button" class="btn btn-soft-muted px-3" onclick="resetKeuForm({{ $totalPemasukan }})">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card-ayyara overflow-hidden">
                    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="fw-extrabold mb-0" style="font-weight: 800;">Rekap Laporan Keuangan</h6>
                        <a href="{{ route('admin.keuangan.cetak') }}" target="_blank" class="btn btn-orange btn-sm">
                            <i class="bi bi-printer-fill me-1"></i> Print Laporan
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-ayyara">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Keterangan</th>
                                    <th class="text-end">Pemasukan</th>
                                    <th class="text-end">Pengeluaran</th>
                                    <th class="text-end">Laba Bersih</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($laporanKeuangan as $lk)
                                    <tr>
                                        <td class="tabular-nums small">{{ $lk->tanggal->format('d/m/Y') }}</td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $lk->keterangan }}</div>
                                            <div class="text-secondary" style="font-size: 0.7rem;">Oleh: {{ $lk->pembuat?->nama ?? '-' }}</div>
                                        </td>
                                        <td class="text-end tabular-nums">Rp {{ number_format($lk->pemasukan, 0, ',', '.') }}</td>
                                        <td class="text-end tabular-nums text-danger fw-semibold">Rp {{ number_format($lk->pengeluaran, 0, ',', '.') }}</td>
                                        <td class="text-end tabular-nums fw-bold {{ $lk->laba_bersih >= 0 ? 'text-success' : 'text-danger' }}">
                                            Rp {{ number_format($lk->laba_bersih, 0, ',', '.') }}
                                        </td>
                                        <td class="text-end text-nowrap">
                                            @php
                                                $editKeuData = [
                                                    'id' => $lk->id,
                                                    'tanggal' => $lk->tanggal->format('Y-m-d'),
                                                    'pengeluaran' => $lk->pengeluaran,
                                                    'keterangan' => $lk->keterangan,
                                                ];
                                            @endphp
                                            <button type="button" class="btn btn-ice btn-sm py-1 px-2"
                                                    onclick='editKeuangan(@json($editKeuData), {{ $totalPemasukan }})'>
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <form action="{{ route('admin.keuangan.destroy', $lk) }}" method="POST" class="d-inline"
                                                  data-confirm="Hapus catatan pengeluaran ini?"
                                                  data-confirm-title="Hapus Laporan"
                                                  data-confirm-ok="Ya, Hapus">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-soft-danger btn-sm py-1 px-2"><i class="bi bi-trash3"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center py-4 text-secondary">Belum ada catatan pengeluaran.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    {{-- ================= TAB 5: KELOLA AKUN PEGAWAI ================= --}}
    @else
        <div class="row g-3">
            <div class="col-lg-4">
                <div class="card-ayyara p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-extrabold mb-0" id="pegFormTitle" style="font-weight: 800;">Tambah Akun Pegawai</h6>
                        <span class="pill-badge pill-warning"><i class="bi bi-shield-check"></i> Max 1 Owner</span>
                    </div>
                    <form id="pegForm" action="{{ route('admin.pegawai.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="_method" id="pegMethod" value="POST">
                        <div class="mb-2">
                            <label class="form-label-ayyara">Nama Pegawai</label>
                            <input type="text" name="nama" id="pg_nama" class="form-control form-control-ayyara" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label-ayyara">Username</label>
                            <input type="text" name="username" id="pg_username" class="form-control form-control-ayyara" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label-ayyara">Peran (Role)</label>
                            <select name="role" id="pg_role" class="form-select form-select-ayyara" required>
                                <option value="kasir">Kasir</option>
                                <option value="admin">Admin</option>
                                <option value="owner" {{ $hasOwner ? 'disabled' : '' }}>Owner {{ $hasOwner ? '(Sudah Ada)' : '' }}</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-ayyara">Password <span class="text-secondary fw-normal" id="pg_pwdHint">(min. 6 karakter)</span></label>
                            <input type="password" name="password" id="pg_password" class="form-control form-control-ayyara" required>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" id="pegSubmitBtn" class="btn btn-sky flex-fill">Simpan Pegawai</button>
                            <button type="button" class="btn btn-soft-muted px-3" onclick="resetPegForm({{ $hasOwner ? 'true' : 'false' }})">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card-ayyara overflow-hidden">
                    <div class="p-3 border-bottom">
                        <h6 class="fw-extrabold mb-0" style="font-weight: 800;">Daftar Akun Pegawai (Owner, Admin, Kasir)</h6>
                        <div class="small text-secondary">Sistem memvalidasi hanya boleh ada 1 akun Owner utama.</div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-ayyara">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pegawai as $pg)
                                    <tr>
                                        <td class="fw-bold tabular-nums">{{ $pg->kode_akun }}</td>
                                        <td class="fw-bold text-dark">{{ $pg->nama }}</td>
                                        <td><code>{{ $pg->username }}</code></td>
                                        <td>
                                            @if($pg->role === 'owner')
                                                <span class="pill-badge" style="background: #FFF4E8; color: #C25700;"><i class="bi bi-star-fill"></i> Owner</span>
                                            @elseif($pg->role === 'admin')
                                                <span class="pill-badge pill-app">Admin</span>
                                            @else
                                                <span class="pill-badge pill-success">Kasir</span>
                                            @endif
                                        </td>
                                        <td class="text-end text-nowrap">
                                            @php $editPegData = ['id' => $pg->id, 'nama' => $pg->nama, 'username' => $pg->username, 'role' => $pg->role]; @endphp
                                            <button type="button" class="btn btn-ice btn-sm py-1 px-2"
                                                    onclick='editPegawai(@json($editPegData))'>
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </button>
                                            @if($pg->role !== 'owner' && $pg->id !== Auth::id())
                                                <form action="{{ route('admin.pegawai.destroy', $pg) }}" method="POST" class="d-inline"
                                                      data-confirm="Hapus akun pegawai {{ $pg->nama }}?"
                                                      data-confirm-title="Hapus Pegawai"
                                                      data-confirm-ok="Ya, Hapus">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-soft-danger btn-sm py-1 px-2"><i class="bi bi-trash3"></i></button>
                                                </form>
                                            @else
                                                <span class="pill-badge pill-neutral ms-1" title="Dilindungi"><i class="bi bi-lock-fill"></i></span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // Barang Form helpers
    const defaultBarangAction = `{{ route('admin.barang.store') }}`;
    const nextKodeBarang = `{{ $nextKodeBarang }}`;

    document.getElementById('b_gambar')?.addEventListener('change', function () {
        const file = this.files[0];
        const hint = document.getElementById('b_fileHint');
        const box = document.getElementById('b_previewBox');
        if (!file) return;
        if (file.size > 300 * 1024) {
            hint.innerHTML = '<span class="text-danger fw-bold">Ukuran melebihi 300 KB (' + Math.round(file.size/1024) + ' KB)!</span>';
            this.value = '';
            return;
        }
        hint.textContent = 'File siap diunggah (' + Math.round(file.size/1024) + ' KB).';
        const reader = new FileReader();
        reader.onload = e => { box.innerHTML = `<img src="${e.target.result}" alt="Preview">`; };
        reader.readAsDataURL(file);
    });

    function editBarang(item) {
        document.getElementById('barangForm').action = `{{ url('/admin/barang') }}/${item.id}`;
        document.getElementById('barangMethod').value = 'PUT';
        document.getElementById('barangFormTitle').textContent = 'Edit Produk';
        document.getElementById('barangKodeBadge').textContent = item.kode;
        document.getElementById('b_nama').value = item.nama;
        document.getElementById('b_kategori').value = item.kategori;
        document.getElementById('b_satuan').value = item.satuan;
        document.getElementById('b_harga').value = item.harga;
        document.getElementById('b_stok').value = item.stok;
        document.getElementById('b_terlaris').checked = !!item.is_terlaris;
        const box = document.getElementById('b_previewBox');
        box.innerHTML = item.gambar_url ? `<img src="${item.gambar_url}" alt="">` : '<i class="bi bi-image fs-4 opacity-50"></i>';
        const btn = document.getElementById('barangSubmitBtn');
        btn.className = 'btn btn-orange flex-fill';
        btn.innerHTML = '<i class="bi bi-save me-1"></i> Update Barang';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function resetBarangForm() {
        document.getElementById('barangForm').reset();
        document.getElementById('barangForm').action = defaultBarangAction;
        document.getElementById('barangMethod').value = 'POST';
        document.getElementById('barangFormTitle').textContent = 'Tambah Produk Baru';
        document.getElementById('barangKodeBadge').textContent = nextKodeBarang;
        document.getElementById('b_previewBox').innerHTML = '<i class="bi bi-image fs-4 opacity-50"></i>';
        document.getElementById('b_fileHint').textContent = 'JPG, PNG, WEBP • Maks 300 KB.';
        const btn = document.getElementById('barangSubmitBtn');
        btn.className = 'btn btn-sky flex-fill';
        btn.innerHTML = '<i class="bi bi-plus-circle me-1"></i> Tambah Barang';
    }

    // Pelanggan helpers
    function editPelanggan(p) {
        document.getElementById('pelForm').action = `{{ url('/admin/pelanggan') }}/${p.id}`;
        document.getElementById('pelMethod').value = 'PUT';
        document.getElementById('pelFormTitle').textContent = 'Edit Pelanggan';
        document.getElementById('pelKodeBadge').textContent = p.kode;
        document.getElementById('p_nama').value = p.nama;
        document.getElementById('p_username').value = p.username;
        document.getElementById('p_password').required = false;
        document.getElementById('p_pwdHint').textContent = '(kosongkan jika tidak diubah)';
        const btn = document.getElementById('pelSubmitBtn');
        btn.className = 'btn btn-orange flex-fill';
        btn.textContent = 'Update Pelanggan';
    }
    function resetPelForm() {
        document.getElementById('pelForm').reset();
        document.getElementById('pelForm').action = `{{ route('admin.pelanggan.store') }}`;
        document.getElementById('pelMethod').value = 'POST';
        document.getElementById('pelFormTitle').textContent = 'Tambah Pelanggan';
        document.getElementById('pelKodeBadge').textContent = `{{ $nextKodePelanggan }}`;
        document.getElementById('p_password').required = true;
        document.getElementById('p_pwdHint').textContent = '(min. 6 karakter)';
        const btn = document.getElementById('pelSubmitBtn');
        btn.className = 'btn btn-sky flex-fill';
        btn.textContent = 'Simpan Pelanggan';
    }

    // Keuangan helpers
    function calcLabaPreview(pemasukan) {
        const out = parseInt(document.getElementById('k_pengeluaran')?.value || '0', 10) || 0;
        const laba = pemasukan - out;
        const el = document.getElementById('k_labaPreview');
        if (!el) return;
        el.textContent = window.formatRp(laba);
        el.style.color = laba >= 0 ? '#166534' : '#991B1B';
    }
    function editKeuangan(lk, pemasukan) {
        document.getElementById('keuForm').action = `{{ url('/admin/keuangan') }}/${lk.id}`;
        document.getElementById('keuMethod').value = 'PUT';
        document.getElementById('keuFormTitle').textContent = 'Edit Catatan Pengeluaran';
        document.getElementById('k_tanggal').value = lk.tanggal;
        document.getElementById('k_pengeluaran').value = lk.pengeluaran;
        document.getElementById('k_keterangan').value = lk.keterangan;
        calcLabaPreview(pemasukan);
        const btn = document.getElementById('keuSubmitBtn');
        btn.className = 'btn btn-orange flex-fill';
        btn.textContent = 'Update Laporan';
    }
    function resetKeuForm(pemasukan) {
        document.getElementById('keuForm').reset();
        document.getElementById('keuForm').action = `{{ route('admin.keuangan.store') }}`;
        document.getElementById('keuMethod').value = 'POST';
        document.getElementById('keuFormTitle').textContent = 'Input Pengeluaran Operasional';
        document.getElementById('k_tanggal').value = `{{ date('Y-m-d') }}`;
        document.getElementById('k_pengeluaran').value = 0;
        calcLabaPreview(pemasukan);
        const btn = document.getElementById('keuSubmitBtn');
        btn.className = 'btn btn-sky flex-fill';
        btn.textContent = 'Simpan Laporan';
    }

    // Pegawai helpers
    function editPegawai(pg) {
        document.getElementById('pegForm').action = `{{ url('/admin/pegawai') }}/${pg.id}`;
        document.getElementById('pegMethod').value = 'PUT';
        document.getElementById('pegFormTitle').textContent = 'Edit Akun Pegawai';
        document.getElementById('pg_nama').value = pg.nama;
        document.getElementById('pg_username').value = pg.username;
        const roleSel = document.getElementById('pg_role');
        const ownerOpt = roleSel.querySelector('option[value="owner"]');
        if (pg.role === 'owner' && ownerOpt) ownerOpt.disabled = false;
        roleSel.value = pg.role;
        document.getElementById('pg_password').required = false;
        document.getElementById('pg_pwdHint').textContent = '(kosongkan jika tidak diubah)';
        const btn = document.getElementById('pegSubmitBtn');
        btn.className = 'btn btn-orange flex-fill';
        btn.textContent = 'Update Pegawai';
    }
    function resetPegForm(hasOwner) {
        document.getElementById('pegForm').reset();
        document.getElementById('pegForm').action = `{{ route('admin.pegawai.store') }}`;
        document.getElementById('pegMethod').value = 'POST';
        document.getElementById('pegFormTitle').textContent = 'Tambah Akun Pegawai';
        const ownerOpt = document.querySelector('#pg_role option[value="owner"]');
        if (ownerOpt) ownerOpt.disabled = hasOwner;
        document.getElementById('pg_password').required = true;
        document.getElementById('pg_pwdHint').textContent = '(min. 6 karakter)';
        const btn = document.getElementById('pegSubmitBtn');
        btn.className = 'btn btn-sky flex-fill';
        btn.textContent = 'Simpan Pegawai';
    }
</script>
@endpush
