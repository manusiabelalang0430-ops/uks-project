@extends('layouts.app')

@section('title', 'Data Obat')

@section('content')
    <div class="card">
        <div class="toolbar">
            <form class="search" method="GET">
                <input name="search" value="{{ request('search') }}" placeholder="Cari nama atau kategori">
                <button class="btn btn-secondary">Cari</button>
            </form>

            <div class="actions">
                <a class="btn btn-secondary" href="{{ route('export.pdf', 'obat') }}">Export PDF</a>
                <a class="btn btn-secondary" href="{{ route('export.excel', 'obat') }}">Export Excel</a>
                <a class="btn btn-primary" href="{{ route('obat.create') }}">Tambah Obat</a>
            </div>
        </div>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Kadaluarsa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($obats as $obat)
                        <tr>
                            <td><strong>{{ $obat->nama_obat }}</strong></td>
                            <td>{{ $obat->kategori }}</td>
                            <td>
                                <span class="badge {{ $obat->jumlah_stok <= 10 ? 'badge-danger' : '' }}">
                                    {{ $obat->jumlah_stok }}
                                </span>
                            </td>
                            <td>{{ $obat->satuan }}</td>
                            <td>{{ $obat->tanggal_kadaluarsa?->format('d/m/Y') ?? '-' }}</td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-secondary btn-small" href="{{ route('obat.show', $obat) }}">Detail</a>
                                    <a class="btn btn-secondary btn-small" href="{{ route('obat.edit', $obat) }}">Edit</a>
                                    <form method="POST" action="{{ route('obat.destroy', $obat) }}" onsubmit="return confirm('Hapus data obat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-small">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">Belum ada data obat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">{{ $obats->links() }}</div>
    </div>
@endsection
