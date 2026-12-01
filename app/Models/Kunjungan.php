<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    use HasFactory;

    protected $table = 'kunjungan';

    protected $fillable = [
        'siswa_id', 'obat_id', 'keluhan', 'tanggal_kunjungan',
        'jumlah_obat',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'datetime',
        ];
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }
}
