

<?php $__env->startSection('title', 'Riwayat Peminjaman'); ?>
<?php $__env->startSection('page-title', 'Riwayat Peminjaman'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-history"></i> Riwayat Peminjaman</h3>
    </div>
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('riwayat.index')); ?>" class="table-filters">
            <input type="date" name="tanggal_awal" class="form-control" value="<?php echo e(request('tanggal_awal')); ?>" placeholder="Tanggal Awal">
            <input type="date" name="tanggal_akhir" class="form-control" value="<?php echo e(request('tanggal_akhir')); ?>" placeholder="Tanggal Akhir">
            <select name="status" class="filter-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Dipinjam" <?php echo e(request('status') == 'Dipinjam' ? 'selected' : ''); ?>>Dipinjam</option>
                <option value="Dikembalikan" <?php echo e(request('status') == 'Dikembalikan' ? 'selected' : ''); ?>>Dikembalikan</option>
                <option value="Terlambat" <?php echo e(request('status') == 'Terlambat' ? 'selected' : ''); ?>>Terlambat</option>
            </select>
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
        </form>
        <div class="table-responsive">
            <table class="data-table" id="table-riwayat">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Tgl Dikembalikan</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td><?php echo e($item->kode_peminjaman); ?></td>
                        <td><?php echo e($item->anggota->nama); ?></td>
                        <td><?php echo e($item->buku->judul); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y')); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y')); ?></td>
                        <td><?php echo e($item->tanggal_kembali_aktual ? \Carbon\Carbon::parse($item->tanggal_kembali_aktual)->format('d/m/Y') : '-'); ?></td>
                        <td>
                            <span class="badge badge-<?php echo e($item->status == 'Dipinjam' ? 'warning' : ($item->status == 'Dikembalikan' ? 'success' : 'danger')); ?>">
                                <?php echo e($item->status); ?>

                            </span>
                        </td>
                        <td><?php echo e($item->keterangan ?? '-'); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\perpus-final\resources\views/pages/riwayat/index.blade.php ENDPATH**/ ?>