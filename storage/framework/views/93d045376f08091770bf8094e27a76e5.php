

<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: #3498db;">
            <i class="fas fa-book"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo e($totalBuku); ?></h3>
            <p>Total Buku</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #27ae60;">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo e($totalAnggota); ?></h3>
            <p>Total Anggota</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #f39c12;">
            <i class="fas fa-hand-holding"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo e($bukuDipinjam); ?></h3>
            <p>Buku Dipinjam</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #e74c3c;">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo e($bukuTerlambat); ?></h3>
            <p>Buku Terlambat</p>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-clock"></i> Transaksi Terbaru</h3>
        </div>
        <div class="card-body">
            <div class="recent-transactions">
                <?php $__empty_1 = true; $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaksi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="transaction-item">
                    <div class="transaction-info">
                        <h4><?php echo e($transaksi->buku->judul); ?></h4>
                        <p><?php echo e($transaksi->anggota->nama); ?></p>
                    </div>
                    <div class="transaction-status">
                        <span class="badge badge-<?php echo e($transaksi->status == 'Dipinjam' ? 'warning' : ($transaksi->status == 'Dikembalikan' ? 'success' : 'danger')); ?>">
                            <?php echo e($transaksi->status); ?>

                        </span>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-center">Belum ada transaksi</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-bolt"></i> Aksi Cepat</h3>
        </div>
        <div class="card-body">
            <div class="quick-actions">
                <a href="<?php echo e(route('peminjaman.index')); ?>" class="quick-action-btn">
                    <i class="fas fa-plus"></i>
                    <span>Peminjaman Baru</span>
                </a>
                <a href="<?php echo e(route('buku.index')); ?>" class="quick-action-btn">
                    <i class="fas fa-book"></i>
                    <span>Tambah Buku</span>
                </a>
                <a href="<?php echo e(route('anggota.index')); ?>" class="quick-action-btn">
                    <i class="fas fa-user-plus"></i>
                    <span>Tambah Anggota</span>
                </a>
                <a href="<?php echo e(route('laporan.index')); ?>" class="quick-action-btn">
                    <i class="fas fa-file-alt"></i>
                    <span>Lihat Laporan</span>
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\perpus-final\resources\views/pages/dashboard.blade.php ENDPATH**/ ?>