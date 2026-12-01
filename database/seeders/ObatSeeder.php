<?php

namespace Database\Seeders;

use App\Models\Obat;
use Illuminate\Database\Seeder;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        $obats = [
            ['nama_obat' => 'Paracetamol', 'dosis' => '500mg', 'stok' => 100],
            ['nama_obat' => 'Amoxicillin', 'dosis' => '250mg', 'stok' => 50],
            ['nama_obat' => 'Ibuprofen', 'dosis' => '200mg', 'stok' => 75],
            ['nama_obat' => 'Cetirizine', 'dosis' => '10mg', 'stok' => 30],
            ['nama_obat' => 'Metformin', 'dosis' => '500mg', 'stok' => 20],
        ];

        foreach ($obats as $obat) {
            Obat::create($obat);
        }
    }
}
