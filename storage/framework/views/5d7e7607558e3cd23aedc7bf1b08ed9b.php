

<?php $__env->startSection('content'); ?>
    <h1 class="text-3xl font-bold mb-6 text-gray-800 border-b pb-2">📝 Form Peminjaman Barang</h1>



    <form action="<?php echo e(route('peminjaman.store')); ?>" method="POST" class="bg-white rounded-xl shadow-lg p-8 space-y-6">
        <?php echo csrf_field(); ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-lg mb-4">
                    <p class="font-semibold text-sm">💡 Info: Form ini khusus digunakan oleh Admin untuk menginputkan peminjaman dari <b>Dosen</b>. Mahasiswa silakan mengisi melalui Landing Page.</p>
                </div>
            </div>

            <!-- Hidden Inputs untuk default Dosen -->
            <input type="hidden" name="nim" value="-">
            <input type="hidden" name="semester" value="-">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Dosen</label>
                <input type="text" name="nama" value="<?php echo e(old('nama')); ?>" required
                    class="border border-gray-300 rounded-lg w-full p-2.5 focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor WhatsApp</label>
                <input type="text" name="no_wa" value="<?php echo e(old('no_wa')); ?>" required placeholder="Contoh: 08123456789"
                    class="border border-gray-300 rounded-lg w-full p-2.5 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div id="field_prodi">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Prodi (Opsional)</label>
                <input type="text" name="prodi" value="<?php echo e(old('prodi')); ?>" placeholder="Contoh: Keperawatan"
                    class="border border-gray-300 rounded-lg w-full p-2.5 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Mata Kuliah/Praktikum</label>
                <input type="text" name="mata_kuliah" value="<?php echo e(old('mata_kuliah')); ?>"
                    class="border border-gray-300 rounded-lg w-full p-2.5 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Tanggal Peminjaman
                </label>
                <input type="date" id="input_tanggal" name="tanggal" value="<?php echo e(old('tanggal')); ?>" required
                    class="border border-gray-300 rounded-lg w-full p-2.5 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Nama Dosen Pengampu
                </label>
                <input type="text" name="dosen" value="<?php echo e(old('dosen')); ?>" required
                    class="border border-gray-300 rounded-lg w-full p-2.5 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Ruangan / Tempat</label>
                <select name="ruangan_id" required class="border border-gray-300 rounded-lg w-full p-2.5 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Pilih Ruangan --</option>
                    <?php $__currentLoopData = $ruangans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ruangan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($ruangan->id); ?>" <?php echo e(old('ruangan_id') == $ruangan->id ? 'selected' : ''); ?>>
                            <?php echo e($ruangan->nama_ruangan); ?> (<?php echo e($ruangan->kategori); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Tenggat Waktu Pengembalian</label>
                <input type="date" name="tenggat_waktu" value="<?php echo e(old('tenggat_waktu')); ?>" required
                    class="border border-gray-300 rounded-lg w-full p-2.5 focus:ring-blue-500 focus:border-blue-500">
            </div>

        </div>

        <div class="border-t border-gray-200 pt-6 mt-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">🛒 Keranjang Pinjaman</h2>
            
            <!-- Area Input ke Keranjang -->
            <div class="bg-blue-50 p-4 rounded-xl border border-blue-100 grid grid-cols-1 md:grid-cols-12 gap-4 items-end mb-6">
                <div class="md:col-span-8">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Barang</label>
                    <select id="pilih_barang" class="border border-gray-300 rounded-lg w-full p-2.5 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Barang --</option>
                        <?php $__currentLoopData = $barangs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($b->id); ?>" data-nama="<?php echo e($b->nama_barang); ?>" data-stok="<?php echo e($b->stok_kelayakan); ?>">
                                <?php echo e($b->nama_barang); ?> (Tersedia: <?php echo e($b->stok_kelayakan); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Jumlah</label>
                    <input type="number" id="jumlah_barang" min="1" value="1" class="border border-gray-300 rounded-lg w-full p-2.5 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="md:col-span-2">
                    <button type="button" id="btn-tambah-keranjang" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold p-2.5 rounded-lg transition shadow-sm">
                        ➕ Tambah
                    </button>
                </div>
            </div>
            
            <!-- Area Tabel Keranjang -->
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm">
                    <thead class="bg-gray-100 text-gray-700 text-sm">
                        <tr>
                            <th class="py-3 px-4 text-left border-b w-16">No</th>
                            <th class="py-3 px-4 text-left border-b">Nama Barang</th>
                            <th class="py-3 px-4 text-center border-b w-32">Jumlah</th>
                            <th class="py-3 px-4 text-center border-b w-24">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="keranjang-body">
                        <tr id="row-kosong">
                            <td colspan="4" class="py-6 text-center text-gray-400 italic">
                                Keranjang masih kosong. Silakan tambah barang di atas.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Wadah Input Tersembunyi (Dikirim ke Controller) -->
            <div id="hidden-inputs-container"></div>
            
            <p id="error-keranjang" class="text-red-500 text-sm font-semibold mt-2 hidden">⚠️ Keranjang tidak boleh kosong!</p>
        </div>

        <div class="flex items-center justify-end space-x-3 mt-6">
            <a href="<?php echo e(route('peminjaman.index')); ?>" class="text-gray-600 hover:text-gray-800 underline">Batal</a>
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg shadow-md transition">
                Kirim Permintaan
            </button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnTambah = document.getElementById('btn-tambah-keranjang');
            const keranjangBody = document.getElementById('keranjang-body');
            const rowKosong = document.getElementById('row-kosong');
            const hiddenContainer = document.getElementById('hidden-inputs-container');
            const formPeminjaman = document.querySelector('form');
            const errorKeranjang = document.getElementById('error-keranjang');

            let itemIndex = 1;
            let keranjang = [];

            btnTambah.addEventListener('click', function() {
                const selectBarang = document.getElementById('pilih_barang');
                const inputJumlah = document.getElementById('jumlah_barang');
                
                const barangId = selectBarang.value;
                const jumlah = parseInt(inputJumlah.value);
                const opsiTerpilih = selectBarang.options[selectBarang.selectedIndex];
                
                if (!barangId) {
                    alert('Silakan pilih barang terlebih dahulu!');
                    return;
                }
                
                if (!jumlah || jumlah < 1) {
                    alert('Jumlah harus minimal 1!');
                    return;
                }

                const stok = parseInt(opsiTerpilih.getAttribute('data-stok'));
                if (jumlah > stok) {
                    alert('Jumlah peminjaman melebihi stok yang tersedia (' + stok + ')!');
                    return;
                }

                const namaBarang = opsiTerpilih.getAttribute('data-nama');

                // Cek apakah barang sudah ada di keranjang
                const indexAda = keranjang.findIndex(item => item.id === barangId);
                
                if (indexAda !== -1) {
                    // Update jumlah jika sudah ada
                    const jumlahBaru = keranjang[indexAda].jumlah + jumlah;
                    if (jumlahBaru > stok) {
                        alert('Total barang ini di keranjang melebihi stok yang tersedia (' + stok + ')!');
                        return;
                    }
                    keranjang[indexAda].jumlah = jumlahBaru;
                } else {
                    // Tambah baru
                    keranjang.push({
                        id: barangId,
                        nama: namaBarang,
                        jumlah: jumlah
                    });
                }

                // Reset input
                selectBarang.value = '';
                inputJumlah.value = '1';

                renderKeranjang();
            });

            // Global function for onclick
            window.hapusDariKeranjang = function(id) {
                keranjang = keranjang.filter(item => item.id !== id);
                renderKeranjang();
            }

            function renderKeranjang() {
                keranjangBody.innerHTML = '';
                hiddenContainer.innerHTML = '';
                errorKeranjang.classList.add('hidden');

                if (keranjang.length === 0) {
                    keranjangBody.appendChild(rowKosong);
                    return;
                }

                keranjang.forEach((item, index) => {
                    // Render row tabel
                    const tr = document.createElement('tr');
                    tr.className = 'border-b hover:bg-gray-50';
                    tr.innerHTML = `
                        <td class="py-3 px-4 text-left">${index + 1}</td>
                        <td class="py-3 px-4 text-left font-medium text-gray-800">${item.nama}</td>
                        <td class="py-3 px-4 text-center">
                            <span class="bg-blue-100 text-blue-800 font-bold px-3 py-1 rounded-full">${item.jumlah}</span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <button type="button" onclick="hapusDariKeranjang('${item.id}')" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition" title="Hapus">
                                ❌
                            </button>
                        </td>
                    `;
                    keranjangBody.appendChild(tr);

                    // Buat hidden input untuk form
                    const hiddenId = document.createElement('input');
                    hiddenId.type = 'hidden';
                    hiddenId.name = 'barang_id[]';
                    hiddenId.value = item.id;
                    hiddenContainer.appendChild(hiddenId);

                    const hiddenJumlah = document.createElement('input');
                    hiddenJumlah.type = 'hidden';
                    hiddenJumlah.name = 'jumlah[]';
                    hiddenJumlah.value = item.jumlah;
                    hiddenContainer.appendChild(hiddenJumlah);
                });
            }

            // Validasi sebelum submit
            formPeminjaman.addEventListener('submit', function(e) {
                if (keranjang.length === 0) {
                    e.preventDefault();
                    errorKeranjang.classList.remove('hidden');
                    alert('Keranjang masih kosong! Silakan tambah barang yang ingin dipinjam.');
                }
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lab-peminjaman\resources\views/peminjaman/create.blade.php ENDPATH**/ ?>