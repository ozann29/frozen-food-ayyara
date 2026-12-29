@extends('layouts.app')

@section('title', 'Struk ' . $transaksi->kode_transaksi)

@push('styles')
<style>
    .receipt-paper {
        width: 100%;
        max-width: 340px;
        margin: 0 auto;
        background: #FFFFFF;
        border: 1px dashed #CBD5E1;
        border-radius: 16px;
        padding: 24px 20px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #0F172A;
        box-shadow: 0 18px 40px -24px rgba(15, 23, 42, 0.25);
    }
    .receipt-divider {
        border-top: 1px dashed #94A3B8;
        margin: 12px 0;
    }
    @media print {
        body {
            background: #FFFFFF !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .receipt-paper {
            max-width: 58mm;
            width: 58mm;
            border: none;
            box-shadow: none;
            border-radius: 0;
            padding: 4mm 2mm;
            font-size: 11px;
        }
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <div class="no-print d-flex flex-wrap justify-content-center gap-2 mb-4">
        <a href="{{ $transaksi->jalur === 'aplikasi' ? route('kasir.pesanan') : route('kasir.dashboard') }}" class="btn btn-soft-muted">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke POS
        </a>
        <button type="button" class="btn btn-sky px-4" onclick="window.print()">
            <i class="bi bi-printer-fill me-1"></i> Cetak Struk Thermal
        </button>
    </div>

    <div class="receipt-paper">
        <div class="text-center">
            <div class="fw-extrabold fs-5 mb-0" style="font-weight: 800; letter-spacing: -0.02em;">FROZEN FOOD AYYARA</div>
            <div class="text-secondary" style="font-size: 0.74rem;">Aneka Olahan Beku Segar &amp; Berkualitas</div>
            <div class="text-secondary" style="font-size: 0.72rem;">Jl. Raya Pasar Segar No. 12 &bull; Telp. 0812-3456-7890</div>
        </div>

        <div class="receipt-divider"></div>

        <div style="font-size: 0.78rem;">
            <div class="d-flex justify-content-between mb-1">
                <span class="text-secondary">No. Transaksi</span>
                <span class="fw-bold tabular-nums">{{ $transaksi->kode_transaksi }}</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="text-secondary">Tanggal</span>
                <span class="tabular-nums">{{ $transaksi->tanggal->format('d/m/Y') }} {{ $transaksi->created_at->format('H:i') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="text-secondary">Jalur</span>
                <span class="fw-semibold text-capitalize">{{ $transaksi->jalur === 'aplikasi' ? 'Via Aplikasi' : 'Kasir Langsung' }}</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="text-secondary">Kasir</span>
                <span>{{ $transaksi->kasir?->nama ?? '-' }}</span>
            </div>
            @if($transaksi->pelanggan)
                <div class="d-flex justify-content-between">
                    <span class="text-secondary">Pelanggan</span>
                    <span>{{ $transaksi->pelanggan->nama }} ({{ $transaksi->pelanggan->kode_akun }})</span>
                </div>
            @endif
        </div>

        <div class="receipt-divider"></div>

        <div class="d-flex flex-column gap-2" style="font-size: 0.79rem;">
            @foreach($transaksi->detail as $d)
                <div>
                    <div class="fw-bold">{{ $d->barang?->nama_barang ?? 'Produk' }}</div>
                    <div class="d-flex justify-content-between tabular-nums">
                        <span class="text-secondary">{{ $d->jumlah }} &times; Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</span>
                        <span class="fw-semibold">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="receipt-divider"></div>

        <div style="font-size: 0.82rem;">
            <div class="d-flex justify-content-between fw-extrabold fs-6 mb-1" style="font-weight: 800;">
                <span>TOTAL</span>
                <span class="tabular-nums">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="text-secondary">Uang Tunai</span>
                <span class="fw-semibold tabular-nums">Rp {{ number_format($transaksi->uang_tunai, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-secondary">Kembalian</span>
                <span class="fw-bold tabular-nums">Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="receipt-divider"></div>

        <div class="text-center text-secondary" style="font-size: 0.73rem;">
            <div class="fw-bold text-dark mb-1">Terima kasih telah berbelanja!</div>
            <div>Simpan produk di freezer (-18&deg;C) agar tetap segar.</div>
            <div class="mt-2" style="font-size: 0.68rem;">Status: <strong class="text-uppercase">{{ $transaksi->status }}</strong></div>
        </div>
    </div>
</div>
@endsection
