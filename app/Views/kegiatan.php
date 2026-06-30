<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi & Wawasan - HIMASI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .text-primary-custom { color: #3b629b !important; }
        .bg-primary-custom { background-color: #3b629b !important; }
        .card-kegiatan { transition: transform 0.2s; border: 1px solid #e2e8f0; }
        .card-kegiatan:hover { transform: translateY(-3px); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3 sticky-top">
        <div class="container px-4">
            <a class="navbar-brand fw-bold d-flex align-items-center text-primary-custom" href="<?= base_url('/') ?>">
                <div class="me-2 d-flex align-items-center justify-content-center text-white rounded-circle bg-primary-custom" style="width: 32px; height: 32px;">
                    <span style="font-size: 11px; transform: translateY(-1px);">▲</span>
                </div>
                HIMASI
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav gap-3">
                    <li class="nav-item"><a class="nav-link fw-semibold text-secondary" href="<?= base_url('/') ?>">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold text-secondary" href="<?= base_url('profil') ?>">Profil & Struktur</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold text-primary-custom" href="<?= base_url('kegiatan') ?>">Blog & Kegiatan</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold text-secondary" href="<?= base_url('download') ?>">Download Center</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold text-secondary" href="<?= base_url('aspirasi') ?>">Wadah Aspirasi</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="pt-5 pb-4 bg-white mb-4">
        <div class="container px-4">
            <div class="mx-auto" style="max-width: 800px;">
                
                <div class="mb-4">
                    <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary px-4 py-2 rounded-pill fw-semibold shadow-sm" style="font-size: 0.95rem;">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Halaman Utama
                    </a>
                </div>

                <div class="mb-3">
                    <span class="badge text-uppercase tracking-wider rounded-pill" style="background-color: #e8f0fe; color: #3b629b; padding: 6px 16px; font-size: 0.75rem; font-weight: 700; letter-spacing: 1px;">BLOG</span>
                </div>
                <h1 class="fw-bold mb-3 text-dark" style="font-size: 2.2rem;">Informasi & Wawasan</h1>
                <p class="text-secondary mb-0" style="font-size: 1.05rem; line-height: 1.7;">Pusat dokumentasi kegiatan dan pusat informasi agenda mendatang dari Himpunan Mahasiswa Sistem Informasi.</p>
            </div>
        </div>
    </section>

    <?php 
    $hari_ini = date('Y-m-d');
    $agenda_mendatang = [];
    $kegiatan_lampau = [];

    if (!empty($kegiatan)) {
        foreach ($kegiatan as $k) {
            $tgl = isset($k['tanggal_pelaksanaan']) ? $k['tanggal_pelaksanaan'] : ($k['tanggal'] ?? $hari_ini);
            
            if ($tgl >= $hari_ini) {
                $agenda_mendatang[] = $k;
            } else {
                $kegiatan_lampau[] = $k;
            }
        }
    }
    ?>

    <main class="container px-4 flex-grow-1 mb-5" style="max-width: 840px;">
        <div class="mb-5">
            <h4 class="fw-bold mb-4 d-flex align-items-center text-dark">
                <i class="bi bi-calendar-event text-primary-custom me-2"></i> Agenda Kegiatan Berikutnya
            </h4>
            
            <div class="row g-3">
                <?php if (!empty($agenda_mendatang)): ?>
                    <?php foreach ($agenda_mendatang as $row): ?>
                        <?php $tgl_row = $row['tanggal_pelaksanaan'] ?? ($row['tanggal'] ?? date('Y-m-d')); ?>
                        <div class="col-12">
                            <div class="card card-kegiatan rounded-3 p-4 bg-white">
                                <span class="badge bg-primary-custom mb-2 align-self-start text-uppercase" style="font-size: 0.75rem; font-weight: 600; padding: 6px 12px;"><?= esc($row['kategori']) ?></span>
                                <h5 class="fw-bold mb-2 text-dark"><?= esc($row['judul']) ?></h5>
                                <p class="text-muted small mb-2"><i class="bi bi-calendar3 me-1"></i> Pelaksanaan: <?= date('d M Y', strtotime($tgl_row)) ?></p>
                                <p class="text-secondary mb-0 small"><?= esc($row['deskripsi']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <p class="text-secondary bg-white p-3 border rounded text-center">Belum ada agenda terdekat yang direncanakan.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <h4 class="fw-bold mb-4 d-flex align-items-center text-dark">
                <i class="bi bi-clock-history text-primary-custom me-2"></i> Kegiatan yang Sudah Berjalan
            </h4>
            
            <div class="row g-3">
                <?php if (!empty($kegiatan_lampau)): ?>
                    <?php foreach ($kegiatan_lampau as $row): ?>
                        <?php $tgl_row = $row['tanggal_pelaksanaan'] ?? ($row['tanggal'] ?? date('Y-m-d')); ?>
                        <div class="col-12">
                            <div class="card card-kegiatan rounded-3 p-4 bg-white">
                                <span class="badge bg-secondary mb-2 align-self-start text-uppercase" style="font-size: 0.75rem; font-weight: 600; padding: 6px 12px;"><?= esc($row['kategori']) ?></span>
                                <h5 class="fw-bold mb-2 text-dark"><?= esc($row['judul']) ?></h5>
                                <p class="text-muted small mb-2"><i class="bi bi-check-circle-fill text-success me-1"></i> Selesai pada: <?= date('d M Y', strtotime($tgl_row)) ?></p>
                                <p class="text-secondary mb-0 small"><?= esc($row['deskripsi']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <p class="text-secondary bg-white p-3 border rounded text-center">Belum ada riwayat dokumentasi kegiatan.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer class="py-5 border-top" style="background-color: #eef2f6;">
        <div class="container px-4">
            <div class="row gy-4" style="max-width: 800px; margin: 0 auto;">
                <div class="col-lg-6">
                    <h4 class="fw-bold text-primary-custom mb-3">HIMASI</h4>
                    <p class="text-secondary small mb-4" style="line-height: 1.6;">Himpunan Mahasiswa Sistem Informasi Universitas Subang. Menjalankan fungsi sebagai wadah pengembangan diri dan aspirasi.</p>
                    <div class="d-flex gap-3 text-primary-custom">
                        <i class="bi bi-share"></i> <i class="bi bi-envelope"></i> <i class="bi bi-geo-alt"></i>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <h6 class="fw-bold text-primary-custom mb-3">Tautan Cepat</h6>
                    <ul class="list-unstyled text-secondary small" style="line-height: 2.2;">
                        <li>TENTANG KAMI</li>
                        <li>KONTAK</li>
                    </ul>
                </div>
                <div class="col-lg-3 col-6">
                    <h6 class="fw-bold text-primary-custom mb-3">Legal</h6>
                    <ul class="list-unstyled text-secondary small" style="line-height: 2.2;">
                        <li>KEBIJAKAN PRIVASI</li>
                        <li>MEDIA SOSIAL</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 border-secondary opacity-25" style="max-width: 800px; margin: 0 auto;">
            <div class="text-center">
                <p class="text-secondary small mb-0">&copy; 2026 HIMASI. Built for Information Systems Excellence.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>