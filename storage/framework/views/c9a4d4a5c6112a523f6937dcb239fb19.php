<aside class="sidebar h-screen fixed left-0 top-0 flex flex-col justify-between">
  <div>
    <div class="logo-header">
      <img src="<?php echo e(asset('images/unuja-logo.png')); ?>" alt="Logo UNUJA">
      <h1 class="text-base font-bold leading-tight text-white">
        Peminjaman Barang<br>
        <span class="text-sm font-light opacity-90">Universitas Nurul Jadid</span>
      </h1>
    </div>

    <nav class="mt-4 flex flex-col space-y-1 px-3">
      <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'nav-link-active' : ''); ?>">🏠 Dashboard</a>
      <a href="<?php echo e(route('barang.index')); ?>" class="nav-link <?php echo e(request()->routeIs('barang.*') ? 'nav-link-active' : ''); ?>">📋 Daftar Barang</a>
      <a href="<?php echo e(route('barang.create')); ?>" class="nav-link <?php echo e(request()->routeIs('barang.create') ? 'nav-link-active' : ''); ?>">➕ Tambah Barang</a>
      <a href="<?php echo e(route('peminjaman.index')); ?>" class="nav-link <?php echo e(request()->routeIs('peminjaman.*') ? 'nav-link-active' : ''); ?>">📦 Data Peminjaman</a>
      <a href="<?php echo e(route('peminjaman.pdf')); ?>" class="nav-link">🧾 Cetak Laporan</a>
      <a href="<?php echo e(route('admin.users')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.users') ? 'nav-link-active' : ''); ?>">👥 Daftar Pengguna</a>
    </nav>
  </div>

  <div class="px-4 pb-6 border-t border-blue-800 bg-[#002c58]">
    <form method="POST" action="<?php echo e(route('logout')); ?>">
      <?php echo csrf_field(); ?>
      <button type="submit" class="btn-logout w-full flex items-center justify-center gap-2 text-white">
        🚪 <span>Keluar</span>
      </button>
    </form>
  </div>
</aside>
<?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\layouts\sidebar.blade.php ENDPATH**/ ?>