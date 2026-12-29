<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'harga',
        'stok',
        'satuan',
        'gambar',
        'is_terlaris',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'stok' => 'integer',
            'is_terlaris' => 'boolean',
        ];
    }

    public function favorit()
    {
        return $this->hasMany(Favorit::class, 'barang_id');
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'barang_id');
    }

    public function getGambarUrlAttribute(): ?string
    {
        if ($this->gambar && Storage::disk('public')->exists($this->gambar)) {
            return asset('storage/' . $this->gambar);
        }

        return null;
    }

    public function getIsKritisAttribute(): bool
    {
        return $this->stok <= 10;
    }

    public static function generateKodeBarang(): string
    {
        $existing = static::where('kode_barang', 'like', 'B%')->pluck('kode_barang');
        $max = 0;

        foreach ($existing as $kode) {
            $num = (int) substr($kode, 1);
            if ($num > $max) {
                $max = $num;
            }
        }

        return 'B' . str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }
}
