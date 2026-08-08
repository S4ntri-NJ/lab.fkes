

<?php $__env->startSection('title','Notifikasi'); ?>

<?php $__env->startSection('content'); ?>

<h2 class="text-xl font-bold mb-4">Daftar Notifikasi</h2>

<?php $__currentLoopData = $notifikasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

<div class="border-b py-3">
    <?php echo e($notif->pesan); ?>

    <div class="text-sm text-gray-500">
        <?php echo e($notif->created_at->diffForHumans()); ?>

    </div>
</div>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\notifikasi\index.blade.php ENDPATH**/ ?>