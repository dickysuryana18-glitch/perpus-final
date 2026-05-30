

<?php $__env->startSection('title', 'Kartu Anggota'); ?>
<?php $__env->startSection('page-title', 'Kartu Anggota'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-id-card"></i> Kartu Anggota</h3>
    </div>
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('anggota.kartu.index')); ?>" class="table-filters">
            <select name="anggota_id" class="form-control" onchange="this.form.submit()">
                <option value="">Pilih Anggota</option>
                <?php $__currentLoopData = \App\Models\Anggota::where('status', 'Aktif')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($a->id); ?>" <?php echo e(isset($anggota) && $anggota->id == $a->id ? 'selected' : ''); ?>>
                    <?php echo e($a->kode_anggota); ?> - <?php echo e($a->nama); ?>

                </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </form>

        <?php if(isset($anggota)): ?>
        <div class="kartu-anggota" style="margin-top: 30px; max-width: 400px; margin-left: auto; margin-right: auto;">
            <div class="kartu-header" style="background: #3498db; color: white; padding: 20px; border-radius: 10px 10px 0 0; text-align: center;">
                <h4 style="margin: 0;">KARTU ANGGOTA</h4>
                <p style="margin: 5px 0 0 0;">Perpustakaan Digital</p>
            </div>
            <div class="kartu-body" style="background: #f8f9fa; padding: 20px; border-radius: 0 0 10px 10px; text-align: center;">
                <div style="width: 80px; height: 80px; border-radius: 50%; background: #ddd; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-user" style="font-size: 40px; color: #666;"></i>
                </div>
                <h5 style="margin: 0;"><?php echo e($anggota->nama); ?></h5>
                <p style="margin: 5px 0; color: #666;"><?php echo e($anggota->kode_anggota); ?></p>
                <p style="margin: 5px 0; color: #666;"><?php echo e($anggota->kelas->nama_kelas ?? '-'); ?></p>
                <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ddd;">
                    <small style="color: #999;">Berlaku hingga: <?php echo e(date('d/m/Y', strtotime('+1 year', strtotime($anggota->tanggal_daftar)))); ?></small>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\perpus-final\resources\views/pages/anggota/kartu.blade.php ENDPATH**/ ?>