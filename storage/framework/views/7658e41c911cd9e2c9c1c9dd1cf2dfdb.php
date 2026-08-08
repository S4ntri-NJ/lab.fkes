

<?php $__env->startSection('content'); ?>
<div class="bg-gray-100 min-h-screen p-6">

    
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            👥 <span>Daftar Pengguna</span>
        </h1>

        
        <a href="<?php echo e(route('register')); ?>" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium shadow-md transition">
            ➕ Tambah Pengguna
        </a>
    </div>

    
    <div class="bg-white shadow rounded-xl overflow-hidden border">
        <div class="p-4 bg-gradient-to-r from-blue-700 to-blue-500 text-white font-semibold text-lg">
            📋 Data Pengguna
        </div>

        
        <div class="p-4 flex justify-between items-center flex-wrap gap-3">
            <div class="relative w-full md:w-1/3">
                <input type="text" id="searchUser" 
                    placeholder="Cari nama pengguna..." 
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <span class="absolute right-3 top-2.5 text-gray-400">🔍</span>
            </div>
            <p class="text-gray-500 text-sm">Total Pengguna: <b><?php echo e($users->count()); ?></b></p>
        </div>

        
        <div class="p-4 overflow-x-auto">
            <table class="min-w-full border border-gray-200 text-sm text-gray-800" id="userTable">
                <thead class="bg-gray-100 text-center">
                    <tr>
                        <th class="p-3 border-b">No</th>
                        <th class="p-3 border-b text-left">Nama</th>
                        <th class="p-3 border-b text-left">Email</th>
                        <th class="p-3 border-b">Peran</th>
                        <th class="p-3 border-b">Tanggal Daftar</th>
                        <th class="p-3 border-b">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-gray-50 transition text-center">
                        <td class="p-3 border-b"><?php echo e($loop->iteration); ?></td>
                        <td class="p-3 border-b text-left font-medium"><?php echo e($user->name); ?></td>
                        <td class="p-3 border-b text-left"><?php echo e($user->email); ?></td>
                        <td class="p-3 border-b">
                            <span class="px-2 py-1 rounded-md text-xs font-semibold
                                <?php if($user->role === 'admin'): ?> bg-green-100 text-green-700 
                                <?php else: ?> bg-blue-100 text-blue-700 <?php endif; ?>">
                                <?php echo e(ucfirst($user->role)); ?>

                            </span>
                        </td>
                        <td class="p-3 border-b"><?php echo e($user->created_at->format('d M Y H:i')); ?></td>
                        <td class="p-3 border-b">
                            <div class="flex justify-center gap-2">
                                <a href="#" 
                                   class="bg-cyan-500 hover:bg-cyan-600 text-white px-3 py-1 rounded-md text-xs">Detail</a>
                                <a href="#" 
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-md text-xs">Edit</a>
                                <form action="#" method="POST" onsubmit="return confirm('Yakin ingin hapus pengguna ini?')" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" 
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-xs">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php if($users->isEmpty()): ?>
                    <tr>
                        <td colspan="6" class="text-center text-gray-500 py-6">
                            Tidak ada data pengguna.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<script>
document.getElementById('searchUser').addEventListener('keyup', function() {
    let value = this.value.toLowerCase();
    document.querySelectorAll('#userTable tbody tr').forEach(function(row) {
        row.style.display = row.textContent.toLowerCase().includes(value) ? '' : 'none';
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\admin\index.blade.php ENDPATH**/ ?>