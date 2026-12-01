@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
    <div class="grid grid-2">
        <section class="card">
            <div class="card-head">
                <strong>Profil Siswa</strong>
                <a class="btn btn-secondary btn-small" href="{{ route('siswa.edit', $siswa) }}">Edit</a>
            </div>
            <div class="card-body">
                <dl class="detail-grid">
                    <dt>Nama</dt>
                    <dd>{{ $siswa->nama }}</dd>
                    <dt>Kelas</dt>
                    <dd>{{ $siswa->kelas }}</dd>
                    <dt>Jurusan</dt>
                    <dd>{{ $siswa->jurusan }}</dd>
                    <dt>Jenis Kelamin</dt>
                    <dd>{{ $siswa->jenis_kelamin }}</dd>
                    <dt>No. HP</dt>
                    <dd>{{ $siswa->no_hp ?: '-' }}</dd>
                </dl>
            </div>
        </section>

        <section class="card">
            <div class="card-head">
                <strong>Riwayat Kunjungan</strong>
            </div>
            @if($siswa->kunjungans->isEmpty())
                <div class="empty">Belum pernah berkunjung.</div>
            @else
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr><th>Tanggal</th><th>Keluhan</th><th>Obat</th></tr>
                        </thead>
                        <tbody>
                            @foreach($siswa->kunjungans as $kunjungan)
                                <tr>
                                    <td>{{ $kunjungan->tanggal_kunjungan->format('d/m/Y') }}</td>
                                    <td>{{ $kunjungan->keluhan }}</td>
                                    <td>{{ $kunjungan->obat->nama_obat }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection
