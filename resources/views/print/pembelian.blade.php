<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Pembelian — Frozen Food Ayyara</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; color: #0F172A; font-size: 13px; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="p-4">
    <div class="no-print mb-3 d-flex justify-content-end gap-2">
        <button onclick="window.close()" class="btn btn-outline-secondary btn-sm">Tutup</button>
        <button onclick="window.print()" class="btn btn-primary btn-sm">Cetak / Simpan PDF</button>
    </div>

    <div class="border-bottom pb-3 mb-3 d-flex justify-content-between align-items-end">
        <div>
            <h4 class="fw-bold mb-0">FROZEN FOOD AYYARA</h4>
            <div class="text-secondary small">Laporan Pembelian &amp; Penjualan</div>
        </div>
        <div class="text-end small">
            <div>Periode: <strong>{{ $tglMulai ?: 'Awal' }}</strong> s/d <strong>{{ $tglSelesai ?: 'Sekarang' }}</strong></div>
            <div>Dicetak: {{ now()->translatedFormat('d M Y, H:i') }} WIB</div>
        </div>
    </div>

    <table class="table table-bordered table-sm align-middle">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Jalur</th>
                <th>Pelanggan / Kasir</th>
                <th>Rincian</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembelian as $i => $trx)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td class="fw-semibold tabular-nums">{{ $trx->kode_transaksi }}</td>
                    <td class="tabular-nums">{{ $trx->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $trx->jalur === 'aplikasi' ? 'Via Aplikasi' : 'Langsung' }}</td>
                    <td>{{ $trx->pelanggan?->nama ?? 'Umum' }} / {{ $trx->kasir?->nama ?? '-' }}</td>
                    <td>
                        @foreach($trx->detail as $d)
                            <div>{{ $d->barang?->nama_barang }} (&times;{{ $d->jumlah }})</div>
                        @endforeach
                    </td>
                    <td class="text-end fw-bold tabular-nums">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="table-light">
                <th colspan="6" class="text-end">Total Pendapatan Terfilter</th>
                <th class="text-end tabular-nums fs-6">Rp {{ number_format($pendapatanTerfilter, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
</body>
</html>
