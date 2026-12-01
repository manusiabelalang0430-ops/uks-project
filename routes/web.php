<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ExportController;
use App\Models\Kunjungan;
use App\Models\Siswa;
use App\Models\Obat;

Route::get('/', function () {
    $totalSiswa = Siswa::count();
    $totalObat = Obat::count();
    $totalKunjungan = Kunjungan::count();
    $kunjunganHariIni = Kunjungan::whereDate('tanggal_kunjungan', today())->count();
    $kunjunganTerbaru = Kunjungan::with(['siswa', 'obat'])->latest('tanggal_kunjungan')->take(5)->get();
    $obatStokTipis = Obat::where('jumlah_stok', '<=', 10)->orderBy('jumlah_stok')->take(5)->get();

    return view('dashboard', compact(
        'totalSiswa', 'totalObat', 'totalKunjungan',
        'kunjunganHariIni', 'kunjunganTerbaru', 'obatStokTipis'
    ));
});

Route::get('/export/{type}/pdf', [ExportController::class, 'pdf'])
    ->whereIn('type', ['siswa', 'obat', 'kunjungan'])
    ->name('export.pdf');
Route::get('/export/{type}/excel', [ExportController::class, 'excel'])
    ->whereIn('type', ['siswa', 'obat', 'kunjungan'])
    ->name('export.excel');

Route::resource('siswa', SiswaController::class)->parameters(['siswa' => 'siswa']);
Route::resource('obat', ObatController::class)->parameters(['obat' => 'obat']);
Route::resource('kunjungan', KunjunganController::class)->parameters(['kunjungan' => 'kunjungan']);
