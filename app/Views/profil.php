<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Profil & Struktur Organisasi'; ?></title>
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
                        <a class="nav-link fw-bold" href="<?= base_url('profil') ?>" style="color: #3b629b;">Profil & Struktur</a>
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
            <div class="mx-auto border border-2 p-4 p-md-5 bg-white" style="max-width: 800px; border-color: #0d6efd !important;">
                
                <div class="mb-4">
                    <span class="badge text-uppercase tracking-wider rounded-pill" 
                          style="background-color: #e8f0fe; color: #3b629b; padding: 6px 16px; font-size: 0.75rem; font-weight: 700; letter-spacing: 1px;">
                        Tentang Kami
                    </span>
                </div>

                <h1 class="fw-bold mb-4 text-dark" style="font-size: 2.2rem; line-height: 1.3;">
                    Membangun Masa Depan Melalui Sistem Informasi.
                </h1>

                <p class="text-secondary mb-5" style="font-size: 1.05rem; line-height: 1.7;">
                    Himpunan Mahasiswa Sistem Informasi (HIMASI) Universitas Subang adalah wadah intelektual dan kreatif bagi mahasiswa untuk mengeksplorasi potensi dalam dunia teknologi informasi dan manajemen sistem.
                </p>

                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1000&auto=format&fit=crop" 
                     class="img-fluid w-100 rounded-2" 
                     alt="Ruang Lab Sistem Informasi" 
                     style="object-fit: cover; max-height: 400px;">
                     
            </div>
        </div>
    </section>

    <div class="container my-5">
        <div class="card border border-light-subtle shadow-sm rounded-4 mx-auto" style="max-width: 800px;">
            <div class="card-body p-4 p-md-5">
                <h3 class="fw-bold mb-4 text-dark">Sejarah Singkat</h3>
                
                <p class="text-secondary mb-5" style="font-size: 1.05rem; line-height: 1.8;">
                    Di tengah pesatnya arus perkembangan teknologi informasi, mahasiswa Sistem Informasi Universitas Subang menyadari pentingnya sebuah rumah bersama. Dari kesadaran itulah Himpunan Mahasiswa Sistem Informasi (HIMASI) resmi dibentuk. Perjalanan kami dimulai dari sebuah visi sederhana: menciptakan wadah yang mampu mempersatukan pemikiran dan memfasilitasi setiap potensi mahasiswa. Seiring berjalannya waktu, sejarah mencatat HIMASI sebagai motor penggerak kegiatan positif di kampus, tempat di mana teori akademik diubah menjadi aksi nyata, dan tempat di mana kebersamaan diikat kuat demi kemajuan bersama. Kami tidak hanya belajar tentang sistem, kami sedang membangun sistem masa depan.
                </p>

                <hr class="border-light-subtle mb-4" style="opacity: 0.5;">

                <div class="d-flex align-items-center">
                    <div class="d-flex">
                        <span class="d-flex align-items-center justify-content-center rounded-circle border border-2 border-white fw-bold" 
                              style="width: 38px; height: 38px; background-color: #93c5fd; color: #1e3a8a; font-size: 0.8rem; z-index: 2;">
                            20-
                        </span>
                        <span class="d-flex align-items-center justify-content-center rounded-circle border border-2 border-white fw-bold" 
                              style="width: 38px; height: 38px; background-color: #e5e7eb; color: #374151; font-size: 0.8rem; margin-left: -12px; z-index: 1;">
                            H
                        </span>
                    </div>
                    <span class="ms-3 font-monospace text-muted fw-semibold" style="font-size: 0.75rem; letter-spacing: 0.5px; line-height: 1.4;">
                        Lebih dari satu dekade<br>berkarya.
                    </span>
                </div>
                
            </div>
        </div>
    </div>

    <div class="container my-5 pt-4">
        <div class="d-flex flex-column gap-4 mx-auto" style="max-width: 650px;">
            
            <div class="card border-0 rounded-4 shadow-sm text-white p-4 p-md-5" style="background-color: #3b629b;">
                <div class="mb-3 opacity-75">
                    <i class="bi bi-eye fs-2"></i>
                </div>
                <h4 class="fw-bold mb-3">Visi</h4>
                <p class="mb-0" style="font-size: 0.95rem; line-height: 1.7; opacity: 0.9;">
                    Mewujudkan mahasiswa berdedikasi yang memiliki kedewasaan profesional serta mampu mengamalkan sebagai mahasiswa berintelektual dengan rasional dan berintegritas terhadap organisasi.
                </p>
            </div>
            
            <div class="card border border-light-subtle rounded-4 shadow-sm p-4 p-md-5" style="background-color: #f4f5f7;">
                <div class="mb-3" style="color: #3b629b;">
                    <i class="bi bi-rocket fs-2"></i>
                </div>
                <h4 class="fw-bold text-dark mb-4 pb-2">Misi Strategis</h4>
                
                <div class="d-flex flex-column gap-4">
                    <div class="d-flex align-items-start">
                        <div class="fw-bold me-3 font-monospace" style="color: #3b629b; font-size: 0.85rem; margin-top: 2px;">01</div>
                        <div class="text-secondary" style="font-size: 0.9rem; line-height: 1.6;">
                            <strong class="text-dark">Berdedikasi</strong> : Menanamkan spirit dalam setiap perjuangan demi terwujudnya mahasiswa loyal dan konsisten dalam menggapai potensi.
                        </div>
                    </div>
                    <div class="d-flex align-items-start">
                        <div class="fw-bold me-3 font-monospace" style="color: #3b629b; font-size: 0.85rem; margin-top: 2px;">02</div>
                        <div class="text-secondary" style="font-size: 0.9rem; line-height: 1.6;">
                            <strong class="text-dark">Dewasa</strong> : Mampu menyikapi segala sesuatu dengan profesional agar terjalin kolaborasi antara potensi dan aspirasi.
                        </div>
                    </div>
                    <div class="d-flex align-items-start">
                        <div class="fw-bold me-3 font-monospace" style="color: #3b629b; font-size: 0.85rem; margin-top: 2px;">03</div>
                        <div class="text-secondary" style="font-size: 0.9rem; line-height: 1.6;">
                            Mendorong budaya riset dan inovasi digital yang memberikan solusi nyata bagi permasalahan masyarakat sekitar.
                        </div>
                    </div>
                    <div class="d-flex align-items-start">
                        <div class="fw-bold me-3 font-monospace" style="color: #3b629b; font-size: 0.85rem; margin-top: 2px;">04</div>
                        <div class="text-secondary" style="font-size: 0.9rem; line-height: 1.6;">
                            <strong class="text-dark">Rasional</strong> : Memiliki kecerdasan nalar dan emosional sebagai bahan dalam menghadapi polemik internal dan eksternal secara utuh.
                        </div>
                    </div>
                    <div class="d-flex align-items-start">
                        <div class="fw-bold me-3 font-monospace" style="color: #3b629b; font-size: 0.85rem; margin-top: 2px;">05</div>
                        <div class="text-secondary" style="font-size: 0.9rem; line-height: 1.6;">
                            Menciptakan iklim organisasi yang inklusif, profesional, dan berlandaskan pada kekeluargaan serta etika akademik.
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <hr class="my-5 opacity-25">

    <div class="my-5 pt-4">
        
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3 text-dark">Struktur Organisasi</h2>
            <div class="mx-auto rounded mb-4" style="width: 50px; height: 4px; background-color: #3b629b;"></div>
            <p class="text-secondary mx-auto" style="max-width: 450px; font-size: 0.95rem; line-height: 1.6;">
                Sinergi Mahasiswa pilihan yang terbagi dalam divisi strategis untuk menjalankan roda organisasi.
            </p>
        </div>

        <div class="row justify-content-center g-5 mb-5 text-center">
            
            <?php if (!empty($ketua)): ?>
            <div class="col-12 col-sm-6 col-md-5 col-lg-4">
                <img src="<?= !empty($ketua['foto']) ? base_url('uploads/'.$ketua['foto']) : 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=400&auto=format&fit=crop'; ?>" 
                     class="img-fluid rounded-4 shadow mb-3" alt="Ketua Umum" style="width: 220px; height: 220px; object-fit: cover;">
                <div class="font-monospace text-uppercase fw-bold mb-1" style="color: #3b629b; font-size: 0.85rem; letter-spacing: 1px;">
                    <?= esc($ketua['jabatan']); ?>
                </div>
                <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.1rem;"><?= esc($ketua['nama']); ?></h5>
                <small class="text-muted"><?= esc($ketua['angkatan']); ?></small>
            </div>
            <?php endif; ?>

            <?php if (!empty($wakil)): ?>
            <div class="col-12 col-sm-6 col-md-5 col-lg-4">
                <img src="<?= !empty($wakil['foto']) ? base_url('uploads/'.$wakil['foto']) : 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=400&auto=format&fit=crop'; ?>" 
                     class="img-fluid rounded-4 shadow mb-3" alt="Wakil Ketua" style="width: 220px; height: 220px; object-fit: cover;">
                <div class="font-monospace text-uppercase fw-bold mb-1" style="color: #3b629b; font-size: 0.85rem; letter-spacing: 1px;">
                    <?= esc($wakil['jabatan']); ?>
                </div>
                <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.1rem;"><?= esc($wakil['nama']); ?></h5>
                <small class="text-muted"><?= esc($wakil['angkatan']); ?></small>
            </div>
            <?php endif; ?>

        </div>

        <div class="mx-auto" style="max-width: 550px;">
            
            <?php if (!empty($divisi_grouped)): ?>
                <?php 
                $icons = [
                    'Sekretaris' => 'bi-people-fill',
                    'Bendahara' => 'bi-wallet2',
                    'Departemen & Bidang' => 'bi-mortarboard',
                    'Bidang Komdigi' => 'bi-laptop',
                    'Bidang Keagamaan' => 'bi-globe',
                    'Bidang Litbang' => 'bi-palette',
                    'Bidang Wirausaha' => 'bi-shop',
                    'Bidang Olahraga' => 'bi-trophy'
                ];
                ?>

                <?php foreach ($divisi_grouped as $nama_divisi => $daftar_anggota): ?>
                    <div class="card border border-light-subtle rounded-4 shadow-sm mb-4 p-4 p-md-4 bg-white">
                        <div class="d-flex align-items-center mb-4">
                            <div class="rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; background-color: #e8f0fe; color: #3b629b;">
                                <i class="bi <?= $icons[$nama_divisi] ?? 'bi-person-badge'; ?> fs-5"></i>
                            </div>
                            <h5 class="fw-bold mb-0 text-dark"><?= esc($nama_divisi); ?></h5>
                        </div>
                        
                        <div class="d-flex flex-column gap-3 ps-1">
                            <?php foreach ($daftar_anggota as $anggota): ?>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-3 me-3 flex-shrink-0" style="width: 45px; height: 45px; background-color: #e5e7eb; overflow:hidden;">
                                        <?php if (!empty($anggota['foto'])): ?>
                                            <img src="<?= base_url('uploads/'.$anggota['foto']); ?>" class="w-100 h-100" style="object-fit: cover;">
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div class="font-monospace fw-bold text-dark" style="font-size: 0.9rem;"><?= esc($anggota['nama']); ?></div>
                                        <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.65rem; letter-spacing: 0.5px;"><?= esc($anggota['jabatan']); ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

            <?php else: ?>
                <div class="alert text-center py-4 border-0 shadow-sm mb-4 rounded-4" style="background-color: #fff3cd; color: #856404;">
                    <i class="bi bi-exclamation-triangle display-6 mb-2 d-block text-warning"></i>
                    Belum ada data pengurus di database. Silakan isi melalui phpMyAdmin.
                </div>
            <?php endif; ?>

        </div> 
    </div> 

    <footer class="py-5 mt-5" style="background-color: #e5e7eb;">
        <div class="container px-4">
            <div class="mx-auto" style="max-width: 550px;">
                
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