<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = [
            ['nama' => 'Ahmad Fauzi', 'kelas' => '10A', 'tanggal_lahir' => '2005-03-15'],
            ['nama' => 'Siti Nurhaliza', 'kelas' => '10B', 'tanggal_lahir' => '2005-07-22'],
            ['nama' => 'Budi Santoso', 'kelas' => '11A', 'tanggal_lahir' => '2004-01-10'],
            ['nama' => 'Rina Wijaya', 'kelas' => '11B', 'tanggal_lahir' => '2004-05-30'],
            ['nama' => 'Dewi Lestari', 'kelas' => '12A', 'tanggal_lahir' => '2003-09-12'],
        ];

        foreach ($siswa as $s) {
            Siswa::create($s);
        }
    }
}
