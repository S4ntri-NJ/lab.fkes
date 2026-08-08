

<?php $__env->startSection('content'); ?>
    <div class="container mx-auto p-6">

        <h1 class="text-2xl font-bold mb-4">
            📊 Laporan Kepuasan Pengguna
        </h1>

        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="w-full border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2">No</th>
                        <th class="border px-4 py-2">Nama</th>
                        <th class="border px-4 py-2">Email</th>
                        <th class="border px-4 py-2">Layanan</th>
                        <th class="border px-4 py-2">Kepuasan</th>
                        <th class="border px-4 py-2">Saran</th>
                        <th class="border px-4 py-2">Tanggal</th>
                        <th class="border px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $kepuasan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="border px-4 py-2"><?php echo e($index + 1); ?></td>
                            <td class="border px-4 py-2"><?php echo e($d->nama); ?></td>
                            <td class="border px-4 py-2"><?php echo e($d->email ?? '-'); ?></td>
                            <td class="border px-4 py-2"><?php echo e($d->jenis_layanan); ?></td>
                            <td class="border px-4 py-2">
                                <?php if($d->tingkat_kepuasan == 'Sangat Puas'): ?>
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">
                                        <?php echo e($d->tingkat_kepuasan); ?>

                                    </span>
                                <?php elseif($d->tingkat_kepuasan == 'Puas'): ?>
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">
                                        <?php echo e($d->tingkat_kepuasan); ?>

                                    </span>
                                <?php elseif($d->tingkat_kepuasan == 'Cukup'): ?>
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">
                                        <?php echo e($d->tingkat_kepuasan); ?>

                                    </span>
                                <?php else: ?>
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">
                                        <?php echo e($d->tingkat_kepuasan); ?>

                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="border px-4 py-2"><?php echo e($d->saran ?: '-'); ?></td>
                            <td class="border px-4 py-2">
                                <?php echo e($d->created_at->format('d-m-Y H:i')); ?>

                            </td>
                            <td class="border px-4 py-2 text-center">
                                <form action="<?php echo e(route('kepuasan.destroy', $d->id)); ?>" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                        🗑 Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-gray-500">
                                Belum ada data kepuasan
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        
        
        

        <hr class="my-10">

        <h1 class="text-2xl font-bold mb-4">
            📢 Laporan Pengaduan Layanan
        </h1>

        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="w-full border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2">No</th>
                        <th class="border px-4 py-2">Nama</th>
                        <th class="border px-4 py-2">Email</th>
                        <th class="border px-4 py-2">Layanan</th>
                        <th class="border px-4 py-2">Isi Pengaduan</th>
                        <th class="border px-4 py-2">Tanggal</th>
                        <th class="border px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $pengaduan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="border px-4 py-2"><?php echo e($index + 1); ?></td>
                            <td class="border px-4 py-2"><?php echo e($p->nama); ?></td>
                            <td class="border px-4 py-2"><?php echo e($p->email ?? '-'); ?></td>
                            <td class="border px-4 py-2"><?php echo e($p->layanan); ?></td>
                            <td class="border px-4 py-2"><?php echo e($p->isi_pengaduan); ?></td>
                            <td class="border px-4 py-2">
                                <?php echo e($p->created_at->format('d-m-Y H:i')); ?>

                            </td>
                            <td class="border px-4 py-2 text-center">
                                <form action="<?php echo e(route('pengaduan.destroy', $p->id)); ?>" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                        🗑 Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-gray-500">
                                Belum ada data pengaduan
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\laporan\index.blade.php ENDPATH**/ ?>