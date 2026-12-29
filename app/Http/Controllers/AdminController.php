<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\LaporanKeuangan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $activeTab = (string) $request->query('tab', 'barang');
        $allowedTabs = ['barang', 'pelanggan', 'transaksi', 'keuangan', 'pegawai'];
        if (! in_array($activeTab, $allowedTabs, true)) {
            $activeTab = 'barang';
        }

        // Barang
        $qBarang = trim((string) $request->query('q_barang', ''));
        $barangQuery = Barang::query();
        if ($qBarang !== '') {
            $barangQuery->where(function ($q) use ($qBarang) {
                $q->where('nama_barang', 'like', "%{$qBarang}%")
                  ->orWhere('kode_barang', 'like', "%{$qBarang}%")
                  ->orWhere('kategori', 'like', "%{$qBarang}%");
            });
        }
        $barang = $barangQuery->orderBy('kode_barang')->get();
        $nextKodeBarang = Barang::generateKodeBarang();

        // Pelanggan
        $qPelanggan = trim((string) $request->query('q_pelanggan', ''));
        $pelangganQuery = User::where('role', 'pelanggan');
        if ($qPelanggan !== '') {
            $pelangganQuery->where(function ($q) use ($qPelanggan) {
                $q->where('nama', 'like', "%{$qPelanggan}%")
                  ->orWhere('username', 'like', "%{$qPelanggan}%")
                  ->orWhere('kode_akun', 'like', "%{$qPelanggan}%");
            });
        }
        $pelanggan = $pelangganQuery->orderBy('kode_akun')->get();
        $nextKodePelanggan = User::generateKodeAkun('pelanggan');

        // Riwayat Transaksi Selesai
        $qTransaksi = trim((string) $request->query('q_transaksi', ''));
        $transaksiQuery = Transaksi::with(['pelanggan', 'kasir', 'detail.barang'])
            ->where('status', 'selesai');
        if ($qTransaksi !== '') {
            $transaksiQuery->where(function ($q) use ($qTransaksi) {
                $q->where('kode_transaksi', 'like', "%{$qTransaksi}%")
                  ->orWhere('jalur', 'like', "%{$qTransaksi}%")
                  ->orWhereHas('pelanggan', fn ($pq) => $pq->where('nama', 'like', "%{$qTransaksi}%"))
                  ->orWhereHas('kasir', fn ($kq) => $kq->where('nama', 'like', "%{$qTransaksi}%"));
            });
        }
        $transaksi = $transaksiQuery->orderByDesc('tanggal')->orderByDesc('id')->get();
        $totalPemasukan = (int) Transaksi::where('status', 'selesai')->sum('total_bayar');

        // Laporan Keuangan
        $laporanKeuangan = LaporanKeuangan::with('pembuat')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();
        $totalPengeluaran = (int) $laporanKeuangan->sum('pengeluaran');
        $labaBersihTotal = $totalPemasukan - $totalPengeluaran;

        // Akun Pegawai (Owner, Admin, Kasir)
        $pegawai = User::whereIn('role', ['owner', 'admin', 'kasir'])
            ->orderByRaw("CASE role WHEN 'owner' THEN 0 WHEN 'admin' THEN 1 ELSE 2 END")
            ->orderBy('kode_akun')
            ->get();
        $hasOwner = User::where('role', 'owner')->exists();

        return view('admin.index', compact(
            'activeTab',
            'barang',
            'qBarang',
            'nextKodeBarang',
            'pelanggan',
            'qPelanggan',
            'nextKodePelanggan',
            'transaksi',
            'qTransaksi',
            'totalPemasukan',
            'laporanKeuangan',
            'totalPengeluaran',
            'labaBersihTotal',
            'pegawai',
            'hasOwner'
        ));
    }

    // ================= BARANG CRUD =================
    public function storeBarang(Request $request)
    {
        $data = $request->validate([
            'nama_barang' => ['required', 'string', 'max:120'],
            'kategori' => ['required', Rule::in(['Bakso', 'Nugget', 'Dimsum', 'Sosis', 'Lainnya'])],
            'harga' => ['required', 'integer', 'min:100'],
            'stok' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:20'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:300'],
            'is_terlaris' => ['nullable', 'boolean'],
        ], [
            'gambar.max' => 'Ukuran gambar maksimal 300 KB.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
        ]);

        $path = null;
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('barang', 'public');
        }

        Barang::create([
            'kode_barang' => Barang::generateKodeBarang(),
            'nama_barang' => trim($data['nama_barang']),
            'kategori' => $data['kategori'],
            'harga' => (int) $data['harga'],
            'stok' => (int) $data['stok'],
            'satuan' => strtolower(trim($data['satuan'])),
            'gambar' => $path,
            'is_terlaris' => $request->boolean('is_terlaris'),
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'barang'])
            ->with('success', 'Produk frozen food berhasil ditambahkan.');
    }

    public function updateBarang(Request $request, Barang $barang)
    {
        $data = $request->validate([
            'nama_barang' => ['required', 'string', 'max:120'],
            'kategori' => ['required', Rule::in(['Bakso', 'Nugget', 'Dimsum', 'Sosis', 'Lainnya'])],
            'harga' => ['required', 'integer', 'min:100'],
            'stok' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:20'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:300'],
            'is_terlaris' => ['nullable', 'boolean'],
        ], [
            'gambar.max' => 'Ukuran gambar maksimal 300 KB.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
        ]);

        $path = $barang->gambar;
        if ($request->hasFile('gambar')) {
            if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
                Storage::disk('public')->delete($barang->gambar);
            }
            $path = $request->file('gambar')->store('barang', 'public');
        }

        $barang->update([
            'nama_barang' => trim($data['nama_barang']),
            'kategori' => $data['kategori'],
            'harga' => (int) $data['harga'],
            'stok' => (int) $data['stok'],
            'satuan' => strtolower(trim($data['satuan'])),
            'gambar' => $path,
            'is_terlaris' => $request->boolean('is_terlaris'),
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'barang'])
            ->with('success', "Produk {$barang->nama_barang} berhasil diperbarui.");
    }

    public function destroyBarang(Barang $barang)
    {
        if ($barang->detailTransaksi()->exists()) {
            return redirect()->route('admin.dashboard', ['tab' => 'barang'])
                ->with('error', "Produk {$barang->nama_barang} tidak dapat dihapus karena sudah tercatat dalam riwayat transaksi.");
        }

        if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
            Storage::disk('public')->delete($barang->gambar);
        }

        $nama = $barang->nama_barang;
        $barang->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'barang'])
            ->with('success', "Produk {$nama} berhasil dihapus.");
    }

    // ================= PELANGGAN CRUD =================
    public function storePelanggan(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'min:3', 'max:60', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'kode_akun' => User::generateKodeAkun('pelanggan'),
            'nama' => trim($data['nama']),
            'username' => strtolower(trim($data['username'])),
            'password' => $data['password'],
            'role' => 'pelanggan',
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'pelanggan'])
            ->with('success', 'Data pelanggan baru berhasil ditambahkan.');
    }

    public function updatePelanggan(Request $request, User $user)
    {
        abort_unless($user->role === 'pelanggan', 403);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'min:3', 'max:60', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $payload = [
            'nama' => trim($data['nama']),
            'username' => strtolower(trim($data['username'])),
        ];

        if (! empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $user->update($payload);

        return redirect()->route('admin.dashboard', ['tab' => 'pelanggan'])
            ->with('success', "Data pelanggan {$user->nama} berhasil diperbarui.");
    }

    public function destroyPelanggan(User $user)
    {
        abort_unless($user->role === 'pelanggan', 403);

        $nama = $user->nama;
        $user->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'pelanggan'])
            ->with('success', "Akun pelanggan {$nama} berhasil dihapus.");
    }

    // ================= LAPORAN KEUANGAN CRUD =================
    public function storeKeuangan(Request $request)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'pengeluaran' => ['required', 'integer', 'min:0'],
            'keterangan' => ['required', 'string', 'max:255'],
        ]);

        $pemasukan = (int) Transaksi::where('status', 'selesai')->sum('total_bayar');
        $pengeluaran = (int) $data['pengeluaran'];

        LaporanKeuangan::create([
            'tanggal' => $data['tanggal'],
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'keterangan' => trim($data['keterangan']),
            'laba_bersih' => $pemasukan - $pengeluaran,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'keuangan'])
            ->with('success', 'Laporan keuangan berhasil disimpan.');
    }

    public function updateKeuangan(Request $request, LaporanKeuangan $laporan)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'pengeluaran' => ['required', 'integer', 'min:0'],
            'keterangan' => ['required', 'string', 'max:255'],
        ]);

        $pemasukan = (int) Transaksi::where('status', 'selesai')->sum('total_bayar');
        $pengeluaran = (int) $data['pengeluaran'];

        $laporan->update([
            'tanggal' => $data['tanggal'],
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'keterangan' => trim($data['keterangan']),
            'laba_bersih' => $pemasukan - $pengeluaran,
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'keuangan'])
            ->with('success', 'Data laporan keuangan berhasil diperbarui.');
    }

    public function destroyKeuangan(LaporanKeuangan $laporan)
    {
        $laporan->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'keuangan'])
            ->with('success', 'Data laporan keuangan berhasil dihapus.');
    }

    public function cetakKeuangan()
    {
        $laporanKeuangan = LaporanKeuangan::with('pembuat')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();
        $totalPemasukan = (int) Transaksi::where('status', 'selesai')->sum('total_bayar');
        $totalPengeluaran = (int) $laporanKeuangan->sum('pengeluaran');
        $labaBersihTotal = $totalPemasukan - $totalPengeluaran;

        return view('print.keuangan', compact('laporanKeuangan', 'totalPemasukan', 'totalPengeluaran', 'labaBersihTotal'));
    }

    // ================= PEGAWAI CRUD (1 OWNER ONLY) =================
    public function storePegawai(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'min:3', 'max:60', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', Rule::in(['owner', 'admin', 'kasir'])],
        ]);

        if ($data['role'] === 'owner' && User::where('role', 'owner')->exists()) {
            return redirect()->route('admin.dashboard', ['tab' => 'pegawai'])
                ->with('error', 'Sistem hanya memperbolehkan 1 akun Owner.');
        }

        User::create([
            'kode_akun' => User::generateKodeAkun($data['role']),
            'nama' => trim($data['nama']),
            'username' => strtolower(trim($data['username'])),
            'password' => $data['password'],
            'role' => $data['role'],
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'pegawai'])
            ->with('success', 'Akun pegawai berhasil ditambahkan.');
    }

    public function updatePegawai(Request $request, User $user)
    {
        abort_unless(in_array($user->role, ['owner', 'admin', 'kasir'], true), 403);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'min:3', 'max:60', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', Rule::in(['owner', 'admin', 'kasir'])],
        ]);

        if ($data['role'] === 'owner' && $user->role !== 'owner' && User::where('role', 'owner')->exists()) {
            return redirect()->route('admin.dashboard', ['tab' => 'pegawai'])
                ->with('error', 'Sistem hanya memperbolehkan 1 akun Owner.');
        }

        if ($user->role === 'owner' && $data['role'] !== 'owner') {
            return redirect()->route('admin.dashboard', ['tab' => 'pegawai'])
                ->with('error', 'Peran akun Owner utama tidak dapat diubah.');
        }

        $payload = [
            'nama' => trim($data['nama']),
            'username' => strtolower(trim($data['username'])),
            'role' => $data['role'],
        ];

        if (! empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $user->update($payload);

        return redirect()->route('admin.dashboard', ['tab' => 'pegawai'])
            ->with('success', "Akun pegawai {$user->nama} berhasil diperbarui.");
    }

    public function destroyPegawai(User $user)
    {
        abort_unless(in_array($user->role, ['owner', 'admin', 'kasir'], true), 403);

        if ($user->role === 'owner') {
            return redirect()->route('admin.dashboard', ['tab' => 'pegawai'])
                ->with('error', 'Akun Owner utama tidak dapat dihapus.');
        }

        if ($user->id === Auth::id()) {
            return redirect()->route('admin.dashboard', ['tab' => 'pegawai'])
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.');
        }

        $nama = $user->nama;
        $user->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'pegawai'])
            ->with('success', "Akun pegawai {$nama} berhasil dihapus.");
    }
}
