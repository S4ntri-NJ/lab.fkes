

<?php $__env->startSection('content'); ?>
<div class="container">
    <h2>Edit Galeri</h2>

    <form action="<?php echo e(route('galeri.update', $galeri->id)); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" value="<?php echo e($galeri->judul); ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control">
            <img src="<?php echo e(asset('storage/'.$galeri->foto)); ?>" width="100" class="mt-2">
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\galeri\edit.blade.php ENDPATH**/ ?>