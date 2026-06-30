<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Aspirasi | HIMASI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="d-flex">
        <?= view('dashboard/sidebar') ?>
        
        <div class="flex-grow-1 p-4">
            <div class="card p-4 shadow-sm border-0 rounded-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold text-dark mb-0">Daftar Aspirasi Mahasiswa</h4>
                </div>
                
                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                        <i class="bi bi-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle border">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama</th>
                                <th>NPM</th>
                                <th>Subjek</th>
                                <th style="width: 35%;">Pesan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($aspirasi)): ?>
                                <?php foreach($aspirasi as $row): ?>
                                <tr>
                                    <td class="text-secondary small">
                                        <?= esc($row['created_at']) ?>
                                    </td>
                                    <td class="fw-bold text-dark">
                                        <?= esc($row['nama']) ?>
                                    </td>
                                    <td class="font-monospace text-secondary">
                                        <?= esc($row['npm']) ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle rounded-pill px-3 py-2">
                                            <?= esc($row['subjek']) ?>
                                        </span>
                                    </td>
                                    <td class="text-secondary small" style="line-height: 1.5;">
                                        <?= esc($row['pesan']) ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= base_url('dashboard/aspirasi/hapus/'.$row['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus pesan aspirasi ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="bi bi-inbox text-muted opacity-50 d-block mb-3" style="font-size: 3rem;"></i>
                                        <h6 class="text-secondary fw-bold">Kotak Masuk Kosong</h6>
                                        <p class="text-muted small mb-0">Belum ada aspirasi yang masuk.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>