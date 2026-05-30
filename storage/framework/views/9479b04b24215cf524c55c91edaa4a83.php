<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Perpustakaan Digital'); ?> - Sekolah AI Indonesia</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div id="app-container" class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-book-reader"></i>
                    <span>Perpustakaan Digital</span>
                </div>
                <button class="sidebar-close" id="sidebar-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                        <i class="fas fa-home"></i> <span>Dashboard</span>
                    </a></li>
                    <li><a href="<?php echo e(route('kelas.index')); ?>" class="<?php echo e(request()->routeIs('kelas.*') ? 'active' : ''); ?>">
                        <i class="fas fa-school"></i> <span>Data Kelas</span>
                    </a></li>
                    <li><a href="<?php echo e(route('buku.index')); ?>" class="<?php echo e(request()->routeIs('buku.*') ? 'active' : ''); ?>">
                        <i class="fas fa-database"></i> <span>Master Data</span>
                    </a></li>
                    <li><a href="<?php echo e(route('anggota.index')); ?>" class="<?php echo e(request()->routeIs('anggota.*') ? 'active' : ''); ?>">
                        <i class="fas fa-users"></i> <span>Data Anggota</span>
                    </a></li>
                    <li><a href="<?php echo e(route('peminjaman.index')); ?>" class="<?php echo e(request()->routeIs('peminjaman.*') ? 'active' : ''); ?>">
                        <i class="fas fa-exchange-alt"></i> <span>Transaksi</span>
                    </a></li>
                    <li><a href="<?php echo e(route('pengembalian.index')); ?>" class="<?php echo e(request()->routeIs('pengembalian.*') ? 'active' : ''); ?>">
                        <i class="fas fa-undo"></i> <span>Pengembalian Buku</span>
                    </a></li>
                    <li><a href="<?php echo e(route('denda.index')); ?>" class="<?php echo e(request()->routeIs('denda.*') ? 'active' : ''); ?>">
                        <i class="fas fa-money-bill-wave"></i> <span>Denda</span>
                    </a></li>
                    <li><a href="<?php echo e(route('pengembalian-akhir.index')); ?>" class="<?php echo e(request()->routeIs('pengembalian-akhir.*') ? 'active' : ''); ?>">
                        <i class="fas fa-clipboard-check"></i> <span>Pengembalian Akhir</span>
                    </a></li>
                    <li><a href="<?php echo e(route('anggota.kartu.index')); ?>" class="<?php echo e(request()->routeIs('anggota.kartu.*') ? 'active' : ''); ?>">
                        <i class="fas fa-id-card"></i> <span>Kartu Anggota</span>
                    </a></li>
                    <li><a href="<?php echo e(route('riwayat.index')); ?>" class="<?php echo e(request()->routeIs('riwayat.*') ? 'active' : ''); ?>">
                        <i class="fas fa-history"></i> <span>Riwayat Peminjaman</span>
                    </a></li>
                    <li><a href="<?php echo e(route('laporan.index')); ?>" class="<?php echo e(request()->routeIs('laporan.*') ? 'active' : ''); ?>">
                        <i class="fas fa-chart-bar"></i> <span>Laporan</span>
                    </a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="top-header">
                <button class="menu-toggle" id="menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="header-title">
                    <h2 id="page-title"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h2>
                </div>
                <div class="header-actions">
                    <div class="user-info">
                        <i class="fas fa-user-circle"></i>
                        <span>Admin</span>
                    </div>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-logout">
                            <i class="fas fa-sign-out-alt"></i> Keluar
                        </button>
                    </form>
                </div>
            </header>

            <!-- Content Pages -->
            <div class="content-wrapper">
                <?php if(session('success')): ?>
                    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                <?php endif; ?>
                <?php if(session('error')): ?>
                    <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
                <?php endif; ?>
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger">
                        <ul>
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    </div>

    <!-- Modal Template -->
    <?php echo $__env->yieldContent('modal'); ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?php echo e(asset('js/layout.js')); ?>"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\perpus-final\resources\views/layouts/main.blade.php ENDPATH**/ ?>