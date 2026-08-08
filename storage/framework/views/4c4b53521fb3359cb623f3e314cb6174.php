<?php $__env->startSection('title', 'Beranda'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $isAdmin = Auth::user()->role === 'admin';
        $riwayat = $isAdmin ? $peminjamanTerbaru : $peminjamanSaya;
    ?>

    <div class="min-h-screen bg-gradient-to-br from-slate-100 via-blue-50 to-indigo-100 -m-6 p-6">
        <div class="space-y-8">

            
            <div
                class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-700 to-indigo-800 text-white shadow-xl">
                <div class="px-6 py-8 md:px-10 md:py-10">
                    <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                        <div class="max-w-3xl">
                            <div
                                class="inline-flex items-center gap-2 rounded-full border border-white bg-white bg-opacity-10 px-4 py-2 text-xs font-medium text-white">
                                <span class="h-2 w-2 rounded-full bg-green-400 inline-block"></span>
                                Sistem aktif dan siap digunakan
                            </div>

                            <h1 class="mt-5 text-3xl font-bold md:text-4xl">
                                Selamat datang, <?php echo e(Auth::user()->name); ?>

                            </h1>

                            <p class="mt-3 max-w-2xl text-sm leading-6 text-blue-100 md:text-base">
                                Dashboard peminjaman barang laboratorium dengan tampilan yang lebih modern untuk memantau
                                statistik, aktivitas terbaru, dan akses cepat ke fitur utama secara lebih nyaman.
                            </p>

                            <div class="mt-6 flex flex-wrap gap-3">
                                <a href="<?php echo e(route('peminjaman.index')); ?>"
                                    class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-blue-700 shadow hover:bg-blue-50 transition">
                                    <span>📄</span>
                                    <span>Lihat Data Peminjaman</span>
                                </a>

                                <?php if($isAdmin): ?>
                                    <a href="/" target="_blank"
                                        class="inline-flex items-center gap-2 rounded-xl border border-white bg-white bg-opacity-10 px-5 py-3 text-sm font-semibold text-white hover:bg-opacity-20 transition">
                                        <span>➕</span>
                                        <span>Form Beranda</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 lg:min-w-[320px]">
                            <div class="rounded-2xl border border-white bg-white bg-opacity-10 p-4">
                                <p class="text-xs uppercase tracking-wider text-blue-100">Hari Ini</p>
                                <p class="mt-2 text-2xl font-bold"><?php echo e(now()->format('d')); ?></p>
                                <p class="text-sm text-blue-100"><?php echo e(now()->translatedFormat('F Y')); ?></p>
                            </div>

                            <div class="rounded-2xl border border-white bg-white bg-opacity-10 p-4">
                                <p class="text-xs uppercase tracking-wider text-blue-100">Role</p>
                                <p class="mt-2 text-lg font-bold"><?php echo e(ucfirst(Auth::user()->role)); ?></p>
                                <p class="text-sm text-blue-100">Akses sistem aktif</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
                <?php if($isAdmin): ?>
                    <div
                        class="group relative overflow-hidden rounded-[24px] border border-white/50 bg-white/80 p-6 shadow-xl shadow-blue-100/50 backdrop-blur transition duration-300 hover:-translate-y-1 hover:shadow-2xl">
                        <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 to-indigo-500/5"></div>
                        <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-blue-500/10 blur-2xl"></div>
                        <div class="relative z-10 flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Jumlah Barang</p>
                                <h3 class="mt-3 text-4xl font-extrabold text-slate-800"><?php echo e($totalBarang); ?></h3>
                                <p class="mt-2 text-xs text-slate-400">Total data inventaris laboratorium</p>
                            </div>
                            <div
                                class="rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 p-4 text-2xl text-white shadow-lg">
                                📦
                            </div>
                        </div>
                    </div>

                    <div
                        class="group relative overflow-hidden rounded-[24px] border border-white/50 bg-white/80 p-6 shadow-xl shadow-amber-100/50 backdrop-blur transition duration-300 hover:-translate-y-1 hover:shadow-2xl">
                        <div class="absolute inset-0 bg-gradient-to-br from-amber-500/10 to-orange-500/5"></div>
                        <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-amber-500/10 blur-2xl"></div>
                        <div class="relative z-10 flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Jumlah Peminjaman</p>
                                <h3 class="mt-3 text-4xl font-extrabold text-slate-800"><?php echo e($totalPeminjaman); ?></h3>
                                <p class="mt-2 text-xs text-slate-400">Total transaksi yang tercatat</p>
                            </div>
                            <div
                                class="rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 p-4 text-2xl text-white shadow-lg">
                                📊
                            </div>
                        </div>
                    </div>

                    <div
                        class="group relative overflow-hidden rounded-[24px] border border-white/50 bg-white/80 p-6 shadow-xl shadow-emerald-100/50 backdrop-blur transition duration-300 hover:-translate-y-1 hover:shadow-2xl">
                        <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 to-teal-500/5"></div>
                        <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-emerald-500/10 blur-2xl"></div>
                        <div class="relative z-10 flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Jumlah Pengguna</p>
                                <h3 class="mt-3 text-4xl font-extrabold text-slate-800"><?php echo e($totalUser); ?></h3>
                                <p class="mt-2 text-xs text-slate-400">User terdaftar dalam sistem</p>
                            </div>
                            <div
                                class="rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 p-4 text-2xl text-white shadow-lg">
                                👥
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div
                        class="group relative overflow-hidden rounded-[24px] border border-white/50 bg-white/80 p-6 shadow-xl shadow-blue-100/50 backdrop-blur transition duration-300 hover:-translate-y-1 hover:shadow-2xl">
                        <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 to-indigo-500/5"></div>
                        <div class="relative z-10 flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Total Pinjam</p>
                                <h3 class="mt-3 text-4xl font-extrabold text-slate-800"><?php echo e($totalPinjam); ?></h3>
                                <p class="mt-2 text-xs text-slate-400">Seluruh riwayat peminjaman Anda</p>
                            </div>
                            <div
                                class="rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 p-4 text-2xl text-white shadow-lg">
                                📦
                            </div>
                        </div>
                    </div>

                    <div
                        class="group relative overflow-hidden rounded-[24px] border border-white/50 bg-white/80 p-6 shadow-xl shadow-amber-100/50 backdrop-blur transition duration-300 hover:-translate-y-1 hover:shadow-2xl">
                        <div class="absolute inset-0 bg-gradient-to-br from-amber-500/10 to-orange-500/5"></div>
                        <div class="relative z-10 flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Disetujui</p>
                                <h3 class="mt-3 text-4xl font-extrabold text-slate-800"><?php echo e($totalDisetujui); ?></h3>
                                <p class="mt-2 text-xs text-slate-400">Pengajuan yang sudah disetujui</p>
                            </div>
                            <div
                                class="rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 p-4 text-2xl text-white shadow-lg">
                                ✅
                            </div>
                        </div>
                    </div>

                    <div
                        class="group relative overflow-hidden rounded-[24px] border border-white/50 bg-white/80 p-6 shadow-xl shadow-emerald-100/50 backdrop-blur transition duration-300 hover:-translate-y-1 hover:shadow-2xl">
                        <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 to-teal-500/5"></div>
                        <div class="relative z-10 flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Sudah Dikembalikan</p>
                                <h3 class="mt-3 text-4xl font-extrabold text-slate-800"><?php echo e($totalDikembalikan); ?></h3>
                                <p class="mt-2 text-xs text-slate-400">Barang yang telah kembali</p>
                            </div>
                            <div
                                class="rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 p-4 text-2xl text-white shadow-lg">
                                🔁
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
                <div class="xl:col-span-2 rounded-2xl border border-gray-200 bg-white p-6 shadow-lg">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-xl font-bold text-slate-800">Informasi Dashboard</h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Ringkasan singkat untuk membantu Anda memahami akses dan fungsi utama sistem.
                            </p>
                        </div>
                        <div class="rounded-2xl bg-blue-50 px-4 py-3 text-2xl">
                            ℹ️
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-sm font-medium text-slate-500">Role Login</p>
                            <p class="mt-2 text-lg font-bold text-slate-800">
                                <?php echo e(ucfirst(Auth::user()->role)); ?>

                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-sm font-medium text-slate-500">Status Sistem</p>
                            <p class="mt-2 text-lg font-bold text-emerald-600">Aktif</p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-sm font-medium text-slate-500">Hak Akses</p>
                            <p class="mt-2 text-lg font-bold text-slate-800">
                                <?php echo e($isAdmin ? 'Penuh' : 'Pengguna'); ?>

                            </p>
                        </div>
                    </div>

                    <div class="mt-6 rounded-2xl border border-blue-100 bg-blue-50 p-5">
                        <p class="text-sm font-semibold text-slate-700">Catatan</p>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            <?php echo e($isAdmin
                                ? 'Sebagai admin, Anda dapat mengelola data peminjaman, menambah transaksi baru, mencetak laporan, serta memantau aktivitas seluruh pengguna.'
                                : 'Sebagai pengguna, Anda dapat melihat riwayat peminjaman pribadi, memantau status pengajuan, dan mengecek proses pengembalian barang.'); ?>

                        </p>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-slate-800">Aksi Cepat</h3>
                    <p class="mt-1 text-sm text-slate-500">Menu pintas untuk akses lebih cepat</p>

                    <div class="mt-6 space-y-4">
                        <a href="<?php echo e(route('peminjaman.index')); ?>"
                            class="group flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4 transition hover:border-blue-300 hover:bg-blue-50 hover:shadow-md">
                            <div>
                                <p class="font-semibold text-slate-800">Data Peminjaman</p>
                                <p class="text-xs text-slate-500">Lihat seluruh daftar peminjaman</p>
                            </div>
                            <span class="text-lg transition group-hover:translate-x-1">→</span>
                        </a>

                        <?php if($isAdmin): ?>
                            <a href="/" target="_blank"
                                class="group flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4 transition hover:border-emerald-300 hover:bg-emerald-50 hover:shadow-md">
                                <div>
                                    <p class="font-semibold text-slate-800">Buka Form Peminjaman</p>
                                    <p class="text-xs text-slate-500">Buka halaman beranda</p>
                                </div>
                                <span class="text-lg transition group-hover:translate-x-1">→</span>
                            </a>

                            <a href="<?php echo e(route('peminjaman.laporan')); ?>" target="_blank"
                                class="group flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4 transition hover:border-amber-300 hover:bg-amber-50 hover:shadow-md">
                                <div>
                                    <p class="font-semibold text-slate-800">Cetak Laporan</p>
                                    <p class="text-xs text-slate-500">Buka laporan dalam tab baru</p>
                                </div>
                                <span class="text-lg transition group-hover:translate-x-1">→</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            
            <div class="overflow-hidden rounded-[28px] border border-white/60 bg-white/80 shadow-2xl backdrop-blur">
                <div class="border-b border-slate-200/80 bg-gradient-to-r from-white to-slate-50 px-6 py-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-xl font-bold text-slate-800">Riwayat Peminjaman Terbaru</h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Menampilkan aktivitas peminjaman terbaru
                                <?php echo e($isAdmin ? 'dari seluruh pengguna' : 'milik Anda'); ?>.
                            </p>
                        </div>

                        <a href="<?php echo e(route('peminjaman.index')); ?>"
                            class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg transition hover:scale-[1.02]">
                            <span>Lihat Semua</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>

                <?php if($riwayat->isEmpty()): ?>
                    <div class="px-6 py-16 text-center">
                        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-slate-100 text-3xl">
                            📭
                        </div>
                        <p class="mt-4 text-base font-semibold text-slate-700">Belum ada data peminjaman</p>
                        <p class="mt-1 text-sm text-slate-500">Data riwayat akan muncul di sini setelah transaksi tersedia.
                        </p>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full whitespace-nowrap text-sm">
                            <thead class="bg-slate-50/80 text-slate-600">
                                <tr class="border-b border-slate-200">
                                    <th class="px-6 py-4 text-left font-semibold">No</th>
                                    <th class="px-6 py-4 text-left font-semibold">Nama Barang</th>
                                    <th class="px-6 py-4 text-left font-semibold">Jumlah</th>
                                    <th class="px-6 py-4 text-left font-semibold">Tanggal Pinjam</th>
                                    <th class="px-6 py-4 text-left font-semibold">Status</th>
                                    <?php if($isAdmin): ?>
                                        <th class="px-6 py-4 text-left font-semibold">Nama Peminjam</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="transition hover:bg-blue-50/40">
                                        <td class="px-6 py-4 font-medium text-slate-700"><?php echo e($loop->iteration); ?></td>
                                        <td class="px-6 py-4 font-semibold text-slate-800"><?php echo e($item->nama_barang); ?></td>
                                        <td class="px-6 py-4 text-slate-700"><?php echo e($item->jumlah); ?></td>
                                        <td class="px-6 py-4 text-slate-700">
                                            <?php echo e(\Carbon\Carbon::parse($item->tanggal)->format('d M Y')); ?>

                                        </td>
                                        <td class="px-6 py-4">
                                            <?php switch($item->status):
                                                case ('pending'): ?>
                                                    <span
                                                        class="inline-flex items-center gap-1 rounded-full border border-yellow-200 bg-yellow-50 px-3 py-1 text-xs font-semibold text-yellow-700">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-yellow-500"></span>
                                                        Menunggu
                                                    </span>
                                                <?php break; ?>

                                                <?php case ('approved'): ?>
                                                    <span
                                                        class="inline-flex items-center gap-1 rounded-full border border-green-200 bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                                        Disetujui
                                                    </span>
                                                <?php break; ?>

                                                <?php case ('returned'): ?>
                                                    <span
                                                        class="inline-flex items-center gap-1 rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                                                        Dikembalikan
                                                    </span>
                                                <?php break; ?>

                                                <?php case ('rejected'): ?>
                                                    <span
                                                        class="inline-flex items-center gap-1 rounded-full border border-red-200 bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                                        Ditolak
                                                    </span>
                                                <?php break; ?>

                                                <?php case ('pending_return'): ?>
                                                    <span
                                                        class="inline-flex items-center gap-1 rounded-full border border-purple-200 bg-purple-50 px-3 py-1 text-xs font-semibold text-purple-700">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-purple-500"></span>
                                                        Menunggu Pengembalian
                                                    </span>
                                                <?php break; ?>

                                                <?php default: ?>
                                                    <span class="text-slate-600"><?php echo e(ucfirst($item->status)); ?></span>
                                            <?php endswitch; ?>
                                        </td>
                                        <?php if($isAdmin): ?>
                                            <td class="px-6 py-4 text-slate-700"><?php echo e($item->user->name ?? '-'); ?></td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\dashboard.blade.php ENDPATH**/ ?>