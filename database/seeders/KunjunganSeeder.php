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
        $kunjungans = [
            ['nama_siswa' => 'Ahmad Fauzi', 'nama_obat' => 'Paracetamol', 'keluhan' => 'Demam'],
            ['nama_siswa' => 'Siti Nurhaliza', 'nama_obat' => 'Cetirizine', 'keluhan' => 'Alergi'],
            ['nama_siswa' => 'Budi Santoso', 'nama_obat' => 'Ibuprofen', 'keluhan' => 'Nyeri ringan'],
            ['nama_siswa' => 'Rina Wijaya', 'nama_obat' => 'Amoxicillin', 'keluhan' => 'Pemeriksaan kesehatan'],
            ['nama_siswa' => 'Dewi Lestari', 'nama_obat' => 'Metformin', 'keluhan' => 'Pemeriksaan kesehatan'],
        ];

        foreach ($kunjungans as $data) {
            $siswa = Siswa::where('nama', $data['nama_siswa'])->firstOrFail();
            $obat = Obat::where('nama_obat', $data['nama_obat'])->firstOrFail();

            Kunjungan::firstOrCreate(
                [
                    'siswa_id' => $siswa->id,
                    'obat_id' => $obat->id,
                    'keluhan' => $data['keluhan'],
                ],
                ['tanggal_kunjungan' => now(), 'jumlah_obat' => 1],
            );
        }
    }
}
