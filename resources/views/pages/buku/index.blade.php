@extends('layouts.main')

@section('title', 'Data Buku')
@section('page-title', 'Data Buku')

@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-book"></i> Data Buku</h3>
        <button class="btn btn-primary" onclick="openModal('modal-buku')">
            <i class="fas fa-plus"></i> Tambah Buku
        </button>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('buku.index') }}" class="table-filters">
            <input type="text" name="search" placeholder="Cari buku..." class="search-input" value="{{ request('search') }}">
            <select name="kategori" class="filter-select" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($kategori as $kat)
                <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                @endforeach
            </select>
        </form>
        <div class="table-responsive">
            <table class="data-table" id="table-buku">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>ISBN</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($buku as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->judul }}</td>
                        <td>{{ $item->penulis }}</td>
                        <td>{{ $item->penerbit }}</td>
                        <td>{{ $item->tahun_terbit }}</td>
                        <td>{{ $item->isbn }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->jumlah_tersedia }}/{{ $item->jumlah }}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editBuku({{ $item->id }})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('buku.destroy', $item->id) }}" method="POST" style="display:inline;">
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
<!-- Modal Tambah/Edit Buku -->
<div id="modal-buku" class="modal">
    <div class="modal-content modal-lg">
        <div class="modal-header">
            <h3 id="modal-buku-title"><i class="fas fa-book"></i> Tambah Buku</h3>
            <button class="modal-close" onclick="closeModal('modal-buku')">&times;</button>
        </div>
        <form id="form-buku" method="POST" action="{{ route('buku.store') }}">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="_method" id="buku-method" value="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="kode_buku">Kode Buku</label>
                        <input type="text" id="kode_buku" name="kode_buku" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="isbn">ISBN</label>
                        <input type="text" id="isbn" name="isbn" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label for="judul">Judul Buku</label>
                    <input type="text" id="judul" name="judul" class="form-control" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="penulis">Penulis</label>
                        <input type="text" id="penulis" name="penulis" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="penerbit">Penerbit</label>
                        <input type="text" id="penerbit" name="penerbit" class="form-control" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="tahun_terbit">Tahun Terbit</label>
                        <input type="number" id="tahun_terbit" name="tahun_terbit" class="form-control" min="1900" max="{{ date('Y') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="kategori">Kategori</label>
                        <select id="kategori" name="kategori" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($kategori as $kat)
                            <option value="{{ $kat }}">{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label for="jumlah">Jumlah</label>
                    <input type="number" id="jumlah" name="jumlah" class="form-control" min="1" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-buku')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function editBuku(id) {
    fetch('/buku/' + id + '/edit')
        .then(response => response.json())
        .then(data => {
            document.getElementById('modal-buku-title').innerHTML = '<i class="fas fa-edit"></i> Edit Buku';
            document.getElementById('form-buku').action = '/buku/' + id;
            document.getElementById('buku-method').value = 'PUT';
            document.getElementById('kode_buku').value = data.kode_buku;
            document.getElementById('isbn').value = data.isbn || '';
            document.getElementById('judul').value = data.judul;
            document.getElementById('penulis').value = data.penulis;
            document.getElementById('penerbit').value = data.penerbit;
            document.getElementById('tahun_terbit').value = data.tahun_terbit;
            document.getElementById('kategori').value = data.kategori;
            document.getElementById('deskripsi').value = data.deskripsi || '';
            document.getElementById('jumlah').value = data.jumlah;
            openModal('modal-buku');
        });
}
</script>
@endpush