<!-- UNIT -->
<section id="unit-laboratorium" class="section-padding-sm">
    <div class="container">

        <h2 class="text-center mb-4">Unit Laboratorium</h2>

        <!-- TAB MENU -->
        <ul class="nav nav-tabs justify-content-center mb-4" role="tablist">

            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-unit" type="button">
                    Unit Laboratorium
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-layanan" type="button">
                    Layanan Laboratorium
                </button>
            </li>
        </ul>

        <!-- TAB CONTENT -->
        <div class="tab-content">

            <!-- ================= UNIT LAB ================= -->
            <div class="tab-pane fade show active" id="tab-unit">
                <div class="card shadow-sm p-4">

                    <div class="lab-grid">

                        <!-- Lab Kesehatan -->
                        <div class="lab-card">
                            <img src="images/Kesehatan.jpeg" class="lab-image">
                            <div class="lab-content">
                                <h3><i class="fas fa-heartbeat"></i> Laboratorium Kesehatan</h3>
                                <p>Laboratorium utama untuk praktikum dan penelitian bidang kesehatan.</p>

                                <ul class="lab-features">
                                    <li>Kapasitas 40 mahasiswa</li>
                                    <li>Spektrofotometer, Sentrifus, Autoklaf</li>
                                    <li>Biosafety Cabinet, Fume Hood</li>
                                </ul>

                                <div class="lab-status status-available">
                                    Tersedia
                                </div>
                            </div>
                        </div>

                        <!-- Lab OSCE -->
                        <div class="lab-card">
                            <img src="images/Osce.jpeg" class="lab-image">
                            <div class="lab-content">
                                <h3><i class="fas fa-user-md"></i> Laboratorium OSCE</h3>
                                <p>Penilaian keterampilan klinis mahasiswa.</p>

                                <ul class="lab-features">
                                    <li>10 station OSCE</li>
                                    <li>Manekin simulasi</li>
                                    <li>Ruang observasi</li>
                                </ul>

                                <div class="lab-status status-available">
                                    Tersedia
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <!-- ================= LAYANAN LAB ================= -->
            <div class="tab-pane fade" id="tab-layanan">
                <div class="card shadow-sm p-4">

                    <h3 class="mb-4">
                        <i class="fas fa-handshake"></i> Layanan Laboratorium
                    </h3>

                    <div class="services-grid">

                        <!-- Layanan Praktikum -->
                        <div class="service-card">
                            <div class="service-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h4>Layanan Praktikum Mahasiswa</h4>
                            <p>Fasilitas lengkap untuk kegiatan praktikum mahasiswa program studi kesehatan.</p>

                            <ul class="service-features">
                                <li>Sesi praktikum terjadwal</li>
                                <li>Pendampingan oleh asisten lab</li>
                                <li>Ketersediaan alat dan bahan</li>
                                <li>Evaluasi & remedial praktikum</li>
                            </ul>

                            <p class="text-primary fw-semibold mt-3">
                                <i class="fas fa-calendar-alt"></i>
                                Senin–Jumat, 08.00–17.00
                            </p>
                        </div>

                        <!-- Layanan Penelitian -->
                        <div class="service-card">
                            <div class="service-icon">
                                <i class="fas fa-microscope"></i>
                            </div>
                            <h4>Layanan Penelitian</h4>
                            <p>Fasilitas penelitian dosen dan mahasiswa.</p>

                            <ul class="service-features">
                                <li>Akses peralatan khusus</li>
                                <li>Konsultasi metodologi</li>
                                <li>Analisis data laboratorium</li>
                            </ul>

                            <p class="text-primary fw-semibold mt-3">
                                <i class="fas fa-clipboard-check"></i>
                                Perlu pengajuan proposal
                            </p>
                        </div>

                        <!-- Pengabdian -->
                        <div class="service-card">
                            <div class="service-icon">
                                <i class="fas fa-hands-helping"></i>
                            </div>
                            <h4>Pengabdian Masyarakat</h4>
                            <p>Layanan laboratorium untuk kegiatan pengabdian kepada masyarakat.</p>

                            <ul class="service-features">
                                <li>Pemeriksaan kesehatan</li>
                                <li>Workshop masyarakat</li>
                                <li>Pengujian sampel</li>
                            </ul>

                            <p class="text-primary fw-semibold mt-3">
                                <i class="fas fa-users"></i>
                                Terbuka dengan perjanjian
                            </p>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\partials\unit.blade.php ENDPATH**/ ?>