@extends('layouts.app')

@section('title', 'Masuk')
@section('inline-errors', '1')

@push('styles')
<style>
    .auth-shell {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px 16px;
    }
    .auth-card {
        width: 100%;
        max-width: 980px;
        border-radius: 24px;
        overflow: hidden;
        background: #FFFFFF;
        border: 1px solid rgba(203, 213, 225, 0.85);
        box-shadow: 0 24px 60px -28px rgba(12, 74, 110, 0.28);
    }
    .auth-brand-panel {
        background:
            radial-gradient(circle at 18% 12%, rgba(125, 211, 252, 0.35) 0%, transparent 48%),
            linear-gradient(155deg, #0EA5E9 0%, #0284C7 52%, #0369A1 100%);
        color: #FFFFFF;
        position: relative;
        overflow: hidden;
        padding: 40px 36px;
    }
    .auth-grid-pattern {
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.14) 1px, transparent 1px);
        background-size: 20px 20px;
        pointer-events: none;
    }
    .auth-feature-tile {
        background: rgba(255, 255, 255, 0.13);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 14px;
        padding: 12px 14px;
        backdrop-filter: blur(6px);
    }
    .demo-chip {
        border: 1px dashed #BAE6FD;
        background: #F0F9FF;
        color: var(--sky-deep);
        border-radius: 999px;
        padding: 4px 11px;
        font-size: 0.74rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.14s ease;
    }
    .demo-chip:hover {
        background: #E0F2FE;
        border-color: var(--sky);
        border-style: solid;
    }
    .auth-form-panel {
        padding: 40px 38px;
    }
    @media (max-width: 767.98px) {
        .auth-brand-panel { padding: 28px 24px; }
        .auth-form-panel { padding: 28px 22px; }
    }
</style>
@endpush

