@extends('layouts.main')

@section('title', 'Pengembalian Akhir')
@section('page-title', 'Pengembalian Akhir')

@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-clipboard-check"></i> Status Pengembalian</h3>
    </div>
    <div class="card-body">
        <p style="margin-bottom: 16px;">
            Keterangan: terlambat dikenakan denda <strong>Rp {{ number_format($dendaPerHari, 0, ',', '.') }}</strong> per hari.
        </p>
        <form method="GET" action="{{ route('pengembalian-akhir.index') }}" class="table-filters" style="margin-bottom: 16px;">
            <input type="date" name="tanggal_awal" class="form-control" value="{{ $tanggalAwal }}" required>
            <input type="date" name="tanggal_akhir" class="form-control" value="{{ $tanggalAkhir }}" required>
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Rencana Pengembalian</th>
                        <th>Kembali Aktual</th>
                        <th>Status Akhir</th>
                        <th>Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalianAkhir as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->kode_peminjaman }}</td>
                        <td>{{ $item->anggota->nama }}</td>
                        <td>{{ $item->buku->judul }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_kembali_aktual)->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge badge-{{ $item->status_pengembalian === 'Tepat Waktu' ? 'success' : 'danger' }}">
                                {{ $item->status_pengembalian }}
                            </span>
                        </td>
                        <td>
                            @if($item->total_denda > 0)
                                Rp {{ number_format($item->total_denda, 0, ',', '.') }} ({{ $item->hari_terlambat }} hari)
                            @else
                                Rp 0
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align: center;">Belum ada data pengembalian akhir.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
