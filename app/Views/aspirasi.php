<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wadah Aspirasi - HIMASI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3 sticky-top">
        <div class="container px-4">
            <a class="navbar-brand fw-bold d-flex align-items-center text-primary" href="<?= base_url('/') ?>" style="color: #3b629b !important;">
                <div class="me-2 d-flex align-items-center justify-content-center text-white rounded-circle" style="width: 32px; height: 32px; background-color: #3b629b;">
                    <span style="font-size: 11px; transform: translateY(-1px);">▲</span>
                </div>
                HIMASI
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav gap-3">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-secondary" href="<?= base_url('/') ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-secondary" href="<?= base_url('profil') ?>">Profil & Struktur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-secondary" href="<?= base_url('kegiatan') ?>">Blog & Kegiatan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-secondary" href="<?= base_url('download') ?>">Download Center</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold" href="<?= base_url('aspirasi') ?>" style="color: #3b629b;">Wadah Aspirasi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="py-5 bg-white">
        <div class="container px-4">
            <div class="row align-items-center g-5 mx-auto" style="max-width: 1000px;">
                
                <div class="col-lg-6">
                    <span class="badge mb-4 text-uppercase tracking-wider" 
                          style="background-color: #e8f0fe; color: #3b629b; padding: 8px 16px; font-size: 0.75rem; font-weight: 700; letter-spacing: 1px;">
                        Aspirasi Mahasiswa
                    </span>
                    
                    <h1 class="display-5 mb-4 fw-bold text-dark" style="line-height: 1.2;">
                        Suaramu,<br>
                        <span style="color: #3b629b;">Perubahan Kita</span>
                    </h1>
                    
                    <p class="text-secondary mb-4" style="font-size: 1.05rem; line-height: 1.7;">
                        Setiap gagasan adalah langkah menuju transformasi. Bagikan aspirasi, keluhan, atau ide brilianmu untuk membangun lingkungan Sistem Informasi yang lebih baik.
                    </p>
                </div>
                
                <div class="col-lg-6 text-center">
                    <div class="position-relative d-inline-block">
                        <img src="https://images.unsplash.com/photo-1531403009284-440f080d1e12?q=80&w=600&auto=format&fit=crop" 
                             class="img-fluid rounded-4 shadow-sm" 
                             alt="Kolaborasi Aspirasi" 
                             style="max-height: 380px; object-fit: cover;">
                        
                        <div class="p-3 shadow text-start position-absolute bottom-0 start-0 m-3 m-sm-4 rounded-3" 
                             style="max-width: 280px; background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(8px); border-left: 4px solid #3b629b;">
                            <div class="d-flex align-items-center mb-1">
                                <span class="me-2 text-primary">🤝</span>
                                <small class="fw-bold text-uppercase tracking-wider font-monospace" style="color: #3b629b; font-size: 0.75rem; letter-spacing: 1px;">
                                    KOLABORASI AKTIF
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container px-4">
            
            <div class="mx-auto" style="max-width: 600px;">
                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 p-3 mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card border border-light-subtle shadow-sm p-4 p-md-5 bg-white rounded-4 mx-auto" style="max-width: 600px;">
                <form action="<?= base_url('aspirasi/kirim') ?>" method="POST">
                    <?= csrf_field(); ?>

                    <div class="mb-4">
                        <label class="form-label font-monospace text-uppercase fw-bold text-secondary" style="font-size: 0.7rem; letter-spacing: 1px;">
                            Nama Lengkap
                        </label>
                        <input type="text" class="form-control py-2.5 shadow-none border-light-subtle" name="nama" placeholder="Masukkan nama Anda" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label font-monospace text-uppercase fw-bold text-secondary" style="font-size: 0.7rem; letter-spacing: 1px;">
                            NPM
                        </label>
                        <input type="text" class="form-control py-2.5 shadow-none border-light-subtle" name="npm" placeholder="Contoh: D1A24..." required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label font-monospace text-uppercase fw-bold text-secondary" style="font-size: 0.7rem; letter-spacing: 1px;">
                            Departemen / Angkatan
                        </label>
                        <select class="form-select py-2.5 shadow-none border-light-subtle text-secondary" name="departemen" required>
                            <option value="" disabled selected>Pilih Departemen</option>
                            <option value="Sistem Informasi 2023">Sistem Informasi 2023</option>
                            <option value="Sistem Informasi 2024">Sistem Informasi 2024</option>
                            <option value="Sistem Informasi 2025">Sistem Informasi 2025</option>
                            <option value="Sistem Informasi 2026">Sistem Informasi 2026</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label font-monospace text-uppercase fw-bold text-secondary" style="font-size: 0.7rem; letter-spacing: 1px;">
                            Subjek Aspirasi
                        </label>
                        <input type="text" class="form-control py-2.5 shadow-none border-light-subtle" name="subjek" placeholder="Topik utama aspirasi Anda" required>
                    </div>

                    <div class="mb-5">
                        <label class="form-label font-monospace text-uppercase fw-bold text-secondary" style="font-size: 0.7rem; letter-spacing: 1px;">
                            Pesan Aspirasi
                        </label>
                        <textarea class="form-control py-2.5 shadow-none border-light-subtle" name="pesan" rows="5" placeholder="Tuliskan detail aspirasi Anda di sini..." required></textarea>
                    </div>

                    <button type="submit" class="btn text-white w-100 fw-bold py-3 rounded-3 d-flex justify-content-center align-items-center gap-2 shadow-sm" style="background-color: #ef4444; font-size: 1.05rem;">
                        Kirim Aspirasi <i class="bi bi-send ms-1"></i>
                    </button>
                </form>
            </div>

        </div>
    </section>

    <footer class="py-5" style="background-color: #e5e7eb;">
        <div class="container px-4">
            <div class="mx-auto" style="max-width: 650px;">
                
                <h3 class="fw-bold mb-3" style="color: #3b629b; font-size: 1.6rem; font-weight: 900;">
                    HIMASI
                </h3>
                
                <p class="text-secondary mb-4" style="font-size: 0.95rem; line-height: 1.6; color: #4b5563 !important;">
                    Himpunan Mahasiswa Sistem Informasi Universitas Subang. Menjalankan fungsi sebagai wadah pengembangan diri dan aspirasi.
                </p>

                <div class="d-flex gap-3 mb-4" style="color: #3b629b; font-size: 1.2rem;">
                    <a href="#" class="text-decoration-none" style="color: #3b629b;"><i class="bi bi-share"></i></a>
                    <a href="#" class="text-decoration-none" style="color: #3b629b;"><i class="bi bi-envelope"></i></a>
                    <a href="#" class="text-decoration-none" style="color: #3b629b;"><i class="bi bi-geo-alt"></i></a>
                </div>

                <div class="row g-4 mb-5">
                    <div class="col-6">
                        <h6 class="fw-bold mb-3" style="color: #3b629b; font-size: 0.95rem;">
                            Tautan Cepat
                        </h6>
                        <ul class="list-unstyled d-flex flex-column gap-2 font-monospace text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                            <li><a href="#" class="text-decoration-none text-secondary">Tentang Kami</a></li>
                            <li><a href="#" class="text-decoration-none text-secondary">Kontak</a></li>
                        </ul>
                    </div>
                    
                    <div class="col-6">
                        <h6 class="fw-bold mb-3" style="color: #3b629b; font-size: 0.95rem;">
                            Legal
                        </h6>
                        <ul class="list-unstyled d-flex flex-column gap-2 font-monospace text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                            <li><a href="#" class="text-decoration-none text-secondary">Kebijakan Privasi</a></li>
                            <li><a href="#" class="text-decoration-none text-secondary">Media Sosial</a></li>
                        </ul>
                    </div>
                </div>

                <div class="pt-3 font-monospace text-secondary" style="font-size: 0.8rem; line-height: 1.5; border-top: 1px solid rgba(0,0,0,0.1);">
                    © 2026 HIMASI. Built for Information Systems Excellence.
                </div>

            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>