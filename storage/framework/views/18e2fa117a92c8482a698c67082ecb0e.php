

<?php $__env->startSection('content'); ?>
    <div class="bg-gray-100 min-h-screen p-6">

        
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                📦 <span>Daftar Barang</span>
            </h1>
            <a href="<?php echo e(route('barang.create')); ?>"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold shadow hover:bg-blue-700 transition">
                ➕ Tambah Barang
            </a>
        </div>


        
        <div class="bg-white shadow rounded-xl overflow-hidden border">
            <div class="p-4 bg-gradient-to-r from-blue-700 to-blue-500 text-white font-semibold text-lg">
                📋 Data Barang
            </div>

            <div class="p-4">
                <input type="text" id="cariBarang" placeholder="Cari nama barang..."
                    class="border border-gray-300 rounded-md px-3 py-2 w-full mb-4 focus:ring-2 focus:ring-blue-400 focus:outline-none">



                <table class="min-w-full border border-gray-200 text-sm text-gray-800" id="tabelBarang">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 border-b text-center">No</th>
                            <th class="p-3 border-b text-left">Nama Barang</th>
                            <th class="p-3 border-b text-center">Total</th>
                            <th class="p-3 border-b text-center">Layak</th>
                            <th class="p-3 border-b text-center">Rusak</th>
                            <th class="p-3 border-b text-center">Status</th>
                            <th class="p-3 border-b text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $barangs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $barang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-3 border-b text-center"><?php echo e($loop->iteration); ?></td>
                                <td class="p-3 border-b"><?php echo e($barang->nama_barang); ?></td>
                                <td class="p-3 border-b text-center font-semibold text-gray-700">
                                    <?php echo e($barang->stok); ?>

                                </td>
                                <td class="p-3 border-b text-center font-semibold text-green-600">
                                    <?php echo e($barang->stok_kelayakan); ?>

                                </td>
                                <td class="p-3 border-b text-center font-semibold text-red-600">
                                    <?php echo e($barang->stok - $barang->stok_kelayakan); ?>

                                </td>
                                <td class="p-3 border-b text-center">
                                    <?php if($barang->status_stok === 'Stok Habis'): ?>
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">Stok Habis</span>
                                    <?php elseif($barang->status_stok === 'Hampir Habis'): ?>
                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">Hampir Habis</span>
                                    <?php else: ?>
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">Tersedia</span>
                                    <?php endif; ?>
                                </td>
                                <td class="p-3 border-b text-center">
                                    <a href="<?php echo e(route('barang.edit', $barang->id)); ?>"
                                        class="bg-yellow-400 hover:bg-yellow-500 text-white font-medium px-3 py-1 rounded-md shadow">✏️
                                        Edit</a>
                                    <form action="<?php echo e(route('barang.destroy', $barang->id)); ?>" method="POST"
                                        class="inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" onclick="return confirm('Yakin ingin menghapus data ini?')"
                                            class="bg-red-500 hover:bg-red-600 text-white font-medium px-3 py-1 rounded-md shadow">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php if($barangs->isEmpty()): ?>
                            <tr>
                                <td colspan="7" class="text-center text-gray-500 py-6">Tidak ada data barang.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('cariBarang').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('#tabelBarang tbody tr');
            rows.forEach(row => {
                let nama = row.cells[1].textContent.toLowerCase();
                row.style.display = nama.includes(filter) ? '' : 'none';
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\barang\index.blade.php ENDPATH**/ ?>