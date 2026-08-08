<!-- SOP -->
<section class="section-padding" id="sop">
    <div class="container">

        <h2 class="text-center mb-4">Dokumen & Panduan Laboratorium</h2>

        <!-- TAB MENU -->
        <ul class="nav nav-tabs justify-content-center mb-4" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-sop" type="button">
                    SOP
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-tata-tertib" type="button">
                    Tata Tertib
                </button>
            </li>
        </ul>

        <!-- TAB CONTENT -->
        <div class="tab-content">

            <!-- ================= SOP ================= -->
            <div class="tab-pane fade show active" id="tab-sop">
                <section class="documents-section">
                    <h2 class="section-title">
                        <i class="fas fa-clipboard-check"></i> Standar Operasional Prosedur (SOP)
                    </h2>

                    <!-- GRID -->
                    <div class="sop-grid">

                        <!-- CARD 1 -->
                        <div class="sop-card">
                            <div class="sop-header">
                                <div class="sop-icon">
                                    <i class="fas fa-cogs"></i>
                                </div>
                                <div>
                                    <h3>SOP Penggunaan Lab Kesehatan</h3>
                                    <p>No. Dok: SOP-LAB-27</p>
                                </div>
                            </div>

                            <div class="sop-content">
                                <p>Pedoman penggunaan laboratorium untuk kegiatan praktikum dan penelitian.</p>
                                <ul class="sop-details">
                                    <li>Koordinasi jadwal dengan laboran sebelum praktikum</li>
                                    <li>Wajib hadir 15 menit sebelum kegiatan</li>
                                    <li>Menggunakan APD lengkap (jas lab, masker, sarung tangan)</li>
                                    <li>Mengisi logbook penggunaan laboratorium</li>
                                    <li>Membersihkan dan mengembalikan alat setelah digunakan</li>
                                </ul>

                                <a href="<?php echo e(asset('storage/sop/27. SOP Penggunaan Laboratorium Kesehatan.pdf')); ?>"
                                    class="download-btn" download>
                                    <i class="fas fa-file-pdf"></i> Download PDF
                                </a>
                            </div>
                        </div>

                        <!-- CARD 2 -->
                        <div class="sop-card">
                            <div class="sop-header">
                                <div class="sop-icon">
                                    <i class="fas fa-vial"></i>
                                </div>
                                <div>
                                    <h3>SOP keterampilan</h3>
                                    <p>No. Dok: SOP-LAB-002</p>
                                </div>
                            </div>

                            <div class="sop-content">
                                <p>Pedoman pelaksanaan praktikum keterampilan bagi mahasiswa di laboratorium.</p>
                                <ul class="sop-details">
                                    <li>Koordinasi jadwal dan materi dengan laboran</li>
                                    <li>Hadir tepat waktu dan menggunakan APD</li>
                                    <li>Melakukan praktik sesuai prosedur keterampilan</li>
                                    <li>Mengikuti arahan dan supervisi dosen/laboran</li>
                                    <li>Mencatat hasil dan mengikuti evaluasi keterampilan</li>
                                </ul>
                                <a href="<?php echo e(asset('storage/sop/43. Klausul 8.3 SPO Keterampilan Klinis Laboratorium Kesehatan.pdf')); ?>" class="download-btn" download>
                                    <i class="fas fa-file-pdf"></i> Download PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- K3 Removed -->

            <!-- ================= TATA TERTIB ================= -->
            <div class="tab-pane fade" id="tab-tata-tertib">
                <section class="documents-section">
                    <h2 class="section-title">
                        <i class="fas fa-clipboard-list"></i> Tata Tertib Pengguna Laboratorium
                    </h2>

                    <div class="rules-section">
                        <p>Setiap pengguna laboratorium wajib mematuhi tata tertib berikut:</p>

                        <ul class="rules-list">
                            <li>Wajib menggunakan jas lab dan sepatu tertutup selama berada di laboratorium</li>
                            <li>Dilarang makan, minum, atau merokok di dalam laboratorium</li>
                            <li>Wajib melapor kepada petugas lab sebelum menggunakan alat</li>
                            <li>Dilarang bekerja sendirian di laboratorium setelah jam kerja</li>
                            <li>Wajib mencatat penggunaan alat dalam log book yang tersedia</li>
                            <li>Bertanggung jawab atas kebersihan area kerja yang digunakan</li>
                            <li>Wajib melaporkan kecelakaan atau kerusakan alat segera kepada petugas</li>
                            <li>Dilarang membawa keluar alat atau bahan tanpa izin tertulis</li>
                            <li>Wajib mengikuti prosedur keselamatan yang telah ditetapkan</li>
                            <li>Berkewajiban mengganti alat yang rusak akibat kelalaian</li>
                        </ul>

                        <div style="margin-top: 30px; padding: 20px; background-color: #f0f7ff; border-radius: 10px;">
                            <p style="margin: 0; font-weight: 600; color: #0d47a1;">
                                <i class="fas fa-exclamation-circle"></i>
                                Pelanggaran terhadap tata tertib dapat dikenai sanksi mulai dari teguran lisan
                                hingga larangan menggunakan laboratorium.
                            </p>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Formulir & ISO Removed -->

        </div>
    </div>
</section>
<?php /**PATH C:\laragon\www\lab-peminjaman\resources\views/partials/sop.blade.php ENDPATH**/ ?>