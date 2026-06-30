<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | HIMASI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .stat-card { transition: transform 0.2s; text-decoration: none; display: block; border-left: 5px solid; }
        .stat-card:hover { transform: translateY(-5px); }
        .border-primary { border-left-color: #0d6efd !important; }
        .border-success { border-left-color: #198754 !important; }
        .border-warning { border-left-color: #ffc107 !important; }
    </style>
</head>
<body class="bg-light">
    <div class="d-flex">
        <?= view('dashboard/sidebar') ?>
        
        <div class="flex-grow-1 p-4">
            <div class="card p-4 shadow-sm border-0 mb-4 bg-white">
                <h3 class="fw-bold">Selamat Datang, <?= session()->get('username') ?>!</h3>
                <p class="text-secondary">Ini adalah pusat kendali website HIMASI. Berikut adalah ringkasan data saat ini:</p>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card stat-card border-primary shadow-sm p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Aspirasi</h6>
                                <h2 class="fw-bold text-primary mb-0"><?= esc($total_aspirasi) ?></h2>
                            </div>
                            <i class="bi bi-chat-dots fs-1 text-primary opacity-50"></i>
                        </div>
                        <a href="<?= base_url('dashboard/aspirasi') ?>" class="text-decoration-none text-primary mt-3 d-block" style="font-size: 14px;">Lihat Detail &rarr;</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card stat-card border-success shadow-sm p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Pengurus</h6>
                                <h2 class="fw-bold text-success mb-0"><?= esc($total_pengurus) ?></h2>
                            </div>
                            <i class="bi bi-people fs-1 text-success opacity-50"></i>
                        </div>
                        <a href="<?= base_url('dashboard/pengurus') ?>" class="text-decoration-none text-success mt-3 d-block" style="font-size: 14px;">Lihat Detail &rarr;</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card stat-card border-warning shadow-sm p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Kegiatan</h6>
                                <h2 class="fw-bold text-warning mb-0"><?= esc($total_kegiatan) ?></h2>
                            </div>
                            <i class="bi bi-calendar-event fs-1 text-warning opacity-50"></i>
                        </div>
                        <a href="<?= base_url('dashboard/kegiatan') ?>" class="text-decoration-none text-warning mt-3 d-block" style="font-size: 14px;">Lihat Detail &rarr;</a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</body>
</html>