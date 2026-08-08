<?php $__env->startSection('content'); ?>
    <div class="bg-gray-100 min-h-screen p-6">

        
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                📜 <span>Riwayat Peminjaman Anda</span>
            </h1>
            <p class="text-gray-500 text-sm mt-1">Daftar semua barang yang pernah Anda pinjam beserta status saat ini.</p>
        </div>

        
        <div class="bg-white shadow rounded-xl border">
            <div class="overflow-x-auto">
                <table class="min-w-[1500px] text-sm text-gray-800 whitespace-nowrap" id="tabelPeminjaman">
                    <thead class="bg-gray-100 text-center font-semibold">
                        <tr>
                            <th class="p-3 border-b">No</th>
                            <th class="p-3 border-b">Barang</th>
                            <th class="p-3 border-b">Jumlah</th>
                            <th class="p-3 border-b">Tanggal Pinjam</th>
                            <th class="p-3 border-b">Batas Waktu</th>
                            <th class="p-3 border-b">Dosen</th>
                            <th class="p-3 border-b">Mata Kuliah/Praktikum</th>
                            <th class="p-3 border-b">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $peminjamans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $batch_id => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $first = $items->first();
                                $allApproved = $items->every(fn($item) => $item->status === 'approved');
                                $allPending = $items->every(fn($item) => $item->status === 'pending');
                                $allRejected = $items->every(fn($item) => $item->status === 'rejected');
                                
                                if ($allApproved) {
                                    $batchStatus = 'Disetujui';
                                    $statusClass = 'bg-green-100 text-green-700';
                                } elseif ($allPending) {
                                    $batchStatus = 'Menunggu';
                                    $statusClass = 'bg-yellow-100 text-yellow-700';
                                } elseif ($allRejected) {
                                    $batchStatus = 'Ditolak';
                                    $statusClass = 'bg-red-100 text-red-700';
                                } else {
                                    $batchStatus = 'Campuran / Diproses';
                                    $statusClass = 'bg-blue-100 text-blue-700';
                                }
                            ?>
                            <tr class="hover:bg-gray-50 text-center">
                                <td class="p-3 border-b"><?php echo e($loop->iteration); ?></td>
                                <td class="p-3 border-b font-bold text-blue-600"><?php echo e($items->count()); ?> Jenis Barang</td>
                                <td class="p-3 border-b font-bold"><?php echo e($items->sum('jumlah')); ?> Total Item</td>
                                <td class="p-3 border-b"><?php echo e(\Carbon\Carbon::parse($first->tanggal)->format('d M Y')); ?></td>
                                <td class="p-3 border-b">
                                    <?php if($first->tenggat_waktu): ?>
                                        <?php echo e(\Carbon\Carbon::parse($first->tenggat_waktu)->format('d M Y')); ?>

                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td class="p-3 border-b"><?php echo e($first->dosen ?? '-'); ?></td>
                                <td class="p-3 border-b"><?php echo e($first->mata_kuliah ?? '-'); ?></td>

                                <td class="p-3 border-b">
                                    <span class="px-2 py-1 rounded-md text-xs font-semibold <?php echo e($statusClass); ?>">
                                        <?php echo e($batchStatus); ?>

                                    </span>
                                </td>
                                
                                <td class="p-3 border-b">
                                    <button onclick="openModal('modalTinjau-<?php echo e($loop->iteration); ?>')" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded-md text-sm font-semibold shadow-sm transition">
                                        👁️ Detail
                                    </button>
                                </td>
                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="9" class="text-center text-gray-500 py-8">Anda belum memiliki riwayat peminjaman.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- RENDER MODALS DI LUAR TABEL AGAR HTML VALID -->
    <?php $__currentLoopData = $peminjamans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $batch_id => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $first = $items->first(); ?>
        <div id="modalTinjau-<?php echo e($loop->iteration); ?>" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-xl w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden">
                <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
                    <h3 class="font-bold text-lg text-gray-800">📦 Detail Peminjaman (<?php echo e(\Carbon\Carbon::parse($first->tanggal)->format('d M Y')); ?>)</h3>
                    <button onclick="closeModal('modalTinjau-<?php echo e($loop->iteration); ?>')" class="text-gray-500 hover:text-red-500 font-bold text-xl">&times;</button>
                </div>
                <div class="p-4 overflow-y-auto flex-1">
                    <table class="min-w-full text-sm text-left border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2 border-b">Barang</th>
                                <th class="p-2 border-b text-center">Jml</th>
                                <th class="p-2 border-b">Status Item</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50">
                                <td class="p-2 border-b font-medium"><?php echo e($item->nama_barang); ?></td>
                                <td class="p-2 border-b text-center font-bold"><?php echo e($item->jumlah); ?></td>
                                <td class="p-2 border-b">
                                    <?php if($item->status == 'pending'): ?> <span class="text-yellow-600 font-semibold">Menunggu</span>
                                    <?php elseif($item->status == 'approved'): ?> <span class="text-green-600 font-semibold">Disetujui</span>
                                    <?php elseif($item->status == 'rejected'): ?> <span class="text-red-600 font-semibold">Ditolak</span>
                                    <?php else: ?> <span class="text-gray-600 font-semibold"><?php echo e(ucfirst($item->status)); ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t bg-gray-50 text-right">
                    <button onclick="closeModal('modalTinjau-<?php echo e($loop->iteration); ?>')" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-bold">Tutup</button>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
        }
        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\peminjaman\riwayat.blade.php ENDPATH**/ ?>