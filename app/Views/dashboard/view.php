<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HIMASI | Himpunan Mahasiswa Sistem Informasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .hero-section {
            background: linear-gradient(rgba(13, 110, 253, 0.8), rgba(13, 110, 253, 0.9)), url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;
            color: white;
            padding: 100px 0;
        }
        .card-hover:hover { transform: translateY(-5px); transition: 0.3s; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .pengurus-img { height: 250px; object-fit: cover; }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">
                <i class="bi bi-laptop me-2"></i>HIMASI
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="<?= base_url('/') ?>">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('profil') ?>">Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('kegiatan') ?>">Kegiatan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('aspirasi') ?>">Aspirasi</a></li>
                    <li class="nav-item ms-lg-3"><a class="btn btn-light text-primary fw-bold px-4" href="<?= base_url('login') ?>">Login Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Selamat Datang di Website Resmi HIMASI</h1>
            <p class="lead mb-4">Wadah kreasi, aspirasi, dan inovasi Mahasiswa Sistem Informasi.</p>
            <a href="#kegiatan" class="btn btn-warning btn-lg fw-bold px-5 rounded-pill">Lihat Kegiatan Terbaru</a>
        </div>
    </section>

    <section id="kegiatan" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Kegiatan Terbaru</h2>
                <div class="mx-auto bg-primary" style="height: 4px; width: 60px; border-radius: 2px;"></div>
            </div>
            
            <div class="row g-4">
                <?php if(!empty($kegiatan)): ?>
                    <?php foreach($kegiatan as $k): ?>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm card-hover">
                            <div class="card-body">
                                <span class="badge bg-primary mb-2"><?= esc($k['kategori']) ?></span>
                                <h5 class="card-title fw-bold"><?= esc($k['judul']) ?></h5>
                                <p class="text-muted small mb-3"><i class="bi bi-calendar-event me-1"></i> <?= date('d M Y', strtotime($k['tanggal_pelaksanaan'])) ?></p>
                                <p class="card-text text-secondary"><?= esc($k['deskripsi']) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center text-muted">Belum ada kegiatan yang dipublikasikan.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section id="pengurus" class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Struktur Pengurus</h2>
                <div class="mx-auto bg-primary" style="height: 4px; width: 60px; border-radius: 2px;"></div>
            </div>

            <div class="row g-4 justify-content-center">
                <?php if(!empty($pengurus)): ?>
                    <?php foreach($pengurus as $p): ?>
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-0 shadow-sm text-center card-hover h-100">
                            <img src="<?= base_url('uploads/'.$p['foto']) ?>" class="card-img-top pengurus-img" alt="Foto <?= esc($p['nama']) ?>">
                            <div class="card-body">
                                <h6 class="card-title fw-bold mb-1"><?= esc($p['nama']) ?></h6>
                                <p class="text-primary mb-1 small fw-bold"><?= esc($p['jabatan']) ?></p>
                                <span class="badge bg-light text-dark border">Divisi: <?= esc($p['divisi']) ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center text-muted">Data pengurus belum tersedia.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white text-center py-4 mt-auto">
        <div class="container">
            <p class="mb-0">&copy; <?= date('Y') ?> Himpunan Mahasiswa Sistem Informasi (HIMASI). All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>