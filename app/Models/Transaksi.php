<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'kode_transaksi',
        'user_id',
        'kasir_id',
        'tanggal',
        'jalur',
        'total_bayar',
        'uang_tunai',
        'kembalian',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'total_bayar' => 'integer',
            'uang_tunai' => 'integer',
            'kembalian' => 'integer',
        ];
    }

    public function pelanggan()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    public function detail()
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
    }

    public static function generateKodeTransaksi(string $jalur): string
    {
        if ($jalur === 'aplikasi') {
            do {
                $kode = 'APP-' . random_int(100000, 999999);
            } while (static::where('kode_transaksi', $kode)->exists());

            return $kode;
        }

        $datePart = Carbon::today()->format('Ymd');
        $prefix = "TRX-{$datePart}-";

        $last = static::where('kode_transaksi', 'like', $prefix . '%')
            ->orderByDesc('kode_transaksi')
            ->value('kode_transaksi');

        $seq = $last ? ((int) substr($last, -3)) + 1 : 1;

        return $prefix . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }
}
