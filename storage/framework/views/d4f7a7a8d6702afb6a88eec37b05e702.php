<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratorium Kesehatan - Fakultas Kesehatan</title>
    <link rel="icon" type="image/x-icon" href="<?php echo e(asset('images/unuja-logo.png')); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/lab.css', 'resources/js/app.js']); ?>
</head>

<body>
    <!-- HEADER & NAVIGASI -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#home">
                <div
                    style="width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">

                    <img src="<?php echo e(asset('images/unuja-logo.png')); ?>" alt="Logo Fakultas Kesehatan"
                        style="width: 45px; height: 45px; object-fit: contain;">
                </div>

                <span class="brand-text">Laboratorium Kesehatan</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#home">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#profil">Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#unit-laboratorium">Unit</a></li>
                    <li class="nav-item"><a class="nav-link" href="#sop">SOP</a></li>
                    <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="#berita">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="#evaluasi">evaluasi & pengaduan</a></li>
                    <li class="nav-item">
                        <a href="/login" class="btn btn-primary btn-sm ms-2">
                            <i class="fas fa-sign-in-alt"></i> Login Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HOME -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">Laboratorium Kesehatan Fakultas Kesehatan</h1>
                    <p class="hero-subtitle mb-4">Mendukung Pendidikan, Penelitian, dan Pengabdian Masyarakat Unggulan Tahun
                        2025</p>
                    <button type="button" class="btn btn-primary btn-lg shadow-sm font-weight-bold" data-bs-toggle="modal" data-bs-target="#modalCekStatus">
                        <i class="fas fa-search"></i> Cek Status Peminjaman
                    </button>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image">
                        <img src="images/background.jpg" alt="Laboratorium Kesehatan" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--sambutan kepalan dan sekilas lab -->
    <section class="section-padding">
        <div class="container">

            <h2 class="text-center mb-4">Profil Awal Laboratorium</h2>

            <!-- TAB MENU -->
            <ul class="nav nav-tabs justify-content-center mb-4" id="profilAwalTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="sambutan-tab" data-bs-toggle="tab" data-bs-target="#sambutan"
                        type="button">
                        Sambutan Kepala Laboratorium
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="sekilas-tab" data-bs-toggle="tab" data-bs-target="#sekilas"
                        type="button">
                        Sekilas Laboratorium
                    </button>
                </li>
            </ul>

            <!-- TAB CONTENT -->
            <div class="tab-content">

                <!-- SAMBUTAN -->
                <div class="tab-pane fade show active" id="sambutan">
                    <div class="card shadow-sm p-4">

                        <div class="welcome-section">
                            <img src="images/kepala.png" class="director-photo">

                            <div class="director-info">
                                <h3 class="director-name">Nurisa Pujianti,S.ST.,M.Keb</h3>
                                <p class="director-title">Kepala Laboratorium Kesehatan</p>

                                <p>
                                    Selamat datang di website Laboratorium Kesehatan Fakultas Ilmu Kesehatan.
                                    Laboratorium kami merupakan fasilitas penunjang akademik dan penelitian
                                    yang dilengkapi peralatan modern dan standar keamanan tinggi.
                                </p>

                                <p>
                                    Kami berkomitmen menyediakan lingkungan belajar yang aman, nyaman,
                                    dan berkualitas bagi mahasiswa, dosen, dan peneliti.
                                </p>

                                <p>
                                    Melalui website ini, kami berharap dapat memberikan kemudahan akses
                                    informasi mengenai jadwal, prosedur, dan layanan laboratorium.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- SEKILAS -->
                <div class="tab-pane fade" id="sekilas">
                    <div class="card shadow-sm p-4">

                        <p>
                            Laboratorium Kesehatan merupakan unit pendukung akademik yang berperan dalam
                            penyelenggaraan praktikum, penelitian, dan pengabdian kepada masyarakat.
                        </p>

                        <div class="lab-highlights">
                            <div class="highlight-card">
                                <h4><i class="fas fa-users"></i> Kapasitas</h4>
                                <p>Mampu menampung ±120 mahasiswa</p>
                            </div>

                            <div class="highlight-card">
                                <h4><i class="fas fa-microscope"></i> Peralatan</h4>
                                <p>Peralatan modern & terkalibrasi</p>
                            </div>

                            <div class="highlight-card">
                                <h4><i class="fas fa-shield-alt"></i> Standar</h4>
                                <p>Keamanan & SOP Laboratorium</p>
                            </div>

                            <div class="highlight-card">
                                <h4><i class="fas fa-clock"></i> Operasional</h4>
                                <p>Senin–Jumat, 08.00–17.00</p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- QUICK ACCESS -->
    <section class="quick-access py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">QUICK ACCESS</h2>
            <div class="row g-4 justify-content-center">
                <?php
                    $jadwalHome = \App\Models\Jadwal::first();
                    $jadwalUrl = ($jadwalHome && $jadwalHome->file_pdf) ? asset('storage/' . $jadwalHome->file_pdf) : '#';
                ?>
                <a href="<?php echo e($jadwalUrl); ?>" <?php if($jadwalUrl !== '#'): ?> target="_blank" <?php else: ?> onclick="alert('Jadwal belum diunggah oleh admin!'); return false;" <?php endif; ?> class="col-md-3 col-sm-6 text-decoration-none">
                    <div class="card quick-card h-100">
                        <div class="card-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Jadwal</h5>
                            <p class="card-text"><?php echo e($jadwalHome->deskripsi ?? 'Lihat jadwal praktikum'); ?></p>
                        </div>
                    </div>
                </a>
                
                <a href="#" data-bs-toggle="modal" data-bs-target="#bookingModal" class="col-md-3 col-sm-6 text-decoration-none">
                    <div class="card quick-card h-100 border-warning">
                        <div class="card-icon">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Peminjaman</h5>
                            <p class="card-text">Isi form peminjaman alat lab</p>
                        </div>
                    </div>
                </a>
                
                <a href="#sop" class="col-md-3 col-sm-6 text-decoration-none">
                    <div class="card quick-card h-100">
                        <div class="card-icon">
                            <i class="fas fa-file-contract"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">SOP Lab</h5>
                            <p class="card-text">Standar Operasional Prosedur laboratorium</p>
                        </div>
                    </div>
                </a>
                
                <a href="#kontak" class="col-md-3 col-sm-6 text-decoration-none">
                    <div class="card quick-card h-100">
                        <div class="card-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Kontak</h5>
                            <p class="card-text">Hubungi admin laboratorium</p>
                        </div>
                    </div>
                </a>


            </div>
        </div>
    </section>

    <?php echo $__env->make('partials.profil', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('partials.unit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('partials.sop', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('partials.galeri', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('partials.berita', ['beritas' => $beritas ?? collect()], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('partials.evaluasi', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('partials.kontak', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- Modal peminjaman -->
    <div class="modal fade" id="bookingModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Form Peminjaman Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="<?php echo e(route('peminjaman.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>

                    <div class="modal-body px-4 pt-4">
                        
                        <h6 class="fw-bold mb-3 text-primary border-bottom pb-2"><i class="fas fa-user me-2"></i> Identitas Peminjam</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold mb-1">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control bg-light" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold mb-1">NIM</label>
                                <input type="text" name="nim" class="form-control bg-light" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted small fw-bold mb-1">Nomor WhatsApp</label>
                                <input type="text" name="no_wa" class="form-control bg-light" placeholder="0812xxxxxx" required>
                                <small class="text-muted">Untuk notifikasi status persetujuan peminjaman.</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted small fw-bold mb-1">Program Studi</label>
                                <select id="selectProdi" name="prodi" class="form-select bg-light" required>
                                    <option value="" disabled selected>-- Pilih Prodi --</option>
                                    <option value="Kebidanan">Kebidanan</option>
                                    <option value="Keperawatan">Keperawatan</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted small fw-bold mb-1">Semester</label>
                                <input type="text" name="semester" class="form-control bg-light" required>
                            </div>
                        </div>

                        
                        <h6 class="fw-bold mb-3 text-primary border-bottom pb-2 mt-4"><i class="fas fa-calendar-alt me-2"></i> Detail Praktikum & Jadwal</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold mb-1">Mata Kuliah / Praktikum</label>
                                <select id="selectMataKuliah" name="mata_kuliah" class="form-select bg-light">
                                    <option value="" disabled selected>-- Pilih Prodi Dahulu --</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold mb-1">Dosen Pengampu</label>
                                <input type="text" name="dosen" class="form-control bg-light" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted small fw-bold mb-1">Tanggal Peminjaman</label>
                                <input type="date" id="modal_tanggal" name="tanggal" class="form-control bg-light" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted small fw-bold mb-1">Tenggat Waktu Kembali</label>
                                <input type="date" name="tenggat_waktu" class="form-control bg-light" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted small fw-bold mb-1">Ruangan Lab</label>
                                <select name="ruangan_id" class="form-select bg-light" required>
                                    <option value="" disabled selected>Pilih Ruangan</option>
                                    <?php $__currentLoopData = $ruangans->groupBy('kategori'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori => $groupRuangan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <optgroup label="<?php echo e($kategori ?: 'Tanpa Kategori'); ?>">
                                            <?php $__currentLoopData = $groupRuangan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($r->id); ?>"><?php echo e($r->nama_ruangan); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </optgroup>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                        <h6 class="fw-bold mb-3 text-primary border-bottom pb-2 mt-4"><i class="fas fa-shopping-cart me-2"></i> Keranjang Alat Lab</h6>
                        
                        <div class="row g-2 align-items-end mb-3 bg-light p-3 rounded">
                            <div class="col-md-7">
                                <label class="form-label text-sm">Pilih Barang</label>
                                <select id="modal_pilih_barang" class="form-select">
                                    <option value="">-- Pilih Barang --</option>
                                    <?php $__currentLoopData = $barangs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($b->id); ?>" data-nama="<?php echo e($b->nama_barang); ?>" data-stok="<?php echo e($b->stok_kelayakan); ?>">
                                            <?php echo e($b->nama_barang); ?> (Tersedia: <?php echo e($b->stok_kelayakan); ?>)
                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-sm">Jumlah</label>
                                <input type="number" id="modal_jumlah_barang" min="1" value="1" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <button type="button" id="modal_btn_tambah" class="btn btn-primary w-100 fw-bold">Tambah</button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered text-center align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Barang</th>
                                        <th>Jumlah</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="modal_keranjang_body">
                                    <tr id="modal_row_kosong">
                                        <td colspan="4" class="text-muted py-3">Keranjang masih kosong</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p id="modal_error_keranjang" class="text-danger d-none small">Keranjang tidak boleh kosong!</p>
                        <div id="modal_hidden_inputs"></div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="modal_btn_submit" class="btn btn-success">
                            Kirim Permintaan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- Jadwal Modal Diubah Menjadi Direct Link PDF -->

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            initPage();
            loadJadwalData();

            // Cek Session untuk Notifikasi
            <?php if(session('success')): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '<?php echo e(session('success')); ?>',
                    confirmButtonText: 'Tutup',
                    confirmButtonColor: '#28a745'
                });
            <?php endif; ?>

            <?php if(session('error')): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: '<?php echo e(session('error')); ?>',
                    confirmButtonText: 'Tutup',
                    confirmButtonColor: '#dc3545'
                });
            <?php endif; ?>

            <?php if($errors->any()): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal!',
                    text: 'Pastikan semua isian (Nama, NIM, Kontak, Tanggal, dll) sudah benar dan lengkap.',
                    confirmButtonText: 'Tutup',
                    confirmButtonColor: '#dc3545'
                });
            <?php endif; ?>
        });

        function initPage() {
            const yearEl = document.getElementById('currentYear');
            if (yearEl) {
                yearEl.textContent = new Date().getFullYear();
            }

            window.addEventListener('scroll', function() {
                const navbar = document.querySelector('.navbar');
                if (!navbar) return;

                if (window.scrollY > 100) {
                    navbar.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
                    navbar.style.padding = '0.5rem 0';
                } else {
                    navbar.style.boxShadow = 'none';
                    navbar.style.padding = '1rem 0';
                }
            });
        }

        // ================= JADWAL =================
        const jadwalData = [{
                hari: 'Senin',
                waktu: '08.00-10.00',
                matkul: 'Anatomi',
                lab: 'Lab Kesehatan',
                status: 'Terisi'
            },
            {
                hari: 'Senin',
                waktu: '10.00-12.00',
                matkul: 'Fisiologi',
                lab: 'Lab Kesehatan',
                status: 'Terisi'
            },
            {
                hari: 'Senin',
                waktu: '13.00-15.00',
                matkul: 'Biokimia',
                lab: 'Lab OSCE',
                status: 'Terisi'
            },
            {
                hari: 'Selasa',
                waktu: '08.00-12.00',
                matkul: 'Mikrobiologi',
                lab: 'Lab Kesehatan',
                status: 'Terisi'
            },
            {
                hari: 'Selasa',
                waktu: '13.00-17.00',
                matkul: 'Parasitologi',
                lab: 'Lab Kesehatan',
                status: 'Terisi'
            },
            {
                hari: 'Rabu',
                waktu: '08.00-12.00',
                matkul: 'Farmakologi',
                lab: 'Lab Simulasi',
                status: 'Terisi'
            },
            {
                hari: 'Rabu',
                waktu: '13.00-15.00',
                matkul: 'Kesehatan Masyarakat',
                lab: 'Lab OSCE',
                status: 'Kosong'
            },
            {
                hari: 'Kamis',
                waktu: '08.00-12.00',
                matkul: 'Patologi',
                lab: 'Lab Kesehatan',
                status: 'Terisi'
            },
            {
                hari: 'Kamis',
                waktu: '13.00-17.00',
                matkul: 'Kimia Klinik',
                lab: 'Lab Kesehatan',
                status: 'Kosong'
            },
            {
                hari: 'Jumat',
                waktu: '08.00-12.00',
                matkul: 'Imunologi',
                lab: 'Lab Simulasi',
                status: 'Terisi'
            }
        ];

        function loadJadwalData() {
            const table = document.getElementById('jadwalTable');
            if (!table) return;

            table.innerHTML = '';
            jadwalData.forEach(item => {
                const row = document.createElement('tr');
                row.innerHTML = `
                <td>${item.hari}</td>
                <td>${item.waktu}</td>
                <td>${item.matkul}</td>
                <td>${item.lab}</td>
                <td>
                    <span class="badge ${item.status === 'Terisi' ? 'bg-warning' : 'bg-success'}">
                        ${item.status}
                    </span>
                </td>
            `;
                table.appendChild(row);
            });
        }

        // ================= MENU =================
        function showMenuContent(content) {
            if (content === 'sop') {
                const sop = document.getElementById('sop');
                if (sop) {
                    window.scrollTo({
                        top: sop.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            } else if (content === 'jadwal') {
                new bootstrap.Modal(document.getElementById('jadwalModal')).show();
            }
        }

        // ================= MODAL =================

        function openSurveyForm() {
            new bootstrap.Modal(document.getElementById('surveyModal')).show();
        }

        function openPengaduanModal() {
            new bootstrap.Modal(document.getElementById('pengaduanModal')).show();
        }

        function openEvaluasiModal() {
            new bootstrap.Modal(document.getElementById('evaluasiModal')).show();
        }

        function openAuditModal() {
            new bootstrap.Modal(document.getElementById('auditModal')).show();
        }

        // ================= MODAL PEMINJAMAN (CART LOGIC) =================
        const modalTanggal = document.getElementById('modal_tanggal');

        // Filter Ruangan berdasarkan Prodi
        const selectProdi = document.getElementById('selectProdi');
        const selectRuangan = document.querySelector('select[name="ruangan_id"]');
        if (selectProdi && selectRuangan) {
            selectProdi.addEventListener('change', function() {
                const prodi = this.value.toLowerCase();
                const optgroups = selectRuangan.querySelectorAll('optgroup');
                
                selectRuangan.value = ''; // Reset pilihan ruangan
                
                optgroups.forEach(optgroup => {
                    const kategori = optgroup.getAttribute('label').toLowerCase();
                    
                    // Definisikan kata kunci pencarian kategori ruangan per prodi
                    const keywords = {
                        'kebidanan': ['kebidanan'],
                        'keperawatan': ['keperawatan', 'osce'] // Prodi Keperawatan akan membuka ruangan OSCE & Keperawatan
                    };
                    
                    const prodiKeywords = keywords[prodi] || [prodi];
                    const isMatch = prodiKeywords.some(keyword => kategori.includes(keyword));

                    if (isMatch || kategori === 'tanpa kategori') {
                        optgroup.style.display = '';
                    } else {
                        optgroup.style.display = 'none';
                    }
                });
            });
        }

        let modalKeranjang = [];
        const btnTambah = document.getElementById('modal_btn_tambah');
        const selectBarang = document.getElementById('modal_pilih_barang');
        const inputJumlah = document.getElementById('modal_jumlah_barang');
        const tbodyKeranjang = document.getElementById('modal_keranjang_body');
        const rowKosong = document.getElementById('modal_row_kosong');
        const hiddenInputs = document.getElementById('modal_hidden_inputs');
        const errorKeranjang = document.getElementById('modal_error_keranjang');
        const formPeminjaman = document.querySelector('#bookingModal form');

        if(btnTambah) {
            btnTambah.addEventListener('click', function() {
                const barangId = selectBarang.value;
                const jumlah = parseInt(inputJumlah.value);
                
                if (!barangId) return alert('Silakan pilih barang terlebih dahulu!');
                if (!jumlah || jumlah < 1) return alert('Jumlah minimal 1!');

                const opsiTerpilih = selectBarang.options[selectBarang.selectedIndex];
                const stok = parseInt(opsiTerpilih.getAttribute('data-stok'));
                const namaBarang = opsiTerpilih.getAttribute('data-nama');

                if (jumlah > stok) return alert('Jumlah melebihi stok yang tersedia (' + stok + ')!');

                const indexAda = modalKeranjang.findIndex(item => item.id === barangId);
                if (indexAda !== -1) {
                    const jumlahBaru = modalKeranjang[indexAda].jumlah + jumlah;
                    if (jumlahBaru > stok) return alert('Total barang di keranjang melebihi stok (' + stok + ')!');
                    modalKeranjang[indexAda].jumlah = jumlahBaru;
                } else {
                    modalKeranjang.push({ id: barangId, nama: namaBarang, jumlah: jumlah });
                }

                selectBarang.value = '';
                inputJumlah.value = '1';
                renderModalKeranjang();
            });
        }

        window.hapusBarangModal = function(id) {
            modalKeranjang = modalKeranjang.filter(item => item.id !== id);
            renderModalKeranjang();
        }

        function renderModalKeranjang() {
            tbodyKeranjang.innerHTML = '';
            hiddenInputs.innerHTML = '';
            errorKeranjang.classList.add('d-none');

            if (modalKeranjang.length === 0) {
                tbodyKeranjang.appendChild(rowKosong);
                return;
            }

            modalKeranjang.forEach((item, index) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${index + 1}</td>
                    <td class="text-start fw-semibold">${item.nama}</td>
                    <td><span class="badge bg-info text-dark px-2 py-1">${item.jumlah}</span></td>
                    <td>
                        <button type="button" onclick="hapusBarangModal('${item.id}')" class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                `;
                tbodyKeranjang.appendChild(tr);

                hiddenInputs.innerHTML += `
                    <input type="hidden" name="barang_id[]" value="${item.id}">
                    <input type="hidden" name="jumlah[]" value="${item.jumlah}">
                `;
            });
        }

        if(formPeminjaman) {
            formPeminjaman.addEventListener('submit', function(e) {
                if (modalKeranjang.length === 0) {
                    e.preventDefault();
                    errorKeranjang.classList.remove('d-none');
                }
            });
        }

    </script>

    

    <!-- MODAL CEK STATUS PEMINJAMAN -->
    <div class="modal fade" id="modalCekStatus" tabindex="-1" aria-labelledby="modalCekStatusLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold" id="modalCekStatusLabel"><i class="fas fa-search"></i> Cek Status Peminjaman</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?php echo e(route('peminjaman.cek_status')); ?>" method="POST" class="mb-4">
                        <?php echo csrf_field(); ?>
                        <div class="input-group">
                            <input type="text" name="keyword" class="form-control" placeholder="Masukkan NIM atau No. WA Anda..." required value="<?php echo e(session('cek_status_keyword')); ?>">
                            <button class="btn btn-primary" type="submit">Cari Data</button>
                        </div>
                    </form>

                    <?php if(session('cek_status_result')): ?>
                        <?php $data_status = session('cek_status_data'); ?>
                        <?php if($data_status && count($data_status) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped text-sm">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Barang</th>
                                            <th>Jml</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $data_status; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status_item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td><?php echo e(\Carbon\Carbon::parse($status_item->created_at)->format('d/m/Y')); ?></td>
                                                <td><?php echo e($status_item->nama_barang); ?></td>
                                                <td><?php echo e($status_item->jumlah); ?></td>
                                                <td>
                                                    <?php if($status_item->status == 'pending'): ?>
                                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                                    <?php elseif($status_item->status == 'approved'): ?>
                                                        <span class="badge bg-success">Disetujui</span>
                                                    <?php elseif($status_item->status == 'rejected'): ?>
                                                        <span class="badge bg-danger">Ditolak</span>
                                                    <?php elseif($status_item->status == 'returned'): ?>
                                                        <span class="badge bg-info text-dark">Dikembalikan</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-danger text-center">
                                Data peminjaman tidak ditemukan untuk NIM / No. WA tersebut.
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if(session('cek_status_result')): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                var myModal = new bootstrap.Modal(document.getElementById('modalCekStatus'));
                myModal.show();
            });
        </script>
    <?php endif; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectProdi = document.getElementById('selectProdi');
            const selectMataKuliah = document.getElementById('selectMataKuliah');

            const mataKuliahData = {
                'Keperawatan': [
                    'Keselamatan pasien dan keselamatan kesehatan kerja',
                    'Keperawatan akupuntur',
                    'Keperawatan anak dan sakit akut',
                    'Proses keperawatan dan berfikir kritis',
                    'Keperawatan gawat darurat',
                    'Keperawatan terapi bekam',
                    'Keperawatan maternitas sistem reproduksi',
                    'Psikososial dan budaya dalam keperawatan',
                    'Keperawatan herbal',
                    'Keterampilan dasar keperawatan',
                    'Keperawatan kesehatan jiwa dan psikososial'
                ],
                'Kebidanan': [
                    'Keterampilan dasar klinik kebidanan',
                    'Praktik kebidanan dasar',
                    'Kegawat daruratan maternal neonatal dan basic life suport',
                    'Kebidanan komplementer akupuntur',
                    'Obstetri dan ginekologi'
                ]
            };

            if (selectProdi && selectMataKuliah) {
                selectProdi.addEventListener('change', function() {
                    const prodi = this.value;
                    const mkList = mataKuliahData[prodi] || [];

                    // Kosongkan opsi sebelumnya
                    selectMataKuliah.innerHTML = '<option value="" disabled selected>-- Pilih Mata Kuliah --</option>';

                    // Tambahkan opsi baru
                    mkList.forEach(function(mk) {
                        const option = document.createElement('option');
                        option.value = mk;
                        option.textContent = mk;
                        selectMataKuliah.appendChild(option);
                    });
                });
            }
        });
    </script>
</body>

</html>
<?php /**PATH C:\laragon\www\lab-peminjaman\resources\views/lab/home.blade.php ENDPATH**/ ?>