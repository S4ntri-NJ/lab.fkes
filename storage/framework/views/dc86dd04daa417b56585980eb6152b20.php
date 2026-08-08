

<?php $__env->startSection('content'); ?>
    <!-- BERITA & INFORMASI -->
    <section id="berita" class="section-padding">
        <div class="container">

            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold">Berita & Informasi</h2>

                <a href="<?php echo e(route('berita.create')); ?>"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow text-sm font-semibold">
                    + Tambah Berita
                </a>
            </div>

            <!-- TAB MENU -->
            <ul class="nav nav-tabs mb-4" style="display:flex; gap:10px;">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-berita">
                        Berita
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-pengumuman">
                        Pengumuman
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-agenda">
                        Agenda
                    </button>
                </li>
            </ul>

            <div class="tab-content">

                <div class="tab-pane fade show active" id="tab-berita">
                    <?php $__empty_1 = true; $__currentLoopData = $berita; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="card p-3 mb-3">
                            <?php if($item->gambar): ?>
                                <img src="<?php echo e(asset('storage/' . $item->gambar)); ?>" class="img-fluid mb-2 rounded"
                                    width="200">
                            <?php endif; ?>

                            <h4><?php echo e($item->judul); ?></h4>
                            <p><?php echo e($item->deskripsi); ?></p>

                            <!-- TOMBOL -->
                            <div class="mt-3 d-flex gap-2">
                                <a href="<?php echo e(route('berita.edit', $item->id)); ?>" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="<?php echo e(route('berita.destroy', $item->id)); ?>" method="POST"
                                    onsubmit="return confirm('Yakin mau hapus data ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p>Tidak ada data</p>
                    <?php endif; ?>
                </div>

                <div class="tab-pane fade" id="tab-pengumuman">
                    <?php $__empty_1 = true; $__currentLoopData = $pengumuman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="card p-3 mb-3">
                            <h4><?php echo e($item->judul); ?></h4>
                            <p><?php echo e($item->deskripsi); ?></p>

                            <!-- TOMBOL -->
                            <div class="mt-3 d-flex gap-2">
                                <a href="<?php echo e(route('berita.edit', $item->id)); ?>" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="<?php echo e(route('berita.destroy', $item->id)); ?>" method="POST"
                                    onsubmit="return confirm('Yakin mau hapus data ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p>Tidak ada pengumuman</p>
                    <?php endif; ?>
                </div>

                <div class="tab-pane fade" id="tab-agenda">
                    <?php $__empty_1 = true; $__currentLoopData = $agenda; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="card p-3 mb-3">
                            <?php if($item->gambar): ?>
                                <img src="<?php echo e(asset('storage/' . $item->gambar)); ?>" class="img-fluid mb-2 rounded"
                                    width="200">
                            <?php endif; ?>
                            <h4><?php echo e($item->judul); ?></h4>
                            <p><?php echo e($item->deskripsi); ?></p>

                            <!-- TOMBOL -->
                            <div class="mt-3 d-flex gap-2">
                                <a href="<?php echo e(route('berita.edit', $item->id)); ?>" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="<?php echo e(route('berita.destroy', $item->id)); ?>" method="POST"
                                    onsubmit="return confirm('Yakin mau hapus data ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p>Tidak ada agenda</p>
                    <?php endif; ?>
                </div>

            </div>

        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\berita\index.blade.php ENDPATH**/ ?>