

<?php $__env->startSection('title', 'Data Anggota'); ?>
<?php $__env->startSection('page-title', 'Data Anggota'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-users"></i> Data Anggota</h3>
        <button class="btn btn-primary" onclick="openModal('modal-anggota')">
            <i class="fas fa-plus"></i> Tambah Anggota
        </button>
    </div>
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('anggota.index')); ?>" class="table-filters">
            <input type="text" name="search" placeholder="Cari anggota..." class="search-input" value="<?php echo e(request('search')); ?>">
            <select name="status" class="filter-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Aktif" <?php echo e(request('status') == 'Aktif' ? 'selected' : ''); ?>>Aktif</option>
                <option value="Nonaktif" <?php echo e(request('status') == 'Nonaktif' ? 'selected' : ''); ?>>Nonaktif</option>
            </select>
        </form>
        <div class="table-responsive">
            <table class="data-table" id="table-anggota">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Kelas</th>
                        <th>No. Telp</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $anggota; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td><?php echo e($item->kode_anggota); ?></td>
                        <td><?php echo e($item->nama); ?></td>
                        <td><?php echo e($item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan'); ?></td>
                        <td><?php echo e($item->kelas->nama_kelas ?? '-'); ?></td>
                        <td><?php echo e($item->no_telp); ?></td>
                        <td>
                            <span class="badge badge-<?php echo e($item->status == 'Aktif' ? 'success' : 'danger'); ?>">
                                <?php echo e($item->status); ?>

                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editAnggota(<?php echo e($item->id); ?>)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="<?php echo e(route('anggota.kartu.show', $item->id)); ?>" class="btn btn-sm btn-info">
                                <i class="fas fa-id-card"></i>
                            </a>
                            <form action="<?php echo e(route('anggota.destroy', $item->id)); ?>" method="POST" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modal'); ?>
<!-- Modal Tambah/Edit Anggota -->
<div id="modal-anggota" class="modal">
    <div class="modal-content modal-lg">
        <div class="modal-header">
            <h3 id="modal-anggota-title"><i class="fas fa-user-plus"></i> Tambah Anggota</h3>
            <button class="modal-close" onclick="closeModal('modal-anggota')">&times;</button>
        </div>
        <form id="form-anggota" method="POST" action="<?php echo e(route('anggota.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="modal-body">
                <input type="hidden" name="_method" id="anggota-method" value="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="kode_anggota">Kode Anggota</label>
                        <input type="text" id="kode_anggota" name="kode_anggota" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="tanggal_daftar">Tanggal Daftar</label>
                        <input type="date" id="tanggal_daftar" name="tanggal_daftar" class="form-control" value="<?php echo e(date('Y-m-d')); ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" class="form-control" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
                            <option value="">Pilih</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="kelas_id">Kelas</label>
                        <select id="kelas_id" name="kelas_id" class="form-control" required>
                            <option value="">Pilih Kelas</option>
                            <?php $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($k->id); ?>"><?php echo e($k->nama_kelas); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <input type="text" id="alamat" name="alamat" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="no_telp">No. Telp</label>
                        <input type="text" id="no_telp" name="no_telp" class="form-control" required>
                    </div>
                </div>
                <div class="form-group" id="status-group" style="display:none;">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-anggota')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function editAnggota(id) {
    fetch('/anggota/' + id + '/edit')
        .then(response => response.json())
        .then(data => {
            document.getElementById('modal-anggota-title').innerHTML = '<i class="fas fa-edit"></i> Edit Anggota';
            document.getElementById('form-anggota').action = '/anggota/' + id;
            document.getElementById('anggota-method').value = 'PUT';
            document.getElementById('kode_anggota').value = data.kode_anggota;
            document.getElementById('nama').value = data.nama;
            document.getElementById('jenis_kelamin').value = data.jenis_kelamin;
            document.getElementById('kelas_id').value = data.kelas_id;
            document.getElementById('alamat').value = data.alamat;
            document.getElementById('no_telp').value = data.no_telp;
            document.getElementById('tanggal_daftar').value = (data.tanggal_daftar || '').substring(0, 10);
            document.getElementById('status').value = data.status;
            document.getElementById('status-group').style.display = 'block';
            openModal('modal-anggota');
        });
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\perpus-final\resources\views/pages/anggota/index.blade.php ENDPATH**/ ?>