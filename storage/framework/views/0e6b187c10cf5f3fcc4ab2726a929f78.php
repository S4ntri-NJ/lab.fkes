    <!-- evaluasi -->
    <section id="evaluasi" class="pengaduan-section">
        <div class="pengaduan-container">
            <header class="pengaduan-header">
                <h1>Pengaduan & Evaluasi</h1>
                <p class="pengaduan-subtitle">
                    Sistem terintegrasi untuk menangani umpan balik, pengaduan, dan evaluasi kualitas layanan
                    laboratorium
                </p>
            </header>

            <div class="pengaduan-content">
                <p class="pengaduan-intro">
                    Bagian ini mengatur mekanisme sistematis untuk menangani umpan balik, ketidakpuasan, serta perbaikan
                    berkelanjutan untuk menjamin kualitas layanan laboratorium sesuai standar akreditasi.
                </p>

                <div class="pengaduan-sections-grid">
                    <!-- Kartu 1: Form Kepuasan Pengguna -->
                    <div class="pengaduan-card">
                        <h2>Form Kepuasan Pengguna</h2>
                        <p>Mengukur tingkat kepuasan pengguna jasa laboratorium dan mengidentifikasi area perbaikan.</p>
                        <ul class="pengaduan-features">
                            <li>Survei berkala dan setelah proyek</li>
                            <li>Aspek kualitas teknis & layanan</li>
                            <li>Analisis data statistik</li>
                            <li>Laporan untuk tinjauan manajemen</li>
                        </ul>
                        <div class="pengaduan-card-footer">
                            <button class="pengaduan-btn w-100" onclick="openSurveyForm()">
                                Akses Formulir
                            </button>
                        </div>
                    </div>

                    <!-- Kartu 2: Pengaduan Layanan -->
                    <div class="pengaduan-card">
                        <h2>Pengaduan Layanan</h2>
                        <p>Saluran resmi untuk menangani pengaduan dan menyelesaikan ketidakpuasan dengan efektif.</p>
                        <ul class="pengaduan-features">
                            <li>Multiple channel pengaduan</li>
                            <li>Pencatatan dan pelacakan terstruktur</li>
                            <li>Investigasi akar penyebab</li>
                            <li>Tindakan korektif terukur</li>
                        </ul>
                        <div class="pengaduan-card-footer">
                            <button class="pengaduan-btn w-100" onclick="openPengaduanModal()">
                                Kirim Pengaduan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- from kepuasan -->
    <div class="modal fade" id="surveyModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Form Kepuasan Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="<?php echo e(route('kepuasan.store')); ?>" method="POST" id="kepuasanForm">
                    <?php echo csrf_field(); ?>

                    <div class="modal-body">
                        <!-- Nama -->
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <!-- Email dihapus sesuai permintaan -->

                        <!-- Jenis Layanan -->
                        <div class="mb-3">
                            <label class="form-label">Jenis Layanan</label>
                            <select name="jenis_layanan" class="form-select" required>
                                <option value="">-- Pilih Layanan --</option>
                                <option value="Praktikum">Praktikum</option>
                                <option value="Penelitian">Penelitian</option>
                                <option value="Peminjaman Alat">Peminjaman Alat</option>
                                <option value="Workshop">Workshop</option>
                            </select>
                        </div>

                        <!-- Kepuasan -->
                        <div class="mb-3">
                            <label class="form-label">Tingkat Kepuasan</label>
                            <select name="tingkat_kepuasan" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <option value="Sangat Puas">Sangat Puas</option>
                                <option value="Puas">Puas</option>
                                <option value="Cukup">Cukup</option>
                                <option value="Kurang Puas">Kurang Puas</option>
                            </select>
                        </div>

                        <!-- Saran -->
                        <div class="mb-3">
                            <label class="form-label">Saran & Masukan</label>
                            <textarea name="saran" class="form-control" rows="4" placeholder="Tulis saran Anda..."></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-success">
                            Kirim Survei
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- from pengaduan layanan -->
    <div class="modal fade" id="pengaduanModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Form Pengaduan Layanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="<?php echo e(route('pengaduan.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <!-- Email dihapus -->

                        <div class="mb-3">
                            <label class="form-label">Jenis Pengaduan</label>
                            <select name="layanan" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <option value="Pelayanan">Pelayanan</option>
                                <option value="Fasilitas">Fasilitas</option>
                                <option value="Petugas">Petugas</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Isi Pengaduan</label>
                            <textarea name="isi_pengaduan" class="form-control" rows="4" required></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            Kirim Pengaduan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

<?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\partials\evaluasi.blade.php ENDPATH**/ ?>