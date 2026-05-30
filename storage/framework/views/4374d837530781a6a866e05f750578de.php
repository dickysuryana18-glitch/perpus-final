

<?php $__env->startSection('title', 'Pengembalian Akhir'); ?>
<?php $__env->startSection('page-title', 'Pengembalian Akhir'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-clipboard-check"></i> Status Pengembalian</h3>
    </div>
    <div class="card-body">
        <p style="margin-bottom: 16px;">
            Keterangan: terlambat dikenakan denda <strong>Rp <?php echo e(number_format($dendaPerHari, 0, ',', '.')); ?></strong> per hari.
        </p>
        <form method="GET" action="<?php echo e(route('pengembalian-akhir.index')); ?>" class="table-filters" style="margin-bottom: 16px;">
            <input type="date" name="tanggal_awal" class="form-control" value="<?php echo e($tanggalAwal); ?>" required>
            <input type="date" name="tanggal_akhir" class="form-control" value="<?php echo e($tanggalAkhir); ?>" required>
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
                    <?php $__empty_1 = true; $__currentLoopData = $pengembalianAkhir; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td><?php echo e($item->kode_peminjaman); ?></td>
                        <td><?php echo e($item->anggota->nama); ?></td>
                        <td><?php echo e($item->buku->judul); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y')); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($item->tanggal_kembali_aktual)->format('d/m/Y')); ?></td>
                        <td>
                            <span class="badge badge-<?php echo e($item->status_pengembalian === 'Tepat Waktu' ? 'success' : 'danger'); ?>">
                                <?php echo e($item->status_pengembalian); ?>

                            </span>
                        </td>
                        <td>
                            <?php if($item->total_denda > 0): ?>
                                Rp <?php echo e(number_format($item->total_denda, 0, ',', '.')); ?> (<?php echo e($item->hari_terlambat); ?> hari)
                            <?php else: ?>
                                Rp 0
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" style="text-align: center;">Belum ada data pengembalian akhir.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\perpus-final\resources\views/pages/pengembalian-akhir/index.blade.php ENDPATH**/ ?>