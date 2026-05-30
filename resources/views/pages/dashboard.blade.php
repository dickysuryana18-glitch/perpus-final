@extends('layouts.main')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="stats-grid">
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
        <div class="stat-icon" style="background: #e74c3c;">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $bukuTerlambat }}</h3>
            <p>Buku Terlambat</p>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-clock"></i> Transaksi Terbaru</h3>
        </div>
        <div class="card-body">
            <div class="recent-transactions">
                @forelse($recentTransactions as $transaksi)
                <div class="transaction-item">
                    <div class="transaction-info">
                        <h4>{{ $transaksi->buku->judul }}</h4>
                        <p>{{ $transaksi->anggota->nama }}</p>
                    </div>
                    <div class="transaction-status">
                        <span class="badge badge-{{ $transaksi->status == 'Dipinjam' ? 'warning' : ($transaksi->status == 'Dikembalikan' ? 'success' : 'danger') }}">
                            {{ $transaksi->status }}
                        </span>
                    </div>
                </div>
                @empty
                <p class="text-center">Belum ada transaksi</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-bolt"></i> Aksi Cepat</h3>
        </div>
        <div class="card-body">
            <div class="quick-actions">
                <a href="{{ route('peminjaman.index') }}" class="quick-action-btn">
                    <i class="fas fa-plus"></i>
                    <span>Peminjaman Baru</span>
                </a>
                <a href="{{ route('buku.index') }}" class="quick-action-btn">
                    <i class="fas fa-book"></i>
                    <span>Tambah Buku</span>
                </a>
                <a href="{{ route('anggota.index') }}" class="quick-action-btn">
                    <i class="fas fa-user-plus"></i>
                    <span>Tambah Anggota</span>
                </a>
                <a href="{{ route('laporan.index') }}" class="quick-action-btn">
                    <i class="fas fa-file-alt"></i>
                    <span>Lihat Laporan</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection