<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('siswas', 'siswa');
        Schema::rename('obats', 'obat');
        Schema::rename('kunjungans', 'kunjungan');

        Schema::table('siswa', function (Blueprint $table) {
            $table->dropUnique('siswas_nis_unique');
            $table->dropColumn(['nis', 'tanggal_lahir', 'alamat']);
            $table->string('jurusan', 100)->nullable()->after('kelas');
            $table->renameColumn('telepon', 'no_hp');
        });

        Schema::table('obat', function (Blueprint $table) {
            $table->renameColumn('nama', 'nama_obat');
            $table->renameColumn('stok', 'jumlah_stok');
            $table->date('tanggal_kadaluarsa')->nullable()->after('satuan');
        });

        Schema::table('kunjungan', function (Blueprint $table) {
            $table->dropColumn('tindakan');
        });
    }

    public function down(): void
    {
        Schema::table('kunjungan', function (Blueprint $table) {
            $table->text('tindakan')->nullable();
        });

        Schema::table('obat', function (Blueprint $table) {
            $table->dropColumn('tanggal_kadaluarsa');
            $table->renameColumn('nama_obat', 'nama');
            $table->renameColumn('jumlah_stok', 'stok');
        });

        Schema::table('siswa', function (Blueprint $table) {
            $table->string('nis', 20)->nullable()->unique();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();
            $table->dropColumn('jurusan');
            $table->renameColumn('no_hp', 'telepon');
        });

        Schema::rename('kunjungan', 'kunjungans');
        Schema::rename('obat', 'obats');
        Schema::rename('siswa', 'siswas');
    }
};
