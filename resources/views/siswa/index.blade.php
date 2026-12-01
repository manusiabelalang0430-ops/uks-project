@extends('layouts.app')
@section('title','Data Siswa')
@section('content')
<div class="card">
    <div class="toolbar">
        <form class="search" method="GET"><input name="search" value="{{ request('search') }}" placeholder="Cari nama, kelas, atau jurusan"><button class="btn btn-secondary">Cari</button></form>
        <div class="actions"><a class="btn btn-secondary" href="{{ route('export.pdf', 'siswa') }}">Export PDF</a><a class="btn btn-secondary" href="{{ route('export.excel', 'siswa') }}">Export Excel</a><a class="btn btn-primary" href="{{ route('siswa.create') }}">+ Tambah Siswa</a></div>
    </div>
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Jenis Kelamin</th>
                    <th>No. HP</th>
                    <th>Kunjungan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siswas as $siswa)
                    <tr>
                        <td><strong>{{ $siswa->nama }}</strong></td>
                        <td>{{ $siswa->kelas }}</td>
                        <td>{{ $siswa->jurusan }}</td>
                        <td>{{ $siswa->jenis_kelamin }}</td>
                        <td>{{ $siswa->no_hp ?: '-' }}</td>
                        <td><span class="badge">{{ $siswa->kunjungans_count }}</span></td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-secondary btn-small" href="{{ route('siswa.show', $siswa) }}">Detail</a>
                                <a class="btn btn-secondary btn-small" href="{{ route('siswa.edit', $siswa) }}">Edit</a>
                                <form method="POST" action="{{ route('siswa.destroy', $siswa) }}" onsubmit="return confirm('Hapus data siswa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-small">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">Belum ada data siswa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $siswas->links() }}</div>
</div>
@endsection
