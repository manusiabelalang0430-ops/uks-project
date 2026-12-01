@extends('layouts.app')

@section('title', 'Edit Kunjungan')

@section('content')
    <div class="card">
        <div class="card-head">
            <strong>Edit Data Kunjungan</strong>
            <a class="btn btn-secondary btn-small" href="{{ route('kunjungan.index') }}">Kembali</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('kunjungan.update', $kunjungan) }}">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="form-group">
                        <label for="siswa_id">Siswa <span class="required">*</span></label>
                        <select id="siswa_id" name="siswa_id" required>
                            @foreach($siswas as $siswa)
                                <option value="{{ $siswa->id }}" @selected(old('siswa_id', $kunjungan->siswa_id) == $siswa->id)>
                                    {{ $siswa->nama }} - {{ $siswa->kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="obat_id">Obat <span class="required">*</span></label>
                        <select id="obat_id" name="obat_id" required>
                            @foreach($obats as $obat)
                                <option value="{{ $obat->id }}" @selected(old('obat_id', $kunjungan->obat_id) == $obat->id)>
                                    {{ $obat->nama_obat }} (stok {{ $obat->jumlah_stok }} {{ $obat->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tanggal_kunjungan">Tanggal Kunjungan <span class="required">*</span></label>
                        <input
                            id="tanggal_kunjungan"
                            type="datetime-local"
                            name="tanggal_kunjungan"
                            value="{{ old('tanggal_kunjungan', $kunjungan->tanggal_kunjungan->format('Y-m-d\TH:i')) }}"
                            required
                        >
                    </div>
                    <div class="form-group">
                        <label for="jumlah_obat">Jumlah Obat <span class="required">*</span></label>
                        <input id="jumlah_obat" type="number" min="1" name="jumlah_obat" value="{{ old('jumlah_obat', $kunjungan->jumlah_obat) }}" required>
                    </div>
                    <div class="form-group form-full">
                        <label for="keluhan">Keluhan <span class="required">*</span></label>
                        <textarea id="keluhan" name="keluhan" required>{{ old('keluhan', $kunjungan->keluhan) }}</textarea>
                    </div>
                </div>
                <div class="form-actions">
                    <button class="btn btn-primary">Perbarui Kunjungan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
