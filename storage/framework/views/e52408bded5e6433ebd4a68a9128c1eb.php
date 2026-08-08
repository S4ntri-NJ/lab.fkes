

<?php $__env->startSection('content'); ?>
    <div class="container">
        <h2>Tambah <?php echo e($tipe == 'foto' ? 'Foto' : 'Video'); ?></h2>

        <form action="<?php echo e(route('galeri.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <input type="hidden" name="tipe" value="<?php echo e($tipe); ?>">

            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control">
            </div>

            <?php if($tipe == 'foto'): ?>
                <div class="mb-3">
                    <label>Upload Foto</label>
                    <input type="file" name="file" class="form-control">
                </div>
            <?php endif; ?>

            <?php if($tipe == 'video'): ?>
                <div class="mb-3">
                    <label>Link Video (YouTube)</label>
                    <input type="text" name="link_video" class="form-control">
                </div>
            <?php endif; ?>

            <button class="btn btn-success">Simpan</button>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\galeri\create.blade.php ENDPATH**/ ?>