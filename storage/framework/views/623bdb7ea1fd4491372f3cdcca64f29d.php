

<?php $__env->startSection('content'); ?>
    <div class="bg-gray-100 min-h-screen p-6">

        
        <?php if(Auth::user()->role === 'admin'): ?>
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                🧾 <span>Data Peminjaman Barang</span>
            </h1>

            <div class="flex gap-2">
                <a href="<?php echo e(route('peminjaman.laporan')); ?>" target="_blank"
                    class="bg-blue-600 text-white px-4 py-2 rounded-md font-semibold text-sm hover:bg-blue-700 shadow">
                    📄 Laporan
                </a>
                <a href="<?php echo e(route('peminjaman.create')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-semibold text-sm shadow whitespace-nowrap">
                    + Tambah Peminjaman
                </a>
            </div>
        </div>
        <?php endif; ?>

        
        <?php if(Auth::user()->role === 'user'): ?>
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                📦 <span>Katalog Barang Tersedia</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <?php $__currentLoopData = $barangs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-xl shadow border p-4 flex flex-col hover:shadow-lg transition">
                        <div class="relative w-full h-40 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 mb-3 border border-dashed border-gray-300">
                            <span class="text-3xl">📦</span>
                        </div>
                    <h3 class="font-bold text-gray-800 text-lg line-clamp-1 mb-1"><?php echo e($b->nama_barang); ?></h3>
                    <p class="text-sm text-gray-600 mb-4">Tersedia: <span class="font-semibold <?php echo e($b->stok_kelayakan > 0 ? 'text-green-600' : 'text-red-600'); ?>"><?php echo e($b->stok_kelayakan); ?></span></p>
                    <div class="mt-auto">
                        <?php if($b->stok_kelayakan > 0): ?>
                            <a href="/" target="_blank" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition shadow-sm">
                                <i class="fas fa-hand-holding mr-1"></i> Form Beranda
                            </a>
                        <?php else: ?>
                            <button disabled class="w-full bg-gray-200 text-gray-500 font-semibold py-2 rounded-lg cursor-not-allowed border border-gray-300">
                                Stok Habis
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if(Auth::user()->role === 'admin'): ?>
            <div class="bg-white p-4 rounded-lg shadow mb-4 flex gap-3 items-center border">
                <input type="text" id="cariNama" placeholder="Cari nama peminjam..."
                    class="border border-gray-300 rounded-md px-3 py-2 w-full focus:ring-2 focus:ring-blue-400 focus:outline-none">
                <button id="hapusFilter"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md font-semibold text-sm">
                    🔄 Reset
                </button>
            </div>

            
            <div class="bg-white shadow rounded-xl border overflow-hidden w-full max-w-full">
                <div class="overflow-x-auto w-full">
                    <table class="min-w-[1800px] text-sm text-gray-800 whitespace-nowrap" id="tabelPeminjaman">
                        <thead class="bg-gray-100 text-center font-semibold">
                            <tr>
                                <th class="p-3 border-b">No</th>
                                <th class="p-3 border-b">Nama</th>
                                <th class="p-3 border-b">NIM</th>
                                <th class="p-3 border-b">Prodi</th>
                                <th class="p-3 border-b">Tanggal Pinjam</th>
                                <th class="p-3 border-b">Batas Waktu</th>
                                <th class="p-3 border-b">Semester</th>
                                <th class="p-3 border-b">Dosen</th>
                                <th class="p-3 border-b">Mata Kuliah/Praktikum</th>
                                <th class="p-3 border-b">Ruangan</th>
                                <th class="p-3 border-b">Barang</th>
                                <th class="p-3 border-b">Jumlah</th>
                                <th class="p-3 border-b">Status</th>
                                <th class="p-3 border-b">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $peminjamans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $batch_id => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $first = $items->first();
                                    $hasPending = $items->contains('status', 'pending');
                                    $hasApproved = $items->contains('status', 'approved');
                                    $hasReturned = $items->contains('status', 'returned');
                                    $hasRejected = $items->contains('status', 'rejected');
                                    
                                    if ($hasApproved) {
                                        $batchStatus = 'Sedang Dipinjam';
                                        $statusClass = 'bg-blue-100 text-blue-700';
                                    } elseif ($hasPending) {
                                        $batchStatus = 'Menunggu';
                                        $statusClass = 'bg-yellow-100 text-yellow-700';
                                    } elseif ($hasReturned) {
                                        $batchStatus = 'Sudah Dikembalikan';
                                        $statusClass = 'bg-gray-100 text-gray-700';
                                    } elseif ($hasRejected) {
                                        $batchStatus = 'Ditolak';
                                        $statusClass = 'bg-red-100 text-red-700';
                                    } else {
                                        $batchStatus = 'Menunggu';
                                        $statusClass = 'bg-yellow-100 text-yellow-700';
                                    }
                                ?>
                                <tr class="hover:bg-gray-50 text-center">
                                    <td class="p-3 border-b"><?php echo e($loop->iteration); ?></td>
                                    <td class="p-3 border-b text-left"><?php echo e($first->peminjam_nama); ?></td>
                                    <td class="p-3 border-b"><?php echo e($first->peminjam_nim); ?></td>
                                    <td class="p-3 border-b"><?php echo e($first->peminjam_prodi); ?></td>
                                    <td class="p-3 border-b"><?php echo e(\Carbon\Carbon::parse($first->tanggal)->format('d M Y')); ?></td>
                                    <td class="p-3 border-b">
                                        <?php if($first->tenggat_waktu): ?>
                                            <?php
                                                $isRealtimeOverdue = ($batchStatus !== 'Sudah Dikembalikan' && $batchStatus !== 'Ditolak') && \Carbon\Carbon::now()->startOfDay()->gt(\Carbon\Carbon::parse($first->tenggat_waktu)->startOfDay());
                                                $isReturnedLate = $items->contains('is_terlambat', true);
                                                $isOverdue = $isRealtimeOverdue || $isReturnedLate;
                                            ?>
                                            <span class="<?php echo e($isOverdue ? 'text-red-700 font-bold bg-red-100 px-2 py-1 rounded-md' : ''); ?>">
                                                <?php echo e(\Carbon\Carbon::parse($first->tenggat_waktu)->format('d M Y')); ?>

                                            </span>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-3 border-b"><?php echo e($first->peminjam_semester); ?></td>
                                    <td class="p-3 border-b"><?php echo e($first->dosen ?? '-'); ?></td>
                                    <td class="p-3 border-b"><?php echo e($first->mata_kuliah ?? '-'); ?></td>
                                    <td class="p-3 border-b"><?php echo e($first->ruangan ? $first->ruangan->nama_ruangan : '-'); ?></td>
                                    <td class="p-3 border-b font-bold text-blue-600"><?php echo e($items->count()); ?> Jenis Barang</td>
                                    <td class="p-3 border-b font-bold"><?php echo e($items->sum('jumlah')); ?> Total Item</td>

                                    <td class="p-3 border-b">
                                        <span class="px-2 py-1 rounded-md text-xs font-semibold <?php echo e($statusClass); ?>">
                                            <?php echo e($batchStatus); ?>

                                        </span>
                                    </td>

                                    <td class="p-3 border-b">
                                        <button onclick="openModal('modalTinjau-<?php echo e($loop->iteration); ?>')" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-bold shadow-sm transition">
                                            🔍 Tinjau Pesanan
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="14" class="text-center text-gray-500 py-6">Tidak ada data peminjaman.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- RENDER MODALS DI LUAR TABEL AGAR HTML VALID -->
            <?php $__currentLoopData = $peminjamans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $batch_id => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $first = $items->first(); ?>
                <div id="modalTinjau-<?php echo e($loop->iteration); ?>" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
                    <div class="bg-white rounded-xl shadow-xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden">
                        <div class="p-4 border-b bg-gray-50 flex justify-between items-start">
                            <div>
                                <h3 class="font-bold text-lg text-gray-800">🔍 Rincian Pesanan: <?php echo e($first->peminjam_nama); ?></h3>
                                <p class="text-sm text-gray-600 mt-1">No WhatsApp: <span class="font-bold text-green-600"><?php echo e($first->no_wa ?? '-'); ?></span></p>
                                <p class="text-sm text-gray-600 mt-1">Rencana Pengembalian: <span class="font-bold text-blue-600"><?php echo e(\Carbon\Carbon::parse($first->tenggat_waktu)->translatedFormat('d F Y')); ?></span></p>
                            </div>
                            <button onclick="closeModal('modalTinjau-<?php echo e($loop->iteration); ?>')" class="text-gray-500 hover:text-red-500 font-bold text-xl">&times;</button>
                        </div>
                        <div class="p-4 overflow-y-auto flex-1">
                            <form action="<?php echo e(route('peminjaman.confirmBulk')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <table class="min-w-full text-sm text-left border border-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="p-2 border-b">Barang</th>
                                        <th class="p-2 border-b text-center">Jml</th>
                                        <th class="p-2 border-b">Status Item</th>
                                        <th class="p-2 border-b text-center">Aksi (Per Item)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="p-2 border-b font-medium"><?php echo e($item->nama_barang); ?></td>
                                        <td class="p-3 border-b font-semibold text-center"><?php echo e($item->jumlah); ?></td>
                                        <td class="p-3 border-b">
                                            <?php if($item->status === 'returned'): ?>
                                                <div class="text-xs">
                                                    Kondisi: 
                                                    <span class="font-bold <?php echo e($item->kondisi_kembali == 'baik' ? 'text-green-600' : ($item->kondisi_kembali == 'rusak' ? 'text-orange-500' : 'text-red-600')); ?>">
                                                        <?php echo e(ucfirst($item->kondisi_kembali)); ?>

                                                    </span>
                                                    <?php if($item->is_terlambat): ?>
                                                        <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded-full font-bold ml-1">Terlambat</span>
                                                    <?php endif; ?>
                                                    <?php if($item->keterangan_kembali): ?>
                                                        <p class="mt-1 text-gray-500 italic">"<?php echo e($item->keterangan_kembali); ?>"</p>
                                                    <?php endif; ?>
                                                </div>
                                            <?php elseif($item->status == 'pending'): ?> <span class="text-yellow-600 font-semibold">Menunggu</span>
                                            <?php elseif($item->status == 'approved'): ?> <span class="text-green-600 font-semibold">Disetujui</span>
                                            <?php elseif($item->status == 'rejected'): ?> <span class="text-red-600 font-semibold">Ditolak</span>
                                            <?php else: ?> <span class="text-gray-600 font-semibold"><?php echo e(ucfirst($item->status)); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="p-2 border-b text-center">
                                            <div class="flex justify-center gap-1 flex-wrap">
                                                <?php if(Auth::user()->role === 'admin' && $item->status === 'pending'): ?>
                                                    <div class="flex gap-3">
                                                        <label class="inline-flex items-center cursor-pointer">
                                                            <input type="radio" name="keputusan[<?php echo e($item->id); ?>]" value="approve" class="form-radio text-green-600" checked>
                                                            <span class="ml-1 text-green-700 font-semibold text-xs">Setuju</span>
                                                        </label>
                                                        <label class="inline-flex items-center cursor-pointer">
                                                            <input type="radio" name="keputusan[<?php echo e($item->id); ?>]" value="reject" class="form-radio text-red-600">
                                                            <span class="ml-1 text-red-700 font-semibold text-xs">Tolak</span>
                                                        </label>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if(Auth::user()->role === 'admin' && $item->status === 'approved'): ?>
                                                    <button type="button" onclick="openModal('modalTerima-<?php echo e($item->id); ?>')" class="bg-blue-500 hover:bg-blue-600 text-white font-medium px-3 py-1 rounded shadow text-sm">✅ Terima Barang</button>
                                                <?php endif; ?>
                                                <?php if(Auth::user()->role === 'admin'): ?>
                                                    <button type="button" onclick="if(confirm('Yakin hapus item ini?')) document.getElementById('delete-form-<?php echo e($item->id); ?>').submit();" class="bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded text-xs shadow-sm">Hapus</button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="p-4 border-t bg-gray-50 flex justify-between items-center">
                            <?php 
                                $hasPending = $items->contains('status', 'pending'); 
                                $hasApproved = $items->contains('status', 'approved');
                            ?>
                            <div>
                                <?php if(Auth::user()->role === 'admin' && $hasPending): ?>
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-bold shadow-sm" onclick="return confirm('Konfirmasi keputusan untuk semua item?')">✅ Konfirmasi Keputusan</button>
                                <?php endif; ?>
                                <?php if(Auth::user()->role === 'admin' && $hasApproved): ?>
                                    <button type="button" onclick="if(confirm('Terima semua barang yang berstatus disetujui dalam pesanan ini?')) document.getElementById('return-bulk-form-<?php echo e($batch_id); ?>').submit();" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-bold shadow-sm ml-2">📥 Terima Semua Barang</button>
                                <?php endif; ?>
                            </div>
                            <button type="button" onclick="closeModal('modalTinjau-<?php echo e($loop->iteration); ?>')" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-bold">Tutup</button>
                        </div>
                        </form>
                    </div>
                </div>

                <!-- Hidden Bulk Return Form for this batch -->
                <?php if(Auth::user()->role === 'admin' && $hasApproved): ?>
                    <form id="return-bulk-form-<?php echo e($batch_id); ?>" action="<?php echo e(route('peminjaman.returnBulk')); ?>" method="POST" class="hidden">
                        <?php echo csrf_field(); ?>
                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($item->status === 'approved'): ?>
                                <input type="hidden" name="peminjaman_ids[]" value="<?php echo e($item->id); ?>">
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </form>
                <?php endif; ?>

                <!-- Hidden Delete & Return Forms for this batch -->
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(Auth::user()->role === 'admin'): ?>
                        <!-- Modal Terima Barang Individual -->
                        <?php if($item->status === 'approved'): ?>
                        <div id="modalTerima-<?php echo e($item->id); ?>" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
                            <div class="bg-white w-full max-w-md rounded-xl shadow-2xl flex flex-col max-h-[90vh]">
                                <div class="p-4 border-b bg-gray-50 flex justify-between items-center rounded-t-xl">
                                    <h2 class="text-xl font-bold text-gray-800">📥 Terima Barang</h2>
                                    <button type="button" onclick="closeModal('modalTerima-<?php echo e($item->id); ?>')" class="text-gray-500 hover:text-gray-800 text-2xl leading-none">&times;</button>
                                </div>
                                <form action="<?php echo e(route('peminjaman.return', $item->id)); ?>" method="POST" onsubmit="return validateReturn(<?php echo e($item->id); ?>, <?php echo e($item->jumlah); ?>)">
                                    <?php echo csrf_field(); ?>
                                    <div class="p-6">
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Kondisi Barang Saat Dikembalikan (Total Pinjam: <span class="font-bold"><?php echo e($item->jumlah); ?></span>)</label>
                                            <div class="flex flex-col gap-2 bg-gray-50 p-3 rounded-lg border">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-sm font-semibold text-green-700">Kondisi Baik (Utuh)</span>
                                                    <input type="number" name="jumlah_baik" id="baik-<?php echo e($item->id); ?>" value="<?php echo e($item->jumlah); ?>" min="0" max="<?php echo e($item->jumlah); ?>" class="w-24 border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-center p-1" required>
                                                </div>
                                                <div class="flex items-center justify-between">
                                                    <span class="text-sm font-semibold text-red-700">Kondisi Rusak</span>
                                                    <input type="number" name="jumlah_rusak" id="rusak-<?php echo e($item->id); ?>" value="0" min="0" max="<?php echo e($item->jumlah); ?>" class="w-24 border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-center p-1" required>
                                                </div>
                                                <div class="flex items-center justify-between">
                                                    <span class="text-sm font-semibold text-gray-700">Hilang (Tidak Kembali)</span>
                                                    <input type="number" name="jumlah_hilang" id="hilang-<?php echo e($item->id); ?>" value="0" min="0" max="<?php echo e($item->jumlah); ?>" class="w-24 border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-center p-1" required>
                                                </div>
                                            </div>
                                            <p id="error-<?php echo e($item->id); ?>" class="text-red-500 text-xs mt-2 hidden font-medium">⚠️ Total jumlah (Baik + Rusak + Hilang) harus sama dengan <?php echo e($item->jumlah); ?> unit.</p>
                                        </div>
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Tambahan (Opsional)</label>
                                            <textarea name="keterangan_kembali" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Misal: Kaca lensa retak, terlambat 2 hari, dll."></textarea>
                                        </div>
                                        <div class="bg-yellow-50 p-3 rounded text-sm text-yellow-800 border border-yellow-200">
                                            *Sistem akan otomatis mendeteksi apakah pengembalian ini terlambat berdasarkan tenggat waktu.
                                        </div>
                                    </div>
                                    <div class="p-4 border-t bg-gray-50 flex justify-end gap-2 rounded-b-xl">
                                        <button type="button" onclick="closeModal('modalTerima-<?php echo e($item->id); ?>')" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-bold">Batal</button>
                                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-bold shadow-sm">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <?php endif; ?>

                        <form id="delete-form-<?php echo e($item->id); ?>" action="<?php echo e(route('peminjaman.destroy', $item->id)); ?>" method="POST" class="hidden">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                        </form>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php endif; ?>
    </div>
    
    <?php if(Auth::user()->role === 'admin'): ?>
    <script>
        document.getElementById('cariNama').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            document.querySelectorAll('#tabelPeminjaman tbody > tr').forEach(row => {
                if(!row.closest('table').parentElement.classList.contains('overflow-x-auto')) return; // Hanya row utama
                let namaCell = row.cells[1];
                if(namaCell) {
                    let nama = namaCell.textContent.toLowerCase();
                    row.style.display = nama.includes(filter) ? '' : 'none';
                }
            });
        });

        document.getElementById('hapusFilter').addEventListener('click', function() {
            document.getElementById('cariNama').value = '';
            document.querySelectorAll('#tabelPeminjaman tbody > tr').forEach(row => row.style.display = '');
        });
        
        function openModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }
    </script>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lab-peminjaman\resources\views/peminjaman/index.blade.php ENDPATH**/ ?>