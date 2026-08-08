<!-- BERITA & INFORMASI -->
<section id="berita" class="section-padding">
    <div class="container">

        <h2 class="text-center mb-4">Berita & Informasi</h2>

        <!-- TAB MENU -->
        <ul class="nav nav-tabs justify-content-center mb-4" id="beritaTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-berita" type="button">
                    <i class="far fa-newspaper"></i> Berita
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-pengumuman" type="button">
                    <i class="fas fa-bullhorn"></i> Pengumuman
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-agenda" type="button">
                    <i class="fas fa-calendar-alt"></i> Agenda
                </button>
            </li>
        </ul>

        <!-- TAB CONTENT -->
        <div class="tab-content">

            <!-- TAB BERITA -->
            <div class="tab-pane fade show active" id="tab-berita">
                <div class="card shadow-sm p-4">

                    <div class="news-grid">

                        <?php $__empty_1 = true; $__currentLoopData = $beritas->where('kategori', 'news'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="news-card">

                                <img src="<?php echo e(asset('storage/' . $item->gambar)); ?>" alt="<?php echo e($item->judul); ?>"
                                    class="news-image">

                                <div class="news-content">

                                    <span class="news-category category-news">
                                        <?php echo e($item->kategori); ?>

                                    </span>

                                    <h3><?php echo e($item->judul); ?></h3>

                                    <p><?php echo e(\Illuminate\Support\Str::limit($item->deskripsi, 100)); ?></p>

                                    <div class="news-meta">
                                        <div class="news-date">
                                            <i class="far fa-calendar"></i>
                                            <?php echo e($item->tanggal); ?>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-center">Belum ada berita</p>
                        <?php endif; ?>

                    </div>
                </div>
            </div>

            <!-- TAB PENGUMUMAN -->
            <div class="tab-pane fade" id="tab-pengumuman">
                <div class="card shadow-sm p-4">
                    <div class="announcement-list">

                        <?php $__empty_1 = true; $__currentLoopData = $beritas->where('kategori', 'announcement'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="announcement-item">

                                <div class="announcement-header">
                                    <h4><?php echo e($item->judul); ?></h4>

                                    <!-- Badge otomatis -->
                                    <span class="announcement-badge">
                                        PENGUMUMAN
                                    </span>
                                </div>

                                <p><?php echo e($item->deskripsi); ?></p>

                                <div class="news-date mt-2">
                                    <i class="far fa-calendar"></i>
                                    <?php echo e(\Carbon\Carbon::parse($item->tanggal)->format('d M Y')); ?>

                                </div>

                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p>Tidak ada pengumuman</p>
                        <?php endif; ?>

                    </div>
                </div>
            </div>

            <!-- TAB AGENDA -->
            <div class="tab-pane fade" id="tab-agenda">
                <div class="card shadow-sm p-4">
                    <div class="agenda-section">
                        <div class="agenda-timeline">

                            <?php $__empty_1 = true; $__currentLoopData = $beritas->where('kategori', 'agenda'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="agenda-item">

                                    <div class="agenda-date">
                                        <div class="date-day">
                                            <?php echo e(\Carbon\Carbon::parse($item->tanggal)->format('d')); ?>

                                        </div>
                                        <div class="date-month">
                                            <?php echo e(\Carbon\Carbon::parse($item->tanggal)->format('M')); ?>

                                        </div>
                                    </div>

                                    <div class="agenda-content">
                                        <h4><?php echo e($item->judul); ?></h4>
                                        <p><?php echo e($item->deskripsi); ?></p>

                                        <div class="agenda-time">
                                            <i class="far fa-clock"></i>
                                            <?php echo e(\Carbon\Carbon::parse($item->tanggal)->format('d M Y')); ?>

                                        </div>
                                    </div>

                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p>Tidak ada agenda</p>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php /**PATH C:\laragon\www\lab-peminjaman\resources\views/partials/berita.blade.php ENDPATH**/ ?>