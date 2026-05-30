@extends('layouts.main')

@section('title', 'Peminjaman Buku')
@section('page-title', 'Peminjaman Buku')

@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-hand-holding"></i> Peminjaman Buku</h3>
        <button class="btn btn-primary" onclick="openModal('modal-peminjaman')">
            <i class="fas fa-plus"></i> Peminjaman Baru
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="data-table" id="table-peminjaman">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Rencana Pengembalian</th>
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
                            <form action="{{ route('peminjaman.destroy', $item->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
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
<div id="modal-peminjaman" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-hand-holding"></i> Peminjaman Baru</h3>
            <button class="modal-close" onclick="closeModal('modal-peminjaman')">&times;</button>
        </div>
        <form method="POST" action="{{ route('peminjaman.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label for="anggota_id">Anggota</label>
                    <select id="anggota_id" name="anggota_id" class="form-control" required>
                        <option value="">Pilih Anggota</option>
                        @foreach($anggota as $a)
                        <option value="{{ $a->id }}">{{ $a->kode_anggota }} - {{ $a->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="buku_id">Buku</label>
                    <select id="buku_id" name="buku_id" class="form-control" required>
                        <option value="">Pilih Buku</option>
                        @foreach($buku as $b)
                        <option value="{{ $b->id }}">{{ $b->kode_buku }} - {{ $b->judul }} ({{ $b->jumlah_tersedia }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="tanggal_pinjam">Tanggal Pinjam</label>
                        <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="tanggal_kembali">Rencana Pengembalian</label>
                        <input type="date" id="tanggal_kembali" name="tanggal_kembali" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-peminjaman')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection