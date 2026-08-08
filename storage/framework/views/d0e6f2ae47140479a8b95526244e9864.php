

<?php $__env->startSection('content'); ?>
<div class="flex justify-between items-center mb-6 border-b pb-2">
    <h1 class="text-3xl font-bold text-gray-800">
        👥 Daftar Admin / Petugas
    </h1>
    <a href="<?php echo e(route('admin.users.create')); ?>" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow font-semibold transition flex items-center">
        ➕ Tambah Admin
    </a>
</div>

<div class="overflow-x-auto">
    <table class="min-w-full border border-gray-200 bg-white rounded-lg shadow-sm">
        <thead class="bg-indigo-50 text-indigo-800">
            <tr>
                <th class="px-3 py-2 text-left">#</th>
                <th class="px-3 py-2 text-left">Nama</th>
                <th class="px-3 py-2 text-left">Email</th>
                <th class="px-3 py-2 text-left">Role</th>
                <th class="px-3 py-2 text-left">Tanggal Daftar</th>
                <th class="px-3 py-2 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-3 py-2"><?php echo e($loop->iteration); ?></td>
                    <td class="px-3 py-2"><?php echo e($user->name); ?></td>
                    <td class="px-3 py-2"><?php echo e($user->email); ?></td>
                    <td class="px-3 py-2 capitalize"><?php echo e($user->role); ?></td>
                    <td class="px-3 py-2"><?php echo e($user->created_at->format('d M Y, H:i')); ?></td>
                    <td class="px-3 py-2 space-x-1">
                        
                        <a href="<?php echo e(route('admin.users.edit', $user->id)); ?>"
                            class="bg-yellow-500 text-white px-3 py-1 rounded-lg hover:bg-yellow-600 transition">
                            Edit
                        </a>

                        
                        <form action="<?php echo e(route('admin.users.delete', $user->id)); ?>" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?');">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit"
                                class="bg-red-500 text-white px-3 py-1 rounded-lg hover:bg-red-600 transition">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\admin\users.blade.php ENDPATH**/ ?>