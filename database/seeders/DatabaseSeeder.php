<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Favorit;
use App\Models\LaporanKeuangan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun default untuk 4 role
        $owner = User::updateOrCreate(
            ['username' => 'soleh'],
            [
                'kode_akun' => 'OWN001',
                'nama' => 'Soleh Hidayat',
                'password' => 'password',
                'role' => 'owner',
            ]
        );

        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'kode_akun' => 'A001',
                'nama' => 'Admin Ayyara',
                'password' => 'password',
                'role' => 'admin',
            ]
        );

        $kasir = User::updateOrCreate(
            ['username' => 'sri'],
            [
                'kode_akun' => 'K001',
                'nama' => 'Sri Wahyuni',
                'password' => 'password',
                'role' => 'kasir',
            ]
        );

        $ozan = User::updateOrCreate(
            ['username' => 'ozan'],
            [
                'kode_akun' => 'P001',
                'nama' => 'Ozan Pratama',
                'password' => 'password',
                'role' => 'pelanggan',
            ]
        );

        $rina = User::updateOrCreate(
            ['username' => 'rina'],
            [
                'kode_akun' => 'P002',
                'nama' => 'Rina Marlina',
                'password' => 'password',
                'role' => 'pelanggan',
            ]
        );

        // 2. Katalog produk frozen food (minimal 8 wajib, disediakan 10 lengkap 5 kategori)
        $produkList = [
            [
                'kode_barang' => 'B001',
                'nama_barang' => 'Bakso Ayam Champ',
                'kategori' => 'Bakso',
                'harga' => 24000,
                'stok' => 38,
                'satuan' => 'pack',
                'gambar' => 'barang/bakso-ayam-champ.jpg',
                'is_terlaris' => true,
            ],
            [
                'kode_barang' => 'B002',
                'nama_barang' => 'Bakso Ayam Salam',
                'kategori' => 'Bakso',
                'harga' => 22000,
                'stok' => 26,
                'satuan' => 'pack',
                'gambar' => 'barang/bakso-ayam-salam.svg',
                'is_terlaris' => false,
            ],
            [
                'kode_barang' => 'B003',
                'nama_barang' => 'Bakso Sapi So Good',
                'kategori' => 'Bakso',
                'harga' => 34000,
                'stok' => 18,
                'satuan' => 'pack',
                'gambar' => 'barang/bakso-sapi-sogood.jpg',
                'is_terlaris' => true,
            ],
            [
                'kode_barang' => 'B004',
                'nama_barang' => 'Crab Stick',
                'kategori' => 'Lainnya',
                'harga' => 18000,
                'stok' => 9,
                'satuan' => 'pack',
                'gambar' => 'barang/crab-stick.svg',
                'is_terlaris' => false,
            ],
            [
                'kode_barang' => 'B005',
                'nama_barang' => 'Chikuwa',
                'kategori' => 'Lainnya',
                'harga' => 21000,
                'stok' => 32,
                'satuan' => 'pack',
                'gambar' => 'barang/chikuwa.jpg',
                'is_terlaris' => false,
            ],
            [
                'kode_barang' => 'B006',
                'nama_barang' => 'Dumpling Keju',
                'kategori' => 'Dimsum',
                'harga' => 26000,
                'stok' => 7,
                'satuan' => 'pack',
                'gambar' => 'barang/dumpling-keju.svg',
                'is_terlaris' => true,
            ],
            [
                'kode_barang' => 'B007',
                'nama_barang' => 'Cireng Isi',
                'kategori' => 'Lainnya',
                'harga' => 16000,
                'stok' => 44,
                'satuan' => 'pack',
                'gambar' => 'barang/cireng-isi.svg',
                'is_terlaris' => true,
            ],
            [
                'kode_barang' => 'B008',
                'nama_barang' => 'Nugget Ayam',
                'kategori' => 'Nugget',
                'harga' => 38000,
                'stok' => 29,
                'satuan' => 'pack',
                'gambar' => 'barang/nugget-ayam.jpg',
                'is_terlaris' => true,
            ],
            [
                'kode_barang' => 'B009',
                'nama_barang' => 'Sosis Sapi Cocktail',
                'kategori' => 'Sosis',
                'harga' => 29000,
                'stok' => 6,
                'satuan' => 'pack',
                'gambar' => 'barang/sosis-sapi.svg',
                'is_terlaris' => false,
            ],
            [
                'kode_barang' => 'B010',
                'nama_barang' => 'Dimsum Ayam Udang',
                'kategori' => 'Dimsum',
                'harga' => 30000,
                'stok' => 24,
                'satuan' => 'pack',
                'gambar' => 'barang/dimsum-ayam-udang.jpg',
                'is_terlaris' => false,
            ],
        ];

        $barangMap = [];
        foreach ($produkList as $item) {
            $barangMap[$item['kode_barang']] = Barang::updateOrCreate(
                ['kode_barang' => $item['kode_barang']],
                $item
            );
        }

        // 3. Favorit awal untuk pelanggan Ozan
        foreach (['B001', 'B003', 'B008'] as $kode) {
            Favorit::firstOrCreate([
                'user_id' => $ozan->id,
                'barang_id' => $barangMap[$kode]->id,
            ]);
        }

        // 4. Sample Transaksi agar KPI, Grafik, dan Antrean Kasir langsung terisi
        $today = Carbon::today();

        if (Transaksi::count() === 0) {
            $sampleOrders = [
                [
                    'kode' => 'TRX-' . $today->copy()->subDays(4)->format('Ymd') . '-001',
                    'user_id' => null,
                    'kasir_id' => $kasir->id,
                    'tanggal' => $today->copy()->subDays(4)->toDateString(),
                    'jalur' => 'langsung',
                    'status' => 'selesai',
                    'tunai' => 150000,
                    'items' => [['B001', 2], ['B008', 2]],
                ],
                [
                    'kode' => 'APP-812401',
                    'user_id' => $ozan->id,
                    'kasir_id' => $kasir->id,
                    'tanggal' => $today->copy()->subDays(3)->toDateString(),
                    'jalur' => 'aplikasi',
                    'status' => 'selesai',
                    'tunai' => 120000,
                    'items' => [['B003', 2], ['B007', 3]],
                ],
                [
                    'kode' => 'TRX-' . $today->copy()->subDays(2)->format('Ymd') . '-001',
                    'user_id' => null,
                    'kasir_id' => $kasir->id,
                    'tanggal' => $today->copy()->subDays(2)->toDateString(),
                    'jalur' => 'langsung',
                    'status' => 'selesai',
                    'tunai' => 150000,
                    'items' => [['B006', 3], ['B005', 2], ['B004', 1]],
                ],
                [
                    'kode' => 'TRX-' . $today->copy()->subDays(1)->format('Ymd') . '-001',
                    'user_id' => null,
                    'kasir_id' => $kasir->id,
                    'tanggal' => $today->copy()->subDays(1)->toDateString(),
                    'jalur' => 'langsung',
                    'status' => 'selesai',
                    'tunai' => 200000,
                    'items' => [['B008', 3], ['B001', 3]],
                ],
                [
                    'kode' => 'APP-824115',
                    'user_id' => $rina->id,
                    'kasir_id' => $kasir->id,
                    'tanggal' => $today->toDateString(),
                    'jalur' => 'aplikasi',
                    'status' => 'selesai',
                    'tunai' => 100000,
                    'items' => [['B010', 2], ['B007', 2]],
                ],
                [
                    'kode' => 'TRX-' . $today->format('Ymd') . '-001',
                    'user_id' => null,
                    'kasir_id' => $kasir->id,
                    'tanggal' => $today->toDateString(),
                    'jalur' => 'langsung',
                    'status' => 'selesai',
                    'tunai' => 100000,
                    'items' => [['B003', 1], ['B009', 2]],
                ],
                // 2 pesanan menunggu pembayaran di kasir
                [
                    'kode' => 'APP-824963',
                    'user_id' => $ozan->id,
                    'kasir_id' => null,
                    'tanggal' => $today->toDateString(),
                    'jalur' => 'aplikasi',
                    'status' => 'menunggu',
                    'tunai' => 0,
                    'items' => [['B001', 2], ['B006', 1]],
                ],
                [
                    'kode' => 'APP-825104',
                    'user_id' => $rina->id,
                    'kasir_id' => null,
                    'tanggal' => $today->toDateString(),
                    'jalur' => 'aplikasi',
                    'status' => 'menunggu',
                    'tunai' => 0,
                    'items' => [['B008', 1], ['B005', 2], ['B007', 1]],
                ],
                // 1 pesanan dibatalkan
                [
                    'kode' => 'APP-820331',
                    'user_id' => $ozan->id,
                    'kasir_id' => $kasir->id,
                    'tanggal' => $today->copy()->subDays(2)->toDateString(),
                    'jalur' => 'aplikasi',
                    'status' => 'dibatalkan',
                    'tunai' => 0,
                    'items' => [['B002', 2]],
                ],
            ];

            foreach ($sampleOrders as $order) {
                $total = 0;
                $details = [];
                foreach ($order['items'] as [$kode, $qty]) {
                    $b = $barangMap[$kode];
                    $subtotal = $b->harga * $qty;
                    $total += $subtotal;
                    $details[] = [
                        'barang_id' => $b->id,
                        'jumlah' => $qty,
                        'harga_satuan' => $b->harga,
                        'subtotal' => $subtotal,
                    ];
                }

                $tunai = $order['status'] === 'selesai' ? max($order['tunai'], $total) : 0;
                $kembalian = $order['status'] === 'selesai' ? $tunai - $total : 0;

                $trx = Transaksi::create([
                    'kode_transaksi' => $order['kode'],
                    'user_id' => $order['user_id'],
                    'kasir_id' => $order['kasir_id'],
                    'tanggal' => $order['tanggal'],
                    'jalur' => $order['jalur'],
                    'total_bayar' => $total,
                    'uang_tunai' => $tunai,
                    'kembalian' => $kembalian,
                    'status' => $order['status'],
                ]);

                foreach ($details as $d) {
                    $d['transaksi_id'] = $trx->id;
                    DetailTransaksi::create($d);
                }
            }
        }

        // 5. Laporan keuangan awal (diinput Admin)
        if (LaporanKeuangan::count() === 0) {
            $totalPemasukan = (int) Transaksi::where('status', 'selesai')->sum('total_bayar');

            LaporanKeuangan::create([
                'tanggal' => $today->copy()->subDays(3)->toDateString(),
                'pemasukan' => $totalPemasukan,
                'pengeluaran' => 185000,
                'keterangan' => 'Tagihan Listrik Chest Freezer & Chiller',
                'laba_bersih' => $totalPemasukan - 185000,
                'created_by' => $admin->id,
            ]);

            LaporanKeuangan::create([
                'tanggal' => $today->copy()->subDays(1)->toDateString(),
                'pemasukan' => $totalPemasukan,
                'pengeluaran' => 75000,
                'keterangan' => 'Kantong Thermal & Es Gel Pengiriman',
                'laba_bersih' => $totalPemasukan - 75000,
                'created_by' => $admin->id,
            ]);

            LaporanKeuangan::create([
                'tanggal' => $today->toDateString(),
                'pemasukan' => $totalPemasukan,
                'pengeluaran' => 60000,
                'keterangan' => 'Kebersihan Toko & Kertas Struk Thermal 58mm',
                'laba_bersih' => $totalPemasukan - 60000,
                'created_by' => $admin->id,
            ]);
        }
    }
}
