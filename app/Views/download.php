<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download Center - HIMASI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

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
                    <li class="nav-item"><a class="nav-link fw-semibold text-secondary" href="<?= base_url('/') ?>">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold text-secondary" href="<?= base_url('profil') ?>">Profil & Struktur</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold text-secondary" href="<?= base_url('kegiatan') ?>">Blog & Kegiatan</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold" href="<?= base_url('download') ?>" style="color: #3b629b;">Download Center</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold text-secondary" href="<?= base_url('aspirasi') ?>">Wadah Aspirasi</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="pt-5 pb-4 bg-white">
        <div class="container px-4">
            <div class="mx-auto" style="max-width: 650px;">
                <div class="mb-4">
                    <span class="badge text-uppercase tracking-wider rounded-pill" style="background-color: #e8f0fe; color: #3b629b; padding: 6px 16px; font-size: 0.75rem; font-weight: 700; letter-spacing: 1px;">Download Center</span>
                </div>
                <h1 class="fw-bold mb-3 text-dark" style="font-size: 2.2rem; line-height: 1.3;">Download Center</h1>
                <p class="text-secondary mb-4" style="font-size: 1.05rem; line-height: 1.7;">Pusat penyimpanan dokumen resmi, draf foto kegiatan, dan sumber daya teknis Himpunan Mahasiswa Sistem Informasi.</p>
                
                <div class="position-relative mb-5">
                    <i class="bi bi-search position-absolute top-50 translate-middle-y text-muted" style="left: 15px;"></i>
                    <input type="text" id="searchInput" class="form-control rounded-3 py-2.5 ps-5 border-light-subtle shadow-sm" placeholder="Cari file atau folder...">
                </div>
                <hr class="border-light-subtle mb-4" style="opacity: 0.5;">
            </div>
        </div>
    </section>

    <section class="py-4 bg-light flex-grow-1">
        <div class="container px-4">
            <div class="mx-auto" style="max-width: 650px;">
                
                <?php if (!empty($daftar_berkas)): ?>
                    <?php 
                    // Mapping mapping ikon bootstrap berdasarkan tipe berkas
                    $file_icons = [
                        'zip'  => 'bi-folder-zip text-primary',
                        'pdf'  => 'bi-file-earmark-pdf text-danger',
                        'doc'  => 'bi-file-earmark-text text-primary',
                        'docx' => 'bi-file-earmark-text text-primary',
                        'png'  => 'bi-image text-success',
                        'jpg'  => 'bi-image text-success',
                        'jpeg' => 'bi-image text-success'
                    ];
                    ?>

                    <?php foreach ($daftar_berkas as $file): ?>
                        <?php if (strtolower($file['tipe_file']) === 'pdf'): ?>
                            <div class="card border-0 rounded-4 shadow mb-4 p-4 file-item" style="background-color: #1c1c1c;">
                                <div class="mb-4">
                                    <i class="bi bi-file-earmark-pdf" style="font-size: 2rem; color: #ef4444;"></i>
                                </div>
                                <h5 class="fw-bold text-white mb-2"><?= esc($file['nama_berkas']) ?></h5>
                                <p class="mb-4" style="font-size: 0.9rem; line-height: 1.6; color: #9ca3af;"><?= esc($file['deskripsi']) ?></p>
                                <a href="<?= base_url('uploads/'.$file['file_path']) ?>" target="_blank" class="btn btn-dark border border-secondary text-white fw-semibold rounded-3 px-4 py-2 w-100 d-flex align-items-center justify-content-center gap-2" style="background-color: #262626;">
                                    <i class="bi bi-eye"></i> Pratinjau Dokumen
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="card border border-light-subtle rounded-4 shadow-sm mb-4 p-4 bg-white file-item">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background-color: #e8f0fe;">
                                        <i class="bi <?= $file_icons[strtolower($file['tipe_file'])] ?? 'bi-file-earmark' ?> fs-5" style="color: #3b629b;"></i>
                                    </div>
                                    <span class="text-uppercase fw-bold text-secondary" style="font-size: 0.7rem; font-family: monospace;">FILE</span>
                                </div>
                                <h5 class="fw-bold text-dark mb-2"><?= esc($file['nama_berkas']) ?></h5>
                                <p class="text-secondary mb-4" style="font-size: 0.9rem;"><?= esc($file['deskripsi']) ?></p>
                                <hr class="border-light-subtle mb-3" style="opacity: 0.5;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-secondary font-monospace" style="font-size: 0.75rem;"><?= date('d M Y', strtotime($file['created_at'])) ?> • <?= esc($file['ukuran']) ?></span>
                                    <a href="<?= base_url('uploads/'.$file['file_path']) ?>" class="text-decoration-none" style="color: #3b629b;" download>
                                        <i class="bi bi-download fs-5"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5 mt-4">
                        <i class="bi bi-cloud-arrow-down text-muted opacity-50 mb-3 d-block" style="font-size: 4rem;"></i>
                        <h5 class="fw-bold text-dark mb-2">Belum ada file yang diunggah</h5>
                        <p class="text-secondary small">Daftar file unduhan akan muncul di sini.</p>
                    </div>
                <?php endif; ?>

                <div id="noResultMessage" class="text-center py-5 mt-4" style="display: none;">
                    <i class="bi bi-search text-muted opacity-50 mb-3 d-block" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold text-dark mb-2">Pencarian Tidak Ditemukan</h5>
                    <p class="text-secondary small">Tidak ada file yang cocok dengan kata kunci tersebut.</p>
                </div>

            </div>
        </div>
    </section>

    <footer class="py-5" style="background-color: #eef2f6;">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-6">
                    <h4 class="fw-bold text-primary mb-3">HIMASI</h4>
                    <p class="text-secondary mb-4" style="max-width: 400px;">Himpunan Mahasiswa Sistem Informasi Universitas Subang. Menjalankan fungsi sebagai wadah pengembangan diri dan aspirasi.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-primary fs-5"><i class="bi bi-share"></i></a>
                        <a href="#" class="text-primary fs-5"><i class="bi bi-envelope"></i></a>
                        <a href="#" class="text-primary fs-5"><i class="bi bi-geo-alt"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <h6 class="fw-bold text-primary mb-3">Tautan Cepat</h6>
                    <ul class="list-unstyled text-secondary small" style="line-height: 2.5;">
                        <li><a href="#" class="text-decoration-none text-secondary text-uppercase">TENTANG KAMI</a></li>
                        <li><a href="#" class="text-decoration-none text-secondary text-uppercase">KONTAK</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-6">
                    <h6 class="fw-bold text-primary mb-3">Legal</h6>
                    <ul class="list-unstyled text-secondary small" style="line-height: 2.5;">
                        <li><a href="#" class="text-decoration-none text-secondary text-uppercase">KEBIJAKAN PRIVASI</a></li>
                        <li><a href="#" class="text-decoration-none text-secondary text-uppercase">MEDIA SOSIAL</a></li>
                    </ul>
                </div>
            </div>
            <hr class="mt-5 mb-4 border-secondary opacity-25">
            <p class="text-secondary small mb-0">&copy; 2026 HIMASI. Built for Information Systems Excellence.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let searchValue = this.value.toLowerCase();
            let fileItems = document.querySelectorAll('.file-item');
            let hasVisibleItem = false;
            let noResultMsg = document.getElementById('noResultMessage');

            fileItems.forEach(function(item) {
                // Mengambil semua teks di dalam kotak file (judul, deskripsi, dsb)
                let textContent = item.innerText.toLowerCase();
                
                // Jika teks cocok dengan kata kunci, tampilkan. Jika tidak, sembunyikan.
                if (textContent.includes(searchValue)) {
                    item.style.display = '';
                    hasVisibleItem = true;
                } else {
                    item.style.display = 'none';
                }
            });

            // Tampilkan pesan "Tidak ditemukan" jika semua kotak file tersembunyi
            if (!hasVisibleItem && fileItems.length > 0) {
                noResultMsg.style.display = 'block';
            } else {
                noResultMsg.style.display = 'none';
            }
        });
    </script>
</body>
</html>