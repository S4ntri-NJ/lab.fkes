<nav class="bg-white border-b border-gray-200 p-4 flex justify-between items-center">
    <!-- Logo / Judul -->
    <div class="flex items-center space-x-6">
        <a href="<?php echo e(route('dashboard')); ?>" class="font-bold text-lg text-blue-600 hover:text-blue-800">
            🧭 Lab Peminjaman
        </a>

        <!-- Menu Navigasi -->
        <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('dashboard')); ?>" 
                class="text-gray-700 hover:text-blue-600 font-medium <?php echo e(request()->routeIs('dashboard') ? 'text-blue-600 font-semibold' : ''); ?>">
                Dashboard
            </a>

            <a href="<?php echo e(route('peminjaman.index')); ?>" 
                class="text-gray-700 hover:text-blue-600 font-medium <?php echo e(request()->routeIs('peminjaman.*') ? 'text-blue-600 font-semibold' : ''); ?>">
                Peminjaman
            </a>

            <?php if(Auth::user()->role === 'admin'): ?>
                <a href="<?php echo e(route('barang.index')); ?>" 
                    class="text-gray-700 hover:text-blue-600 font-medium <?php echo e(request()->routeIs('barang.*') ? 'text-blue-600 font-semibold' : ''); ?>">
                    Kelola Barang
                </a>
                <a href="<?php echo e(route('admin.users')); ?>" 
                    class="text-gray-700 hover:text-blue-600 font-medium <?php echo e(request()->routeIs('admin.users') ? 'text-blue-600 font-semibold' : ''); ?>">
                    Kelola User
                </a>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- Bagian Kanan (User Info + Logout) -->
    <div class="flex space-x-4 items-center">
        <?php if(auth()->guard()->check()): ?>
            <span class="text-gray-600">👤 <?php echo e(Auth::user()->name); ?></span>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="text-red-500 hover:text-red-700 font-medium">
                    Logout
                </button>
            </form>
        <?php endif; ?>
    </div>
</nav>
<?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\layouts\navigation.blade.php ENDPATH**/ ?>