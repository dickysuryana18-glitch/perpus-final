

<?php $__env->startSection('title', 'Denda'); ?>
<?php $__env->startSection('page-title', 'Denda Keterlambatan'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-money-bill-wave"></i> Data Denda</h3>
    </div>
    <div class="card-body">
        <p style="margin-bottom: 16px;">
            Biaya denda: <strong>Rp <?php echo e(number_format($dendaPerHari, 0, ',', '.')); ?></strong> per hari keterlambatan.
        </p>
        <p style="margin-bottom: 16px;">
            Aturan: jika tanggal <strong>kembali aktual</strong> lebih besar dari tanggal <strong>Rencana Pengembalian</strong>,
            maka peminjam dikenakan denda.
        </p>
        <form method="GET" action="<?php echo e(route('denda.index')); ?>" class="table-filters" style="margin-bottom: 16px;">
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
                        <th>Terlambat (Hari)</th>
                        <th>Total Denda</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $peminjamanTerlambat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td><?php echo e($item->kode_peminjaman); ?></td>
                        <td><?php echo e($item->anggota->nama); ?></td>
                        <td><?php echo e($item->buku->judul); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y')); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($item->tanggal_kembali_aktual)->format('d/m/Y')); ?></td>
                        <td><?php echo e($item->hari_terlambat); ?></td>
                        <td>Rp <?php echo e(number_format($item->total_denda, 0, ',', '.')); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" style="text-align: center;">Belum ada data denda.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="7" style="text-align: right;">Total Semua Denda</th>
                        <th>Rp <?php echo e(number_format($totalSemuaDenda, 0, ',', '.')); ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\perpus-final\resources\views/pages/denda/index.blade.php ENDPATH**/ ?>