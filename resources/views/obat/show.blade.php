@extends('layouts.app')

@section('title', 'Detail Obat')

@section('content')
    <div class="grid grid-2">
        <section class="card">
            <div class="card-head">
                <strong>Informasi Obat</strong>
                <a class="btn btn-secondary btn-small" href="{{ route('obat.edit', $obat) }}">Edit</a>
            </div>
            <div class="card-body">
                @if($obat->gambar)
                    <img
                        class="medicine-photo"
                        src="{{ asset('storage/'.$obat->gambar) }}"
                        alt="Gambar {{ $obat->nama_obat }}"
                    >
                @endif
                <dl class="detail-grid">
                    <dt>Nama</dt>
                    <dd>{{ $obat->nama_obat }}</dd>
                    <dt>Kategori</dt>
                    <dd>{{ $obat->kategori }}</dd>
                    <dt>Stok</dt>
                    <dd>{{ $obat->jumlah_stok }} {{ $obat->satuan }}</dd>
                    <dt>Kadaluarsa</dt>
                    <dd>{{ $obat->tanggal_kadaluarsa?->format('d/m/Y') ?? '-' }}</dd>
                    <dt>Keterangan</dt>
                    <dd>{{ $obat->keterangan ?? '-' }}</dd>
                </dl>
            </div>
        </section>

        <section class="card">
            <div class="card-head">
                <strong>Riwayat Pemberian</strong>
            </div>
            @if($obat->kunjungans->isEmpty())
                <div class="empty">Obat ini belum pernah diberikan.</div>
            @else
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr><th>Tanggal</th><th>Siswa</th><th>Jumlah</th></tr>
                        </thead>
                        <tbody>
                            @foreach($obat->kunjungans as $kunjungan)
                                <tr>
                                    <td>{{ $kunjungan->tanggal_kunjungan->format('d/m/Y') }}</td>
                                    <td>{{ $kunjungan->siswa->nama }}</td>
                                    <td>{{ $kunjungan->jumlah_obat }} {{ $obat->satuan }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection
