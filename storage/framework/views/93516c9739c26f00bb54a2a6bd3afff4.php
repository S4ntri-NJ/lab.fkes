

<?php $__env->startSection('content'); ?>
    <h1 class="text-2xl mb-4">Edit Barang</h1>
    <form action="<?php echo e(route('barang.update', $barang->id)); ?>" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="mb-2">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" value="<?php echo e($barang->nama_barang); ?>" class="border p-2 w-full" required>
        </div>


        <div class="mb-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Total Stok Fisik</label>
            <input type="number" name="stok" value="<?php echo e($barang->stok); ?>" class="border border-gray-300 p-2 w-full rounded-md focus:ring-2 focus:ring-blue-400 focus:outline-none" required
                min="0">
        </div>
        <div class="mb-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Jumlah Stok Layak
            </label>
            <input type="number" name="stok_kelayakan" value="<?php echo e(old('stok_kelayakan', $barang->stok_kelayakan)); ?>"
                class="border border-gray-300 p-2 w-full rounded-md focus:ring-2 focus:ring-blue-400 focus:outline-none"
                required min="0">
        </div>

        <!-- Kelayakan dihapus karena tidak relevan dengan sistem perhitungan baru -->
        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lab-peminjaman\resources\views/barang/edit.blade.php ENDPATH**/ ?>