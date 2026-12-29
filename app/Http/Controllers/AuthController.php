<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'role' => ['required', Rule::in(['pelanggan', 'kasir', 'admin', 'owner'])],
            'username' => ['required', 'string', 'max:60'],
            'password' => ['required', 'string'],
        ], [
            'role.required' => 'Pilih peran akun terlebih dahulu.',
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('username', trim($credentials['username']))->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('username', 'role'))
                ->withErrors(['username' => 'Username atau password tidak sesuai.']);
        }

        if ($user->role !== $credentials['role']) {
            return back()
                ->withInput($request->only('username', 'role'))
                ->withErrors(['role' => 'Peran yang dipilih tidak sesuai dengan akun tersebut.']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($user->dashboardRoute())
            ->with('success', 'Selamat datang kembali, ' . $user->nama . '!');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'min:3', 'max:60', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, strip, atau garis bawah.',
            'username.unique' => 'Username sudah digunakan, silakan pilih yang lain.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user = User::create([
            'kode_akun' => User::generateKodeAkun('pelanggan'),
            'nama' => trim($data['nama']),
            'username' => strtolower(trim($data['username'])),
            'password' => $data['password'], // di-hash otomatis lewat cast 'hashed'
            'role' => 'pelanggan',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('pelanggan.dashboard')
            ->with('success', 'Akun berhasil dibuat! Kode pelanggan Anda: ' . $user->kode_akun);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah keluar dari sistem.');
    }
}
