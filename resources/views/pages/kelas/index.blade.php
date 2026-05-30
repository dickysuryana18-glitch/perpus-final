@extends('layouts.main')

@section('title', 'Data Kelas')
@section('page-title', 'Data Kelas')

@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-school"></i> Data Kelas</h3>
        <button class="btn btn-primary" onclick="openModal('modal-kelas')">
            <i class="fas fa-plus"></i> Tambah Kelas
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="data-table" id="table-kelas">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kelas</th>
                        <th>Tingkat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kelas as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->nama_kelas }}</td>
                        <td>{{ $item->tingkat }}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editKelas({{ $item->id }}, '{{ $item->nama_kelas }}', '{{ $item->tingkat }}')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('kelas.destroy', $item->id) }}" method="POST" style="display:inline;">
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
<!-- Modal Tambah/Edit Kelas -->
<div id="modal-kelas" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modal-kelas-title"><i class="fas fa-school"></i> Tambah Kelas</h3>
            <button class="modal-close" onclick="closeModal('modal-kelas')">&times;</button>
        </div>
        <form id="form-kelas" method="POST" action="{{ route('kelas.store') }}">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="_method" id="kelas-method" value="POST">
                <div class="form-group">
                    <label for="nama_kelas">Nama Kelas</label>
                    <input type="text" id="nama_kelas" name="nama_kelas" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="tingkat">Tingkat</label>
                    <select id="tingkat" name="tingkat" class="form-control" required>
                        <option value="">Pilih Tingkat</option>
                        <option value="X">X (Sepuluh)</option>
                        <option value="XI">XI (Sebelas)</option>
                        <option value="XII">XII (Dua Belas)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-kelas')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function editKelas(id, nama, tingkat) {
    document.getElementById('modal-kelas-title').innerHTML = '<i class="fas fa-edit"></i> Edit Kelas';
    document.getElementById('form-kelas').action = '/kelas/' + id;
    document.getElementById('kelas-method').value = 'PUT';
    document.getElementById('nama_kelas').value = nama;
    document.getElementById('tingkat').value = tingkat;
    openModal('modal-kelas');
}
</script>
@endpush