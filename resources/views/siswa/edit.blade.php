@extends('layouts.app')

@section('title', 'Edit Siswa')

@section('content')
    <div class="card">
        <div class="card-head">
            <strong>Edit Data Siswa</strong>
            <a class="btn btn-secondary btn-small" href="{{ route('siswa.index') }}">Kembali</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('siswa.update', $siswa) }}">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap <span class="required">*</span></label>
                        <input id="nama" name="nama" value="{{ old('nama', $siswa->nama) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="kelas">Kelas <span class="required">*</span></label>
                        <input id="kelas" name="kelas" value="{{ old('kelas', $siswa->kelas) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="jurusan">Jurusan <span class="required">*</span></label>
                        <input id="jurusan" name="jurusan" value="{{ old('jurusan', $siswa->jurusan) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin <span class="required">*</span></label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="Laki-laki" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'Laki-laki')>Laki-laki</option>
                            <option value="Perempuan" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'Perempuan')>Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="no_hp">No. HP Siswa / Orang Tua</label>
                        <input id="no_hp" name="no_hp" value="{{ old('no_hp', $siswa->no_hp) }}" maxlength="20">
                    </div>
                </div>
                <div class="form-actions">
                    <button class="btn btn-primary">Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>
@endsection
