<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'kode_akun',
        'nama',
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function favorit()
    {
        return $this->hasMany(Favorit::class, 'user_id');
    }

    public function barangFavorit()
    {
        return $this->belongsToMany(Barang::class, 'favorit', 'user_id', 'barang_id')->withTimestamps();
    }

    public function transaksiPelanggan()
    {
        return $this->hasMany(Transaksi::class, 'user_id');
    }

    public function transaksiKasir()
    {
        return $this->hasMany(Transaksi::class, 'kasir_id');
    }

    public function laporanKeuangan()
    {
        return $this->hasMany(LaporanKeuangan::class, 'created_by');
    }

    public static function generateKodeAkun(string $role): string
    {
        $prefix = match ($role) {
            'owner' => 'OWN',
            'admin' => 'A',
            'kasir' => 'K',
            default => 'P',
        };

        $existing = static::where('role', $role)
            ->where('kode_akun', 'like', $prefix . '%')
            ->pluck('kode_akun');

        $max = 0;
        foreach ($existing as $kode) {
            $num = (int) substr($kode, strlen($prefix));
            if ($num > $max) {
                $max = $num;
            }
        }

        return $prefix . str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'owner' => route('owner.dashboard'),
            'admin' => route('admin.dashboard'),
            'kasir' => route('kasir.dashboard'),
            default => route('pelanggan.dashboard'),
        };
    }
}
