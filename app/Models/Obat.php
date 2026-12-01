<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;

    protected $table = 'obat';

    protected $fillable = [
        'nama_obat', 'kategori', 'jumlah_stok', 'satuan',
        'tanggal_kadaluarsa', 'keterangan', 'gambar',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kadaluarsa' => 'date',
        ];
    }

    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class);
    }
}