@section('content')
<div class="auth-shell">
    <div class="auth-card row g-0">
        {{-- Sisi Kiri Biru --}}
        <div class="col-lg-5 auth-brand-panel d-flex flex-column justify-content-between">
            <div class="auth-grid-pattern"></div>
            <div class="position-relative">
                <div class="d-inline-flex align-items-center gap-2 mb-4 px-3 py-1 rounded-pill"
                     style="background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.25); font-size: 0.75rem; font-weight: 700;">
                    <i class="bi bi-snow2"></i> Fresh Cold-Storage System
                </div>

                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="bg-white text-primary rounded-4 d-flex align-items-center justify-content-center shadow-sm"
                         style="width: 52px; height: 52px; color: #0284C7 !important;">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="2" x2="12" y2="22"/>
                            <path d="M20 12H4"/>
                            <path d="m17 7-5 5-5-5"/>
                            <path d="m17 17-5-5-5 5"/>
                        </svg>
                    </div>
                    <div>
                        <div class="fw-extrabold fs-3 lh-1" style="font-weight: 800; letter-spacing: -0.03em;">Ayyara</div>
                        <div class="small fw-semibold opacity-75" style="letter-spacing: 0.14em; font-size: 0.68rem;">FROZEN FOOD</div>
                    </div>
                </div>

                <p class="mt-3 mb-4 opacity-90" style="font-size: 0.94rem; line-height: 1.6;">
                    Pesan aneka frozen food segar lebih cepat, pantau stok real-time, dan proses transaksi kasir lengkap dengan cetak struk thermal.
                </p>

                <div class="d-flex flex-column gap-2">
                    <div class="auth-feature-tile d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px; color: #0284C7;">
                            <i class="bi bi-bag-check-fill"></i>
                        </div>
                        <div class="small lh-sm">
                            <div class="fw-bold">Pesan Online, Bayar di Kasir</div>
                            <div class="opacity-75">Cukup tunjukkan kode APP ke kasir.</div>
                        </div>
                    </div>
                    <div class="auth-feature-tile d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px; color: #FF7A00;">
                            <i class="bi bi-receipt-cutoff"></i>
                        </div>
                        <div class="small lh-sm">
                            <div class="fw-bold">POS Cepat &amp; Stok Aman</div>
                            <div class="opacity-75">Pengurangan stok otomatis via transaksi atomik.</div>
                        </div>
                    </div>
                    <div class="auth-feature-tile d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px; color: #16A34A;">
                            <i class="bi bi-bar-chart-line-fill"></i>
                        </div>
                        <div class="small lh-sm">
                            <div class="fw-bold">Laporan &amp; Grafik Terpadu</div>
                            <div class="opacity-75">Rekap penjualan, stok kritis, dan laba bersih.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="position-relative mt-4 pt-3 border-top border-white border-opacity-25 small opacity-85 d-flex justify-content-between align-items-center">
                <span>&copy; {{ date('Y') }} Frozen Food Ayyara</span>
                <span class="fw-semibold"><i class="bi bi-thermometer-snow me-1"></i>-18&deg;C Fresh</span>
            </div>
        </div>

        {{-- Sisi Kanan Putih (Form Login) --}}
        <div class="col-lg-7 auth-form-panel d-flex flex-column justify-content-center">
            <div class="mb-4">
                <h3 class="fw-extrabold mb-1" style="font-weight: 800;">Masuk ke Akun</h3>
                <p class="text-secondary small mb-0">Pilih peran akun lalu masukkan username dan password Anda.</p>
            </div>

            @if($errors->any())
                <div class="alert border-0 d-flex align-items-start gap-2 py-2 px-3 mb-3 rounded-3"
                     style="background: #FEE2E2; color: #991B1B; font-size: 0.85rem;">
                    <i class="bi bi-exclamation-circle-fill mt-1"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" id="loginForm" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="role" class="form-label-ayyara">Masuk Sebagai (Role)</label>
                    <select name="role" id="role" class="form-select form-select-ayyara" required>
                        <option value="pelanggan" @selected(old('role', 'pelanggan') === 'pelanggan')>Pelanggan (Belanja Online)</option>
                        <option value="kasir" @selected(old('role') === 'kasir')>Kasir (POS &amp; Konfirmasi Pesanan)</option>
                        <option value="admin" @selected(old('role') === 'admin')>Admin (Stok, Data &amp; Keuangan)</option>
                        <option value="owner" @selected(old('role') === 'owner')>Owner (Monitoring &amp; Laporan)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label-ayyara">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-secondary"
                              style="border-radius: 11px 0 0 11px; border-color: var(--border-strong);">
                            <i class="bi bi-person"></i>
                        </span>
                        <input type="text"
                               name="username"
                               id="username"
                               value="{{ old('username') }}"
                               class="form-control form-control-ayyara border-start-0 ps-0"
                               style="border-radius: 0 11px 11px 0;"
                               placeholder="Contoh: ozan"
                               autocomplete="username"
                               required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label-ayyara">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-secondary"
                              style="border-radius: 11px 0 0 11px; border-color: var(--border-strong);">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control form-control-ayyara border-start-0 ps-0"
                               style="border-radius: 0 11px 11px 0;"
                               placeholder="Masukkan password"
                               autocomplete="current-password"
                               required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="togglePassword">
                        <label class="form-check-label small fw-medium text-secondary" for="togglePassword">
                            Tampilkan Password
                        </label>
                    </div>
                    <a href="{{ route('register') }}" class="small fw-bold text-decoration-none" style="color: var(--sky);">
                        Daftar Pelanggan <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-sky flex-fill py-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                    </button>
                    <button type="reset" class="btn btn-soft-muted px-4 py-2">
                        Reset
                    </button>
                </div>
            </form>

            {{-- Akun cepat untuk demo --}}
            <div class="mt-4 pt-3 border-top">
                <div class="small fw-bold text-secondary mb-2" style="font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.05em;">
                    Isi Cepat Akun Demo (password: <code>password</code>)
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="demo-chip" onclick="fillDemo('pelanggan','ozan')">
                        <i class="bi bi-bag me-1"></i>Pelanggan: ozan
                    </button>
                    <button type="button" class="demo-chip" onclick="fillDemo('kasir','sri')">
                        <i class="bi bi-calculator me-1"></i>Kasir: sri
                    </button>
                    <button type="button" class="demo-chip" onclick="fillDemo('admin','admin')">
                        <i class="bi bi-sliders me-1"></i>Admin: admin
                    </button>
                    <button type="button" class="demo-chip" onclick="fillDemo('owner','soleh')">
                        <i class="bi bi-graph-up-arrow me-1"></i>Owner: soleh
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const pwdInput = document.getElementById('password');
    document.getElementById('togglePassword')?.addEventListener('change', function () {
        pwdInput.type = this.checked ? 'text' : 'password';
    });

    function fillDemo(role, username) {
        document.getElementById('role').value = role;
        document.getElementById('username').value = username;
        document.getElementById('password').value = 'password';
    }
</script>
@endpush
