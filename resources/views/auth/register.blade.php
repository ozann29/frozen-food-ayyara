@extends('layouts.app')

@section('title', 'Daftar Pelanggan')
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
        max-width: 920px;
        border-radius: 24px;
        overflow: hidden;
        background: #FFFFFF;
        border: 1px solid rgba(203, 213, 225, 0.85);
        box-shadow: 0 24px 60px -28px rgba(12, 74, 110, 0.28);
    }
    .auth-brand-panel {
        background:
            radial-gradient(circle at 22% 18%, rgba(255, 255, 255, 0.22) 0%, transparent 45%),
            linear-gradient(155deg, #0EA5E9 0%, #0284C7 55%, #0369A1 100%);
        color: #FFFFFF;
        position: relative;
        padding: 40px 34px;
    }
    .auth-form-panel {
        padding: 38px 38px;
    }
    @media (max-width: 767.98px) {
        .auth-brand-panel { padding: 26px 22px; }
        .auth-form-panel { padding: 26px 20px; }
    }
</style>
@endpush

@section('content')
<div class="auth-shell">
    <div class="auth-card row g-0">
        <div class="col-lg-5 auth-brand-panel d-flex flex-column justify-content-between">
            <div>
                <div class="d-inline-flex align-items-center gap-2 mb-4 px-3 py-1 rounded-pill"
                     style="background: rgba(255,255,255,0.18); font-size: 0.75rem; font-weight: 700;">
                    <i class="bi bi-stars"></i> Khusus Akun Pelanggan
                </div>
                <h3 class="text-white fw-extrabold mb-2" style="font-weight: 800;">Gabung Frozen Food Ayyara</h3>
                <p class="opacity-90 small lh-lg mb-4">
                    Buat akun pelanggan dalam hitungan detik. Kode pelanggan unik (contoh: <strong>P003</strong>) akan dibuat otomatis oleh sistem untuk memudahkan pengambilan pesanan di kasir.
                </p>
                <div class="rounded-4 p-3" style="background: rgba(255,255,255,0.13); border: 1px solid rgba(255,255,255,0.22);">
                    <div class="d-flex align-items-center gap-2 small fw-bold mb-2">
                        <i class="bi bi-check2-circle"></i> Simpan produk favorit Anda
                    </div>
                    <div class="d-flex align-items-center gap-2 small fw-bold mb-2">
                        <i class="bi bi-check2-circle"></i> Pantau status pesanan real-time
                    </div>
                    <div class="d-flex align-items-center gap-2 small fw-bold">
                        <i class="bi bi-check2-circle"></i> Tombol "Pesan Lagi" sekali klik
                    </div>
                </div>
            </div>
            <div class="mt-4 pt-3 border-top border-white border-opacity-25 small opacity-85">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-white fw-bold text-decoration-underline ms-1">Masuk di sini</a>
            </div>
        </div>

        <div class="col-lg-7 auth-form-panel">
            <h4 class="fw-extrabold mb-1" style="font-weight: 800;">Registrasi Pelanggan</h4>
            <p class="text-secondary small mb-4">Lengkapi data berikut untuk mulai berbelanja.</p>

            @if($errors->any())
                <div class="alert border-0 py-2 px-3 mb-3 rounded-3 small" style="background: #FEE2E2; color: #991B1B;">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="nama" class="form-label-ayyara">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama') }}"
                           class="form-control form-control-ayyara" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label-ayyara">Username</label>
                    <input type="text" name="username" id="username" value="{{ old('username') }}"
                           class="form-control form-control-ayyara" placeholder="Huruf/angka tanpa spasi, contoh: rina_shop" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label for="password" class="form-label-ayyara">Password</label>
                        <input type="password" name="password" id="password"
                               class="form-control form-control-ayyara" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="col-sm-6">
                        <label for="password_confirmation" class="form-label-ayyara">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               class="form-control form-control-ayyara" placeholder="Ulangi password" required>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="toggleRegPwd">
                    <label class="form-check-label small text-secondary" for="toggleRegPwd">Tampilkan Password</label>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-orange flex-fill py-2">
                        <i class="bi bi-person-plus-fill me-1"></i> Buat Akun Pelanggan
                    </button>
                    <a href="{{ route('login') }}" class="btn btn-soft-muted px-4 py-2">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('toggleRegPwd')?.addEventListener('change', function () {
        const t = this.checked ? 'text' : 'password';
        document.getElementById('password').type = t;
        document.getElementById('password_confirmation').type = t;
    });
</script>
@endpush
