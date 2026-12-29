@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
<div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="card-ayyara p-4 p-md-5 text-center" style="max-width: 460px;">
        <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle"
             style="width: 68px; height: 68px; background: #FEE2E2; color: #991B1B;">
            <i class="bi bi-shield-lock-fill fs-2"></i>
        </div>
        <div class="pill-badge pill-danger mb-2">Error 403</div>
        <h4 class="fw-extrabold mb-2" style="font-weight: 800;">Akses Tidak Diizinkan</h4>
        <p class="text-secondary small mb-4">
            {{ $exception->getMessage() ?: 'Akun Anda tidak memiliki izin untuk membuka halaman ini.' }}
        </p>
        <div class="d-flex gap-2 justify-content-center">
            @auth
                <a href="{{ Auth::user()->dashboardRoute() }}" class="btn btn-sky">
                    <i class="bi bi-house-door-fill me-1"></i> Ke Dashboard Saya
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-sky">Ke Halaman Login</a>
            @endauth
        </div>
    </div>
</div>
@endsection
