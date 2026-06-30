<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Beranda - HIMASI'; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .testimonial-card::before {
            content: "\F4B4";
            font-family: "bootstrap-icons";
            font-size: 3rem;
            color: #e5e7eb;
            position: absolute;
            top: 20px;
            right: 20px;
            opacity: 0.5;
            z-index: 0;
        }
        .testimonial-content { position: relative; z-index: 1; }
    </style>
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
                        <a class="nav-link fw-bold" href="<?= base_url('/') ?>" style="color: #3b629b;">Beranda</a>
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
                        <a class="nav-link fw-semibold text-secondary" href="<?= base_url('aspirasi') ?>">Wadah Aspirasi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="py-5 bg-white">
        <div class="container px-4">
            <div class="row align-items-center g-5 py-4 mx-auto" style="max-width: 1100px;">
                
                <div class="col-lg-6">
                    <div class="mb-3">
                        <span class="badge text-uppercase tracking-wider rounded-pill" style="background-color: #e8f0fe; color: #3b629b; padding: 6px 16px; font-size: 0.75rem; font-weight: 700; letter-spacing: 1px;">
                            UNIVERSITAS SUBANG
                        </span>
                    </div>
                    <h1 class="display-4 fw-bold text-dark mb-4" style="line-height: 1.2;">
                        Inovasi & Integritas<br>Mahasiswa <span style="color: #3b629b;">Sistem Informasi</span>
                    </h1>
                    <p class="text-secondary mb-5" style="font-size: 1.1rem; line-height: 1.6; max-width: 90%;">
                        Membangun ekosistem teknologi yang inklusif, kolaboratif, dan unggul untuk mempersiapkan talenta digital masa depan.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?= base_url('kegiatan') ?>" class="btn text-white px-4 py-2.5 rounded-3 fw-semibold shadow-sm" style="background-color: #3b629b;">
                            Jelajahi Program
                        </a>
                        <a href="<?= base_url('aspirasi') ?>" class="btn btn-outline-secondary px-4 py-2.5 rounded-3 fw-semibold bg-white border-light-subtle text-dark shadow-sm">
                            Hubungi Kami
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=800&auto=format&fit=crop" 
                         alt="Mahasiswa Berkolaborasi" class="img-fluid rounded-4 shadow-lg w-100" style="height: 450px; object-fit: cover;">
                </div>

            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container px-4">
            <div class="mx-auto" style="max-width: 800px;">
                
                <div class="mb-5">
                    <h2 class="fw-bold text-dark mb-2">Berita & Kegiatan</h2>
                    <p class="text-secondary">Tetap terhubung dengan perkembangan terbaru di HIMASI.</p>
                </div>

                <div class="row g-4">
                    <?php 
                    $hot_news = !empty($kegiatan) ? $kegiatan[0] : null; 
                    $agenda_terdekat = (!empty($kegiatan) && isset($kegiatan[1])) ? $kegiatan[1] : null;
                    ?>

                    <div class="col-md-7">
                        <div class="card card-hover border-0 rounded-4 shadow-sm overflow-hidden h-100 bg-dark text-white position-relative">
                            <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=800&auto=format&fit=crop" 
                                 class="card-img h-100" alt="Workshop" style="object-fit: cover; opacity: 0.6;">
                            <div class="card-img-overlay d-flex flex-column justify-content-end p-4 p-md-5" style="background: linear-gradient(to top, rgba(0,0,0,0.9), transparent); z-index: 2;">
                                <span class="badge bg-danger mb-3 align-self-start py-2 px-3 rounded-1">HOT NEWS</span>
                                <h4 class="card-title fw-bold mb-2">
                                    <?= $hot_news ? esc($hot_news['judul']) : 'Belum ada berita utama yang dipublikasikan'; ?>
                                </h4>
                                <p class="card-text text-light opacity-75" style="font-size: 0.9rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?= $hot_news ? esc($hot_news['deskripsi']) : 'Detail deskripsi berita utama dari program kerja himpunan akan otomatis muncul di sini.'; ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="d-flex flex-column gap-4 h-100">
                            <div class="card card-hover border border-light-subtle rounded-4 shadow-sm p-4 bg-white flex-grow-1">
                                <div class="d-flex align-items-center gap-2 mb-3">
                                    <i class="bi bi-calendar3 text-primary"></i>
                                    <small class="fw-bold font-monospace text-uppercase" style="color: #3b629b; font-size: 0.75rem;">AGENDA TERDEKAT</small>
                                </div>
                                <h5 class="fw-bold text-dark mb-3">
                                    <?= $agenda_terdekat ? esc($agenda_terdekat['judul']) : 'HIMASI CUP'; ?>
                                </h5>
                                <div class="d-flex flex-column gap-2 mb-4 text-secondary" style="font-size: 0.9rem;">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-clock"></i> 
                                        <?= $agenda_terdekat ? date('d M Y', strtotime($agenda_terdekat['tanggal_pelaksanaan'] ?? $agenda_terdekat['tanggal'])) : '1 Juni 2026'; ?>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-geo-alt" style="color: #ef4444;"></i> 
                                        <?= $agenda_terdekat ? esc($agenda_terdekat['kategori']) : 'Kampus 1 Universitas Subang'; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card card-hover border border-light-subtle rounded-4 shadow-sm p-4 p-md-5 mt-4 bg-white">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-code-slash text-primary"></i>
                        <small class="fw-bold font-monospace text-uppercase" style="color: #3b629b; font-size: 0.75rem;">TECH CORNER</small>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Weekly Competitive Programming</h5>
                    <p class="text-secondary mb-4" style="font-size: 0.95rem;">Asah logika setiap Jumat malam melalui sesi latihan intensif algoritma.</p>
                    <div class="bg-light p-3 rounded-3 font-monospace text-danger border" style="font-size: 0.85rem;">
                        std::cout &lt;&lt; "Happy Coding!";
                    </div>
                </div>

                <div class="card card-hover border-0 rounded-4 shadow-sm p-4 p-md-5 mt-4 text-white text-center" style="background-color: #3b629b;">
                    <h4 class="fw-bold mb-3">Repository Materi Academic</h4>
                    <p class="mb-4 opacity-75 mx-auto" style="max-width: 500px; font-size: 0.95rem;">
                        Dapatkan akses ke kumpulan materi kuliah, modul praktikum, dan soal-soal tahun lalu secara gratis.
                    </p>
                    <a href="<?= base_url('download') ?>" class="btn btn-light fw-bold px-4 py-2.5 rounded-3 text-dark mx-auto w-100 d-flex justify-content-center align-items-center gap-2" style="max-width: 250px;">
                        <i class="bi bi-cloud-arrow-down text-danger"></i> Download Portal
                    </a>
                </div>

            </div>
        </div>
    </section>

    <section class="py-5 bg-white mb-5">
        <div class="container px-4 pt-3">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-dark mb-2">Apa Kata Mereka?</h2>
                <div class="mx-auto rounded" style="width: 40px; height: 3px; background-color: #3b629b;"></div>
            </div>

            <div class="row justify-content-center g-4 mx-auto" style="max-width: 800px;">
                
                <div class="col-12">
                    <div class="card border border-light-subtle rounded-4 shadow-sm p-4 p-md-5 bg-white testimonial-card position-relative overflow-hidden">
                        <div class="testimonial-content">
                            <p class="fst-italic text-secondary mb-4" style="font-size: 1.05rem; line-height: 1.7;">
                                "Bergabung dengan HIMASI membuka perspektif baru bagi saya tentang bagaimana sistem informasi dapat memberikan dampak nyata bagi masyarakat. Lingkungannya sangat suportif."
                            </p>
                            <div class="d-flex align-items-center gap-3">
                                <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=100&auto=format&fit=crop" class="rounded-circle" alt="Arif" style="width: 50px; height: 50px; object-fit: cover;">
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark">Muhammad Arif Amrullah</h6>
                                    <small class="text-muted font-monospace text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">KETUA DIVISI BENDAHARA</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card border border-light-subtle rounded-4 shadow-sm p-4 p-md-5 bg-white testimonial-card position-relative overflow-hidden">
                        <div class="testimonial-content">
                            <p class="fst-italic text-secondary mb-4" style="font-size: 1.05rem; line-height: 1.7;">
                                "Program-program pelatihan di HIMASI membantu saya mendapatkan sertifikasi industri bahkan sebelum saya lulus. Investasi waktu terbaik selama kuliah."
                            </p>
                            <div class="d-flex align-items-center gap-3">
                                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=100&auto=format&fit=crop" class="rounded-circle" alt="Iyus" style="width: 50px; height: 50px; object-fit: cover;">
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark">IYUS ISMATULLOH</h6>
                                    <small class="text-muted font-monospace text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">ALUMNI HIMASI 2019</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer class="py-5" style="background-color: #e5e7eb;">
        <div class="container px-4">
            <div class="mx-auto" style="max-width: 800px;">
                
                <h3 class="fw-bold mb-3" style="color: #3b629b; font-size: 1.6rem; font-weight: 900;">
                    HIMASI
                </h3>
                
                <p class="text-secondary mb-4" style="font-size: 0.95rem; line-height: 1.6; color: #4b5563 !important; max-width: 500px;">
                    Himpunan Mahasiswa Sistem Informasi Universitas Subang. Menjalankan fungsi sebagai wadah pengembangan diri dan aspirasi.
                </p>

                <div class="d-flex gap-3 mb-4" style="color: #3b629b; font-size: 1.2rem;">
                    <a href="#" class="text-decoration-none" style="color: #3b629b;"><i class="bi bi-share"></i></a>
                    <a href="#" class="text-decoration-none" style="color: #3b629b;"><i class="bi bi-envelope"></i></a>
                    <a href="#" class="text-decoration-none" style="color: #3b629b;"><i class="bi bi-geo-alt"></i></a>
                </div>

                <div class="row g-4 mb-5">
                    <div class="col-6 col-md-4">
                        <h6 class="fw-bold mb-3" style="color: #3b629b; font-size: 0.95rem;">
                            Tautan Cepat
                        </h6>
                        <ul class="list-unstyled d-flex flex-column gap-2 font-monospace text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                            <li><a href="<?= base_url('profil') ?>" class="text-decoration-none text-secondary">Tentang Kami</a></li>
                            <li><a href="<?= base_url('aspirasi') ?>" class="text-decoration-none text-secondary">Kontak</a></li>
                        </ul>
                    </div>
                    
                    <div class="col-6 col-md-4">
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