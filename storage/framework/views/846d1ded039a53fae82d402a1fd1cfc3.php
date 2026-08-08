

<?php $__env->startSection('content'); ?>
    <div class="container">
        <h2>Galeri</h2>

        <ul class="nav nav-tabs mb-4" style="display:flex; gap:10px;">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-foto">
                    Foto
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-video">
                    Video
                </button>
            </li>
        </ul>

        <div class="d-flex gap-2 mb-3">
            <a href="<?php echo e(route('galeri.create', ['tipe' => 'foto'])); ?>" class="btn btn-primary">
                Tambah Foto
            </a>

            <a href="<?php echo e(route('galeri.create', ['tipe' => 'video'])); ?>" class="btn btn-success">
                Tambah Video
            </a>
        </div>

        <div class="tab-content">

            <!-- TAB FOTO -->
            <div class="tab-pane fade show active" id="tab-foto">
                <div class="row">
                    <?php $__currentLoopData = $galeri->where('tipe', 'foto'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-3 mb-3">
                            <div class="card">
                                <img src="<?php echo e(asset('storage/' . $g->foto)); ?>" class="card-img-top">

                                <div class="card-body">
                                    <h5><?php echo e($g->judul); ?></h5>

                                    <a href="<?php echo e(route('galeri.edit', $g->id)); ?>" class="btn btn-warning btn-sm">Edit</a>

                                    <form action="<?php echo e(route('galeri.destroy', $g->id)); ?>" method="POST"
                                        style="display:inline;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- TAB VIDEO -->
            <div class="tab-pane fade" id="tab-video">
                <div class="row">
                    <?php $__currentLoopData = $galeri->where('tipe', 'video'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-3 mb-3">
                            <div class="card">
                                <div class="ratio ratio-16x9">
                                    <iframe src="https://www.youtube.com/embed/<?php echo e($g->link_video); ?>" frameborder="0"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                                <div class="card-body">
                                    <h5><?php echo e($g->judul); ?></h5>

                                    <a href="<?php echo e(route('galeri.edit', $g->id)); ?>" class="btn btn-warning btn-sm">Edit</a>

                                    <form action="<?php echo e(route('galeri.destroy', $g->id)); ?>" method="POST"
                                        style="display:inline;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\galeri\index.blade.php ENDPATH**/ ?>