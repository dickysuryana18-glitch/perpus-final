

<?php $__env->startSection('title', 'Data Buku'); ?>
<?php $__env->startSection('page-title', 'Data Buku'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-book"></i> Data Buku</h3>
        <button class="btn btn-primary" onclick="openModal('modal-buku')">
            <i class="fas fa-plus"></i> Tambah Buku
        </button>
    </div>
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('buku.index')); ?>" class="table-filters">
            <input type="text" name="search" placeholder="Cari buku..." class="search-input" value="<?php echo e(request('search')); ?>">
            <select name="kategori" class="filter-select" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                <?php $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($kat); ?>" <?php echo e(request('kategori') == $kat ? 'selected' : ''); ?>><?php echo e($kat); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                    <?php $__currentLoopData = $buku; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td><?php echo e($item->judul); ?></td>
                        <td><?php echo e($item->penulis); ?></td>
                        <td><?php echo e($item->penerbit); ?></td>
                        <td><?php echo e($item->tahun_terbit); ?></td>
                        <td><?php echo e($item->isbn); ?></td>
                        <td><?php echo e($item->kategori); ?></td>
                        <td><?php echo e($item->jumlah_tersedia); ?>/<?php echo e($item->jumlah); ?></td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editBuku(<?php echo e($item->id); ?>)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="<?php echo e(route('buku.destroy', $item->id)); ?>" method="POST" style="display:inline;">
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
<!-- Modal Tambah/Edit Buku -->
<div id="modal-buku" class="modal">
    <div class="modal-content modal-lg">
        <div class="modal-header">
            <h3 id="modal-buku-title"><i class="fas fa-book"></i> Tambah Buku</h3>
            <button class="modal-close" onclick="closeModal('modal-buku')">&times;</button>
        </div>
        <form id="form-buku" method="POST" action="<?php echo e(route('buku.store')); ?>">
            <?php echo csrf_field(); ?>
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
                        <input type="number" id="tahun_terbit" name="tahun_terbit" class="form-control" min="1900" max="<?php echo e(date('Y')); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="kategori">Kategori</label>
                        <select id="kategori" name="kategori" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            <?php $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($kat); ?>"><?php echo e($kat); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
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
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\perpus-final\resources\views/pages/buku/index.blade.php ENDPATH**/ ?>