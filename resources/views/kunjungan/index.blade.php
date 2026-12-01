@extends('layouts.app')

@section('title', 'Data Kunjungan')

@section('content')
    <div class="card">
        <div class="toolbar">
            <form class="search" method="GET">
                <input name="search" value="{{ request('search') }}" placeholder="Cari siswa, obat, atau keluhan">
                <input type="date" name="tanggal" value="{{ request('tanggal') }}" aria-label="Filter tanggal">
                <button class="btn btn-secondary">Filter</button>
            </form>

            <div class="actions">
                <a class="btn btn-secondary" href="{{ route('export.pdf', 'kunjungan') }}">Export PDF</a>
                <a class="btn btn-secondary" href="{{ route('export.excel', 'kunjungan') }}">Export Excel</a>
                <a class="btn btn-primary" href="{{ route('kunjungan.create') }}">Catat Kunjungan</a>
            </div>
        </div>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Keluhan</th>
                        <th>Obat</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kunjungans as $kunjungan)
                        <tr>
                            <td>{{ $kunjungan->tanggal_kunjungan->format('d/m/Y H:i') }}</td>
                            <td>
                                <strong>{{ $kunjungan->siswa->nama }}</strong><br>
                                <small>{{ $kunjungan->siswa->kelas }}</small>
                            </td>
                            <td>{{ Str::limit($kunjungan->keluhan, 40) }}</td>
                            <td>{{ $kunjungan->obat->nama_obat }}</td>
                            <td>{{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat->satuan }}</td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-secondary btn-small" href="{{ route('kunjungan.show', $kunjungan) }}">Detail</a>
                                    <a class="btn btn-secondary btn-small" href="{{ route('kunjungan.edit', $kunjungan) }}">Edit</a>
                                    <form
                                        method="POST"
                                        action="{{ route('kunjungan.destroy', $kunjungan) }}"
                                        onsubmit="return confirm('Hapus kunjungan ini dan kembalikan stok?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-small">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">Belum ada data kunjungan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">{{ $kunjungans->links() }}</div>
    </div>
@endsection
