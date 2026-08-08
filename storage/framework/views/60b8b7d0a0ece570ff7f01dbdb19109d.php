<?php $__env->startSection('content'); ?>
<div class="bg-gray-100 min-h-screen p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            🏢 <span>Manajemen Ruangan</span>
        </h1>
        <button onclick="document.getElementById('modalTambahRuangan').classList.remove('hidden')"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold shadow hover:bg-blue-700 transition">
            ➕ Tambah Ruangan
        </button>
    </div>

    <div class="bg-white shadow rounded-xl overflow-hidden border">
        <div class="p-4 bg-gradient-to-r from-blue-700 to-blue-500 text-white font-semibold text-lg">
            📋 Daftar Ruangan
        </div>
        <div class="p-4 overflow-x-auto">
            <table class="min-w-full border border-gray-200 text-sm text-gray-800">
                <thead class="bg-gray-100 text-gray-600 text-left uppercase font-semibold">
                    <tr>
                        <th class="px-4 py-3 border-b text-center">No</th>
                        <th class="px-4 py-3 border-b">Kategori</th>
                        <th class="px-4 py-3 border-b">Nama Ruangan</th>
                        <th class="px-4 py-3 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php $__empty_1 = true; $__currentLoopData = $ruangans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ruangan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-center align-middle"><?php echo e($loop->iteration); ?></td>
                            <td class="px-4 py-3 align-middle font-semibold text-blue-600"><?php echo e($ruangan->kategori); ?></td>
                            <td class="px-4 py-3 align-middle font-semibold text-gray-700"><?php echo e($ruangan->nama_ruangan); ?></td>
                            <td class="px-4 py-3 text-center align-middle space-x-2">
                                <button onclick="editRuangan(<?php echo e($ruangan->toJson()); ?>)" class="bg-yellow-500 text-white px-3 py-1.5 rounded hover:bg-yellow-600">✏ Edit</button>
                                <form action="<?php echo e(route('ruangan.destroy', $ruangan->id)); ?>" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus ruangan ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="bg-red-500 text-white px-3 py-1.5 rounded hover:bg-red-600">🗑 Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="text-center p-4 text-gray-500 italic">Belum ada data ruangan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div id="modalTambahRuangan" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-md relative">
        <button onclick="document.getElementById('modalTambahRuangan').classList.add('hidden')" class="absolute top-3 right-3 text-gray-500 hover:text-red-500 text-xl font-bold">&times;</button>
        <h2 class="text-xl font-bold mb-4">➕ Tambah Ruangan</h2>
        <form action="<?php echo e(route('ruangan.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1">Kategori Induk</label>
                <select name="kategori" class="w-full border p-2 rounded" required>
                    <option value="" disabled selected>Pilih Kategori</option>
                    <option value="Ruangan OSCE">Ruangan OSCE</option>
                    <option value="Ruangan Kebidanan">Ruangan Kebidanan</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1">Nama Bilik / Ruangan</label>
                <input type="text" name="nama_ruangan" class="w-full border p-2 rounded" required placeholder="Contoh: Bilik OSCE 1">
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modalTambahRuangan').classList.add('hidden')" class="bg-gray-400 text-white px-4 py-2 rounded">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="modalEditRuangan" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-md relative">
        <button onclick="document.getElementById('modalEditRuangan').classList.add('hidden')" class="absolute top-3 right-3 text-gray-500 hover:text-red-500 text-xl font-bold">&times;</button>
        <h2 class="text-xl font-bold mb-4">✏ Edit Ruangan</h2>
        <form id="formEditRuangan" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1">Kategori Induk</label>
                <select name="kategori" id="edit_kategori" class="w-full border p-2 rounded" required>
                    <option value="Ruangan OSCE">Ruangan OSCE</option>
                    <option value="Ruangan Kebidanan">Ruangan Kebidanan</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1">Nama Bilik / Ruangan</label>
                <input type="text" name="nama_ruangan" id="edit_nama" class="w-full border p-2 rounded" required>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modalEditRuangan').classList.add('hidden')" class="bg-gray-400 text-white px-4 py-2 rounded">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function editRuangan(ruangan) {
    document.getElementById('formEditRuangan').action = '/ruangan/' + ruangan.id;
    document.getElementById('edit_kategori').value = ruangan.kategori;
    document.getElementById('edit_nama').value = ruangan.nama_ruangan;
    document.getElementById('modalEditRuangan').classList.remove('hidden');
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lab-peminjaman\resources\views/admin/ruangan/index.blade.php ENDPATH**/ ?>