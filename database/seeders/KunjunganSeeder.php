<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class KunjunganSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = Siswa::all();
        $obat = Obat::all();

        foreach ($siswa as $s) {
            Kunjungan::create([
                'siswa_id' => $s->id,
                'obat_id' => $obat->random()->id,
                'tanggal_kunjungan' => now(),
                'keterangan' => 'Kunjungan untuk pemeriksaan kesehatan.',
            ]);
        }
    }
}
