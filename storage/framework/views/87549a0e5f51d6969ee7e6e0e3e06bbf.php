

<?php $__env->startSection('title', 'Peminjaman Buku'); ?>
<?php $__env->startSection('page-title', 'Peminjaman Buku'); ?>

<?php $__env->startSection('content'); ?>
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
                    <?php $__currentLoopData = $peminjaman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td><?php echo e($item->kode_peminjaman); ?></td>
                        <td><?php echo e($item->anggota->nama); ?></td>
                        <td><?php echo e($item->buku->judul); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y')); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y')); ?></td>
                        <td>
                            <span class="badge badge-<?php echo e($item->status == 'Dipinjam' ? 'warning' : ($item->status == 'Dikembalikan' ? 'success' : 'danger')); ?>">
                                <?php echo e($item->status); ?>

                            </span>
                        </td>
                        <td>
                            <form action="<?php echo e(route('peminjaman.destroy', $item->id)); ?>" method="POST" style="display:inline;">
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
<div id="modal-peminjaman" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-hand-holding"></i> Peminjaman Baru</h3>
            <button class="modal-close" onclick="closeModal('modal-peminjaman')">&times;</button>
        </div>
        <form method="POST" action="<?php echo e(route('peminjaman.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="modal-body">
                <div class="form-group">
                    <label for="anggota_id">Anggota</label>
                    <select id="anggota_id" name="anggota_id" class="form-control" required>
                        <option value="">Pilih Anggota</option>
                        <?php $__currentLoopData = $anggota; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($a->id); ?>"><?php echo e($a->kode_anggota); ?> - <?php echo e($a->nama); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="buku_id">Buku</label>
                    <select id="buku_id" name="buku_id" class="form-control" required>
                        <option value="">Pilih Buku</option>
                        <?php $__currentLoopData = $buku; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($b->id); ?>"><?php echo e($b->kode_buku); ?> - <?php echo e($b->judul); ?> (<?php echo e($b->jumlah_tersedia); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="tanggal_pinjam">Tanggal Pinjam</label>
                        <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" class="form-control" value="<?php echo e(date('Y-m-d')); ?>" required>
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\perpus-final\resources\views/pages/peminjaman/index.blade.php ENDPATH**/ ?>