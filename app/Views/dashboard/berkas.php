<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Download | HIMASI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-section { background-color: #f8f9fa; padding: 20px; border-radius: 8px; border: 1px solid #dee2e6; margin-bottom: 25px; }
        .separator { display: flex; align-items: center; text-align: center; margin: 15px 0; color: #6c757d; font-weight: bold; font-size: 0.9rem;}
        .separator::before, .separator::after { content: ''; flex: 1; border-bottom: 1px solid #dee2e6; }
        .separator:not(:empty)::before { margin-right: .5em; }
        .separator:not(:empty)::after { margin-left: .5em; }
    </style>
</head>
<body class="bg-light">
    <div class="d-flex">
        <?= view('dashboard/sidebar') ?>
        
        <div class="flex-grow-1 p-4">
            <div class="card p-4 shadow-sm border-0">
                <h4 class="fw-bold mb-4">Kelola Download Center</h4>
                
                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')) : ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <div class="form-section shadow-sm">
                    <form action="<?= site_url('dashboard/berkas/simpan') ?>" method="post" enctype="multipart/form-data">
                        
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted mb-1">Nama / Judul Berkas</label>
                                <input type="text" name="nama_berkas" class="form-control" placeholder="Contoh: Juknis Lomba HIMASICUP" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted mb-1">Deskripsi Singkat</label>
                                <input type="text" name="deskripsi" class="form-control" placeholder="Keterangan isi file/link" required>
                            </div>
                        </div>

                        <div class="row g-3 align-items-end">
                            <div class="col-md-5">
                                <label class="form-label small fw-bold text-primary mb-1">Opsi 1: Upload File Fisik</label>
                                <input type="file" name="file_upload" class="form-control">
                            </div>
                            
                            <div class="col-md-2">
                                <div class="separator">ATAU</div>
                            </div>
                            
                            <div class="col-md-5">
                                <label class="form-label small fw-bold text-success mb-1">Opsi 2: Masukkan Link GDrive/Youtube</label>
                                <input type="url" name="link_url" class="form-control" placeholder="https://...">
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-dark px-4">Simpan Data</button>
                            </div>
                        </div>
                    </form>
                </div>

                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Berkas</th>
                            <th>Deskripsi</th>
                            <th>Tipe</th>
                            <th>Ukuran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($berkas)): ?>
                            <?php foreach($berkas as $row): ?>
                            <tr>
                                <td><?= esc($row['nama_berkas']) ?></td>
                                <td><?= esc($row['deskripsi']) ?></td>
                                <td>
                                    <?php if($row['tipe_file'] === 'link'): ?>
                                        <span class="badge bg-success text-uppercase"><i class="bi bi-link-45deg"></i> LINK</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary text-uppercase"><?= esc($row['tipe_file']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($row['ukuran']) ?></td>
                                <td>
                                    <?php if($row['tipe_file'] === 'link'): ?>
                                        <a href="<?= esc($row['file_path']) ?>" target="_blank" class="btn btn-primary btn-sm">Buka Link</a>
                                    <?php else: ?>
                                        <a href="<?= base_url('uploads/'.$row['file_path']) ?>" target="_blank" class="btn btn-primary btn-sm">Download</a>
                                    <?php endif; ?>
                                    <a href="<?= site_url('dashboard/berkas/hapus/'.$row['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">Belum ada file atau link yang diunggah.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>