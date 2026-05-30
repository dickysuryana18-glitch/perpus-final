

<?php $__env->startSection('title', 'Pengembalian Buku'); ?>
<?php $__env->startSection('page-title', 'Pengembalian Buku'); ?>

<?php $__env->startSection('content'); ?>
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
                            <?php if($item->status == 'Dipinjam' || $item->status == 'Terlambat'): ?>
                            <button class="btn btn-sm btn-success" onclick="openModal('modal-kembali-<?php echo e($item->id); ?>')">
                                <i class="fas fa-check"></i> Kembalikan
                            </button>
                            <?php endif; ?>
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
<?php $__currentLoopData = $peminjaman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php if($item->status == 'Dipinjam' || $item->status == 'Terlambat'): ?>
<div id="modal-kembali-<?php echo e($item->id); ?>" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-undo"></i> Pengembalian Buku</h3>
            <button class="modal-close" onclick="closeModal('modal-kembali-<?php echo e($item->id); ?>')">&times;</button>
        </div>
        <form method="POST" action="<?php echo e(route('pengembalian.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="modal-body">
                <input type="hidden" name="peminjaman_id" value="<?php echo e($item->id); ?>">
                <div class="form-group">
                    <label>Buku</label>
                    <p class="form-control-static"><?php echo e($item->buku->judul); ?></p>
                </div>
                <div class="form-group">
                    <label>Anggota</label>
                    <p class="form-control-static"><?php echo e($item->anggota->nama); ?></p>
                </div>
                <div class="form-group">
                    <label for="tanggal_kembali_aktual">Tanggal Kembali Aktual</label>
                    <input type="date" id="tanggal_kembali_aktual" name="tanggal_kembali_aktual" class="form-control" value="<?php echo e(date('Y-m-d')); ?>" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-kembali-<?php echo e($item->id); ?>')">Batal</button>
                <button type="submit" class="btn btn-success">Konfirmasi Pengembalian</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\perpus-final\resources\views/pages/pengembalian/index.blade.php ENDPATH**/ ?>