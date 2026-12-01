@extends('layouts.app')

@section('title', 'Edit Obat')

@section('content')
    <div class="card">
        <div class="card-head">
            <strong>Edit Data Obat</strong>
            <a class="btn btn-secondary btn-small" href="{{ route('obat.index') }}">Kembali</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('obat.update', $obat) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nama_obat">Nama Obat <span class="required">*</span></label>
                        <input id="nama_obat" name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="kategori">Kategori <span class="required">*</span></label>
                        <input id="kategori" name="kategori" value="{{ old('kategori', $obat->kategori) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="jumlah_stok">Jumlah Stok <span class="required">*</span></label>
                        <input id="jumlah_stok" type="number" min="0" name="jumlah_stok" value="{{ old('jumlah_stok', $obat->jumlah_stok) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="satuan">Satuan <span class="required">*</span></label>
                        <input id="satuan" name="satuan" value="{{ old('satuan', $obat->satuan) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="tanggal_kadaluarsa">Tanggal Kadaluarsa</label>
                        <input id="tanggal_kadaluarsa" type="date" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa', $obat->tanggal_kadaluarsa?->format('Y-m-d')) }}">
                    </div>
                    <div class="form-group form-full">
                        <label for="keterangan">Keterangan</label>
                        <textarea id="keterangan" name="keterangan">{{ old('keterangan', $obat->keterangan) }}</textarea>
                    </div>
                    <div class="form-group form-full">
                        <label for="gambar">Ganti Gambar</label>
                        <input id="gambar" type="file" name="gambar" accept="image/png,image/jpeg,image/webp">
                    </div>
                </div>
                <div class="form-actions">
                    <button class="btn btn-primary">Perbarui Obat</button>
                </div>
            </form>
        </div>
    </div>
@endsection
