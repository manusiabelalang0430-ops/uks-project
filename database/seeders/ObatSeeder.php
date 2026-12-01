<?php

namespace Database\Seeders;

use App\Models\Obat;
use Illuminate\Database\Seeder;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        $obats = [
            ['nama_obat' => 'Paracetamol', 'kategori' => 'Obat Demam', 'jumlah_stok' => 100, 'satuan' => 'tablet', 'keterangan' => 'Dosis contoh: 500mg'],
            ['nama_obat' => 'Amoxicillin', 'kategori' => 'Antibiotik', 'jumlah_stok' => 50, 'satuan' => 'kapsul', 'keterangan' => 'Dosis contoh: 250mg'],
            ['nama_obat' => 'Ibuprofen', 'kategori' => 'Obat Nyeri', 'jumlah_stok' => 75, 'satuan' => 'tablet', 'keterangan' => 'Dosis contoh: 200mg'],
            ['nama_obat' => 'Cetirizine', 'kategori' => 'Obat Alergi', 'jumlah_stok' => 30, 'satuan' => 'tablet', 'keterangan' => 'Dosis contoh: 10mg'],
            ['nama_obat' => 'Metformin', 'kategori' => 'Obat Diabetes', 'jumlah_stok' => 20, 'satuan' => 'tablet', 'keterangan' => 'Dosis contoh: 500mg'],
        ];

        foreach ($obats as $obat) {
            Obat::updateOrCreate(
                ['nama_obat' => $obat['nama_obat']],
                [
                    'kategori' => $obat['kategori'],
                    'jumlah_stok' => $obat['jumlah_stok'],
                    'satuan' => $obat['satuan'],
                    'tanggal_kadaluarsa' => null,
                    'keterangan' => $obat['keterangan'],
                ],
            );
        }
    }
}
