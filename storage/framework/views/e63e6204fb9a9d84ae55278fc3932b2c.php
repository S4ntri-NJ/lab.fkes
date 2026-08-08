

<?php $__env->startSection('content'); ?>
    <div class="max-w-3xl mx-auto bg-white p-6 shadow-md rounded-lg mt-6">
        <h2 class="text-2xl font-semibold mb-4 text-gray-700">Edit Data Peminjaman</h2>

        <form method="POST" action="<?php echo e(route('peminjaman.update', $peminjaman->id)); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="mb-4">
                <label class="block font-medium">Barang</label>
                <select name="barang_id" class="w-full border rounded p-2">
                    <?php $__currentLoopData = $barangs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $barang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($barang->id); ?>" <?php echo e($peminjaman->barang_id == $barang->id ? 'selected' : ''); ?>>
                            <?php echo e($barang->nama_barang); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-medium">Tanggal</label>
                    <input type="date" name="tanggal" value="<?php echo e($peminjaman->tanggal); ?>"
                        class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block font-medium">Hari</label>
                    <input type="text" name="hari" value="<?php echo e($peminjaman->hari); ?>" class="w-full border rounded p-2">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-medium">Jam</label>
                    <input type="text" name="jam" value="<?php echo e($peminjaman->jam); ?>" class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block font-medium">Jumlah</label>
                    <input type="number" name="jumlah" value="<?php echo e($peminjaman->jumlah); ?>"
                        class="w-full border rounded p-2">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-medium">Nama Peminjam</label>
                    <input type="text" name="peminjam_nama" value="<?php echo e($peminjaman->peminjam_nama); ?>" class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block font-medium">NIM / NIDN</label>
                    <input type="text" name="peminjam_nim" value="<?php echo e($peminjaman->peminjam_nim); ?>" class="w-full border rounded p-2">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-medium">No. WA</label>
                    <input type="text" name="no_wa" value="<?php echo e($peminjaman->no_wa); ?>" class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block font-medium">Prodi</label>
                    <input type="text" name="peminjam_prodi" value="<?php echo e($peminjaman->peminjam_prodi); ?>" class="w-full border rounded p-2">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block font-medium">Semester</label>
                    <input type="text" name="peminjam_semester" value="<?php echo e($peminjaman->peminjam_semester); ?>" class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block font-medium">Mata Kuliah</label>
                    <input type="text" name="mata_kuliah" value="<?php echo e($peminjaman->mata_kuliah); ?>" class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block font-medium">Dosen</label>
                    <input type="text" name="dosen" value="<?php echo e($peminjaman->dosen); ?>" class="w-full border rounded p-2">
                </div>
            </div>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                Simpan Perubahan
            </button>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\peminjaman\edit.blade.php ENDPATH**/ ?>