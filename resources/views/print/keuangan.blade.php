<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Keuangan — Frozen Food Ayyara</title>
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
            <div class="text-secondary small">Laporan Keuangan (Pemasukan, Pengeluaran &amp; Laba Bersih)</div>
        </div>
        <div class="text-end small">Dicetak: {{ now()->translatedFormat('d M Y, H:i') }} WIB</div>
    </div>

    <div class="row g-2 mb-3">
        <div class="col-4">
            <div class="border rounded p-2">
                <div class="small text-secondary">Total Pemasukan</div>
                <div class="fw-bold fs-6 tabular-nums">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-4">
            <div class="border rounded p-2">
                <div class="small text-secondary">Total Pengeluaran</div>
                <div class="fw-bold fs-6 tabular-nums text-danger">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-4">
            <div class="border rounded p-2">
                <div class="small text-secondary">Laba Bersih Akumulasi</div>
                <div class="fw-bold fs-6 tabular-nums text-success">Rp {{ number_format($labaBersihTotal, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <table class="table table-bordered table-sm align-middle">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Dicatat Oleh</th>
                <th class="text-end">Pemasukan</th>
                <th class="text-end">Pengeluaran</th>
                <th class="text-end">Laba Bersih</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporanKeuangan as $i => $lk)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td class="tabular-nums">{{ $lk->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $lk->keterangan }}</td>
                    <td>{{ $lk->pembuat?->nama ?? '-' }}</td>
                    <td class="text-end tabular-nums">Rp {{ number_format($lk->pemasukan, 0, ',', '.') }}</td>
                    <td class="text-end tabular-nums text-danger">Rp {{ number_format($lk->pengeluaran, 0, ',', '.') }}</td>
                    <td class="text-end tabular-nums fw-bold">Rp {{ number_format($lk->laba_bersih, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
