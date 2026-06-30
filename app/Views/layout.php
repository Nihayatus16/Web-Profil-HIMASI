<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HIMASI - Website Resmi</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #fcfcfc; color: #1e293b; }
        .btn-primary-himasi { background-color: #3b629b; color: white; border: none; padding: 12px 24px; font-weight: 600; }
        .btn-primary-himasi:hover { background-color: #2d4d7c; color: white; }
        .btn-outline-himasi { background-color: transparent; color: #3b629b; border: 2px solid #3b629b; padding: 12px 24px; font-weight: 600; }
        .btn-outline-himasi:hover { background-color: #3b629b; color: white; }
        .text-blue-himasi { color: #3b629b; }
        .bg-tag { background-color: #e2e8f0; color: #4a5568; font-size: 0.75rem; letter-spacing: 1px; font-weight: 600; }
        .floating-card { background-color: #e2e8f5; border-left: 5px solid #de3c3c; border-radius: 8px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
        <div class="container py-2">
            <a class="navbar-brand d-flex align-items-center fw-bold text-blue-himasi" href="<?= base_url('/') ?>">
                <div class="bg-primary text-white d-flex align-items-center justify-content-center rounded-circle me-2" style="width: 35px; height: 35px; font-size: 12px;">🔺</div>
                HIMASI
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link fw-semibold text-blue-himasi" href="<?= base_url('/') ?>">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('profil') ?>">Profil & Struktur</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('kegiatan') ?>">Blog & Kegiatan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('download') ?>">Download Center</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('aspirasi') ?>">Wadah Aspirasi</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <?= $this->renderSection('content') ?>

    <footer class="bg-dark text-white py-4 mt-5 border-top border-secondary">
        <div class="container text-center">
            <p class="mb-1 fw-semibold">&copy; 2026 HIMASI Universitas Subang.</p>
            <small class="text-muted">Developed with CodeIgniter 4 & Bootstrap 5</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>