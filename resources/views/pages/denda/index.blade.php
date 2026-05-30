@extends('layouts.main')

@section('title', 'Denda')
@section('page-title', 'Denda Keterlambatan')

@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-money-bill-wave"></i> Data Denda</h3>
    </div>
    <div class="card-body">
        <p style="margin-bottom: 16px;">
            Biaya denda: <strong>Rp {{ number_format($dendaPerHari, 0, ',', '.') }}</strong> per hari keterlambatan.
        </p>
        <p style="margin-bottom: 16px;">
            Aturan: jika tanggal <strong>kembali aktual</strong> lebih besar dari tanggal <strong>Rencana Pengembalian</strong>,
            maka peminjam dikenakan denda.
        </p>
        <form method="GET" action="{{ route('denda.index') }}" class="table-filters" style="margin-bottom: 16px;">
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
                        <th>Terlambat (Hari)</th>
                        <th>Total Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamanTerlambat as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->kode_peminjaman }}</td>
                        <td>{{ $item->anggota->nama }}</td>
                        <td>{{ $item->buku->judul }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_kembali_aktual)->format('d/m/Y') }}</td>
                        <td>{{ $item->hari_terlambat }}</td>
                        <td>Rp {{ number_format($item->total_denda, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align: center;">Belum ada data denda.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="7" style="text-align: right;">Total Semua Denda</th>
                        <th>Rp {{ number_format($totalSemuaDenda, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
