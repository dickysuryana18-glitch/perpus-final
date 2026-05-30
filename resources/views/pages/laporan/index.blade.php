@extends('layouts.main')

@section('title', 'Laporan')
@section('page-title', 'Laporan')

@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-chart-bar"></i> Laporan Perpustakaan</h3>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('laporan.index') }}" class="table-filters">
            <input type="date" name="tanggal_awal" class="form-control" value="{{ $tanggalAwal }}">
            <input type="date" name="tanggal_akhir" class="form-control" value="{{ $tanggalAkhir }}">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Tampilkan</button>
        </form>

        <div class="stats-grid" style="margin-top: 20px;">
            <div class="stat-card">
                <div class="stat-icon" style="background: #3498db;">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalBuku }}</h3>
                    <p>Total Buku</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #27ae60;">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalAnggota }}</h3>
                    <p>Total Anggota</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #f39c12;">
                    <i class="fas fa-hand-holding"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $bukuDipinjam }}</h3>
                    <p>Buku Dipinjam</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #9b59b6;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $bukuDikembalikan }}</h3>
                    <p>Buku Dikembalikan</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #e74c3c;">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $bukuTerlambat }}</h3>
                    <p>Buku Terlambat</p>
                </div>
            </div>
        </div>

        <div class="dashboard-grid" style="margin-top: 20px;">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-star"></i> Buku Populer</h3>
                </div>
                <div class="card-body">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Buku</th>
                                <th>Total Dipinjam</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bukuPopuler as $item)
                            <tr>
                                <td>{{ $item->buku->judul }}</td>
                                <td>{{ $item->total }}x</td>
                            </tr>
                            @empty
                            <tr><td colspan="2">Belum ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-trophy"></i> Anggota Aktif</h3>
                </div>
                <div class="card-body">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Anggota</th>
                                <th>Total Peminjaman</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($anggotaAktif as $item)
                            <tr>
                                <td>{{ $item->anggota->nama }}</td>
                                <td>{{ $item->total }}x</td>
                            </tr>
                            @empty
                            <tr><td colspan="2">Belum ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection