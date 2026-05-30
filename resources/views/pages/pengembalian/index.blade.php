@extends('layouts.main')

@section('title', 'Pengembalian Buku')
@section('page-title', 'Pengembalian Buku')

@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-undo"></i> Pengembalian Buku</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="data-table" id="table-pengembalian">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjaman as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->kode_peminjaman }}</td>
                        <td>{{ $item->anggota->nama }}</td>
                        <td>{{ $item->buku->judul }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge badge-{{ $item->status == 'Dipinjam' ? 'warning' : ($item->status == 'Dikembalikan' ? 'success' : 'danger') }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td>
                            @if($item->status == 'Dipinjam' || $item->status == 'Terlambat')
                            <button class="btn btn-sm btn-success" onclick="openModal('modal-kembali-{{ $item->id }}')">
                                <i class="fas fa-check"></i> Kembalikan
                            </button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('modal')
@foreach($peminjaman as $item)
@if($item->status == 'Dipinjam' || $item->status == 'Terlambat')
<div id="modal-kembali-{{ $item->id }}" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-undo"></i> Pengembalian Buku</h3>
            <button class="modal-close" onclick="closeModal('modal-kembali-{{ $item->id }}')">&times;</button>
        </div>
        <form method="POST" action="{{ route('pengembalian.store') }}">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="peminjaman_id" value="{{ $item->id }}">
                <div class="form-group">
                    <label>Buku</label>
                    <p class="form-control-static">{{ $item->buku->judul }}</p>
                </div>
                <div class="form-group">
                    <label>Anggota</label>
                    <p class="form-control-static">{{ $item->anggota->nama }}</p>
                </div>
                <div class="form-group">
                    <label for="tanggal_kembali_aktual">Tanggal Kembali Aktual</label>
                    <input type="date" id="tanggal_kembali_aktual" name="tanggal_kembali_aktual" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-kembali-{{ $item->id }}')">Batal</button>
                <button type="submit" class="btn btn-success">Konfirmasi Pengembalian</button>
            </div>
        </form>
    </div>
</div>
@endif
@endforeach
@endsection