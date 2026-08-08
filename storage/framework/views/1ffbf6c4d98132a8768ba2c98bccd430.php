    <!-- GALERI -->
    <section id="galeri" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Galeri Kegiatan</h2>

            <!-- TAB MENU -->
            <ul class="nav nav-tabs justify-content-center mb-4">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-foto">
                        Foto Kegiatan
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-video">
                        Video Kegiatan
                    </button>
                </li>
            </ul>

            <!-- TAB CONTENT -->
            <div class="tab-content">

                <!-- TAB FOTO -->
                <div class="tab-pane fade show active" id="tab-foto">
                    <div class="row g-3">
                        <?php $__currentLoopData = $galeri->where('tipe', 'foto'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-4">
                                <div class="galeri-item"
                                    onclick="showGalleryImage('<?php echo e(asset('storage/' . $g->foto)); ?>', '<?php echo e($g->judul); ?>')">

                                    <img src="<?php echo e(asset('storage/' . $g->foto)); ?>" alt="<?php echo e($g->judul); ?>"
                                        class="img-fluid">

                                    <div class="galeri-caption"><?php echo e($g->judul); ?></div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <!-- TAB VIDEO -->
                <div class="tab-pane fade" id="tab-video">
                    <div class="row g-3">
                        <?php $__currentLoopData = $galeri->where('tipe', 'video'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-6">
                                <div class="video-item">
                                    <div class="ratio ratio-16x9">
                                        <div class="ratio ratio-16x9">
                                            <iframe src="https://www.youtube.com/embed/<?php echo e($g->link_video); ?>"
                                                frameborder="0" allowfullscreen>
                                            </iframe>
                                        </div>
                                    </div>
                                    <div class="video-caption mt-2"><?php echo e($g->judul); ?></div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

            </div>
        </div>
    </section>
<?php /**PATH C:\laragon\www\lab-peminjaman\resources\views/partials/galeri.blade.php ENDPATH**/ ?>