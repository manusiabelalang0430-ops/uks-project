<?php

namespace App\Http\Controllers;

use App\Exports\UksTableExport;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    public function excel(string $type): BinaryFileResponse
    {
        $data = $this->dataset($type);

        return Excel::download(
            new UksTableExport($data['headings'], $data['rows']),
            $data['filename'].'.xlsx',
        );
    }

    public function pdf(string $type): Response
    {
        $data = $this->dataset($type);

        return Pdf::loadView('exports.table', $data)
            ->setPaper('a4', 'landscape')
            ->download($data['filename'].'.pdf');
    }

    private function dataset(string $type): array
    {
        return match ($type) {
            'siswa' => [
                'title' => 'Data Siswa',
                'filename' => 'data-siswa',
                'headings' => ['Nama', 'Kelas', 'Jurusan', 'Jenis Kelamin', 'No. HP'],
                'rows' => Siswa::query()->orderBy('nama')->get()
                    ->map(fn (Siswa $siswa) => [
                        $siswa->nama,
                        $siswa->kelas,
                        $siswa->jurusan,
                        $siswa->jenis_kelamin,
                        $siswa->no_hp,
                    ])->all(),
            ],
            'obat' => [
                'title' => 'Data Obat',
                'filename' => 'data-obat',
                'headings' => ['Nama Obat', 'Kategori', 'Jumlah Stok', 'Satuan', 'Tanggal Kadaluarsa'],
                'rows' => Obat::query()->orderBy('nama_obat')->get()
                    ->map(fn (Obat $obat) => [
                        $obat->nama_obat,
                        $obat->kategori,
                        $obat->jumlah_stok,
                        $obat->satuan,
                        $obat->tanggal_kadaluarsa?->format('d/m/Y'),
                    ])->all(),
            ],
            'kunjungan' => [
                'title' => 'Data Kunjungan UKS',
                'filename' => 'data-kunjungan',
                'headings' => ['Tanggal Kunjungan', 'Nama Siswa', 'Keluhan', 'Nama Obat', 'Jumlah Obat'],
                'rows' => Kunjungan::query()->with(['siswa', 'obat'])
                    ->orderByDesc('tanggal_kunjungan')->get()
                    ->map(fn (Kunjungan $kunjungan) => [
                        $kunjungan->tanggal_kunjungan->format('d/m/Y H:i'),
                        $kunjungan->siswa->nama,
                        $kunjungan->keluhan,
                        $kunjungan->obat->nama_obat,
                        $kunjungan->jumlah_obat,
                    ])->all(),
            ],
            default => abort(404),
        };
    }
}
