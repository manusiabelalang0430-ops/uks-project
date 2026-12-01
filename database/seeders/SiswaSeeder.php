<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = [
            ['nama' => 'Ahmad Fauzi', 'kelas' => '10A', 'jenis_kelamin' => 'Laki-laki'],
            ['nama' => 'Siti Nurhaliza', 'kelas' => '10B', 'jenis_kelamin' => 'Perempuan'],
            ['nama' => 'Budi Santoso', 'kelas' => '11A', 'jenis_kelamin' => 'Laki-laki'],
            ['nama' => 'Rina Wijaya', 'kelas' => '11B', 'jenis_kelamin' => 'Perempuan'],
            ['nama' => 'Dewi Lestari', 'kelas' => '12A', 'jenis_kelamin' => 'Perempuan'],
        ];

        foreach ($siswa as $s) {
            Siswa::updateOrCreate(
                ['nama' => ['nama'], 'kelas' => ['kelas']],
                [
                    'jurusan' => null,
                    'jenis_kelamin' => ['jenis_kelamin'],
                    'no_hp' => null,
                ],
            );
        }
    }
}
