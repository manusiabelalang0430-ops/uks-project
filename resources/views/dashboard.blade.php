@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <section class="dashboard-intro">
        <div>
            <p class="eyebrow">Ringkasan UKS</p>
            <h2>Selamat datang di UKS</h2>
            <p>Kelola kunjungan siswa dan persediaan obat dari satu tempat.</p>
        </div>
        <div class="intro-mark" aria-hidden="true">UKS</div>
    </section>

    <section class="grid grid-4" aria-label="Statistik UKS">
        <article class="card stat">
            <div>
                <div class="stat-value">{{ $totalSiswa }}</div>
                <div class="stat-label">Total Siswa</div>
            </div>
            <span class="stat-icon" aria-hidden="true">S</span>
        </article>
        <article class="card stat">
            <div>
                <div class="stat-value">{{ $totalObat }}</div>
                <div class="stat-label">Jenis Obat</div>
            </div>
            <span class="stat-icon" aria-hidden="true">O</span>
        </article>
        <article class="card stat">
            <div>
                <div class="stat-value">{{ $totalKunjungan }}</div>
                <div class="stat-label">Total Kunjungan</div>
            </div>
            <span class="stat-icon" aria-hidden="true">K</span>
        </article>
        <article class="card stat">
            <div>
                <div class="stat-value">{{ $kunjunganHariIni }}</div>
                <div class="stat-label">Kunjungan Hari Ini</div>
            </div>
            <span class="stat-icon" aria-hidden="true">H</span>
        </article>
    </section>

    <section class="grid grid-2 dashboard-panels">
        <div class="card">
            <div class="card-head">
                <div>
                    <strong>Kunjungan Terbaru</strong>
                    <p>Catatan kunjungan siswa yang terakhir masuk.</p>
                </div>
                <a class="btn btn-secondary btn-small" href="{{ route('kunjungan.index') }}">Lihat Semua</a>
            </div>

            @if($kunjunganTerbaru->isEmpty())
                <div class="empty">Belum ada kunjungan yang dicatat.</div>
            @else
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>Keluhan</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kunjunganTerbaru as $kunjungan)
                                <tr>
                                    <td>
                                        <strong>{{ $kunjungan->siswa->nama }}</strong><br>
                                        <small>{{ $kunjungan->siswa->kelas }}</small>
                                    </td>
                                    <td>{{ Str::limit($kunjungan->keluhan, 35) }}</td>
                                    <td>{{ $kunjungan->tanggal_kunjungan->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card">
            <div class="card-head">
                <div>
                    <strong>Stok Obat Menipis</strong>
                    <p>Obat dengan stok sepuluh atau kurang.</p>
                </div>
                <a class="btn btn-secondary btn-small" href="{{ route('obat.index') }}">Kelola Obat</a>
            </div>

            @if($obatStokTipis->isEmpty())
                <div class="empty">Tidak ada obat dengan stok menipis.</div>
            @else
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Obat</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($obatStokTipis as $obat)
                                <tr>
                                    <td><strong>{{ $obat->nama_obat }}</strong></td>
                                    <td>{{ $obat->kategori }}</td>
                                    <td>
                                        <span class="badge badge-warning">
                                            {{ $obat->jumlah_stok }} {{ $obat->satuan }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
@endsection
