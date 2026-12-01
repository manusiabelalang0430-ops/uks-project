<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssessmentSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visit_links_the_student_and_medicine_and_updates_stock(): void
    {
        $name = 'Siswa Uji '.uniqid();

        $this->post(route('siswa.store'), [
            'nama' => $name,
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Perempuan',
            'no_hp' => '08123456789',
        ])->assertRedirect(route('siswa.index'));

        $siswa = Siswa::where('nama', $name)->firstOrFail();
        $obat = Obat::create([
            'nama_obat' => 'Obat Uji '.uniqid(),
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 10,
            'satuan' => 'tablet',
        ]);

        $this->post(route('kunjungan.store'), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'keluhan' => 'Demam',
            'tanggal_kunjungan' => '2026-12-01 09:00:00',
            'jumlah_obat' => 2,
        ])->assertRedirect(route('kunjungan.index'));

        $kunjungan = Kunjungan::where('siswa_id', $siswa->id)->firstOrFail();

        $this->assertSame($siswa->id, $kunjungan->siswa->id);
        $this->assertSame($obat->id, $kunjungan->obat->id);
        $this->assertSame(8, (int) $obat->fresh()->jumlah_stok);
    }

    public function test_database_seeder_populates_all_uks_tables_without_duplicates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $ahmad = Siswa::where('nama', 'Ahmad Fauzi')->where('kelas', '10A')->firstOrFail();
        $paracetamol = Obat::where('nama_obat', 'Paracetamol')->firstOrFail();
        $kunjungan = Kunjungan::where('siswa_id', $ahmad->id)
            ->where('obat_id', $paracetamol->id)
            ->where('keluhan', 'Demam')
            ->with(['siswa', 'obat'])
            ->firstOrFail();

        $this->assertSame(1, Siswa::where('nama', 'Ahmad Fauzi')->where('kelas', '10A')->count());
        $this->assertSame(1, Obat::where('nama_obat', 'Paracetamol')->count());
        $this->assertSame(1, Kunjungan::where('siswa_id', $ahmad->id)->where('obat_id', $paracetamol->id)->where('keluhan', 'Demam')->count());
        $this->assertSame(5, Kunjungan::count());
        $this->assertSame($ahmad->id, $kunjungan->siswa->id);
        $this->assertSame($paracetamol->id, $kunjungan->obat->id);
    }
}
