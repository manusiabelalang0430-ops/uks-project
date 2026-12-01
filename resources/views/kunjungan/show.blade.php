@extends('layouts.app')

@section('title', 'Detail Kunjungan')

@section('content')
    <section class="card">
        <div class="card-head">
            <strong>Informasi Kunjungan</strong>
            <div class="actions">
                <a class="btn btn-secondary btn-small" href="{{ route('kunjungan.edit', $kunjungan) }}">Edit</a>
                <a class="btn btn-secondary btn-small" href="{{ route('kunjungan.index') }}">Kembali</a>
            </div>
        </div>
        <div class="card-body">
            <dl class="detail-grid">
                <dt>Tanggal</dt>
                <dd>{{ $kunjungan->tanggal_kunjungan->format('d/m/Y H:i') }}</dd>
                <dt>Nama Siswa</dt>
                <dd>{{ $kunjungan->siswa->nama }}</dd>
                <dt>Kelas / Jurusan</dt>
                <dd>{{ $kunjungan->siswa->kelas }} / {{ $kunjungan->siswa->jurusan }}</dd>
                <dt>Keluhan</dt>
                <dd>{{ $kunjungan->keluhan }}</dd>
                <dt>Obat</dt>
                <dd>{{ $kunjungan->obat->nama_obat }}</dd>
                <dt>Jumlah Obat</dt>
                <dd>{{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat->satuan }}</dd>
            </dl>
        </div>
    </section>
@endsection
