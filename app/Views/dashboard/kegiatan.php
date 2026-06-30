<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kegiatan | HIMASI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="d-flex">
        <?= view('dashboard/sidebar') ?>
        
        <div class="flex-grow-1 p-4">
            <div class="card p-4 shadow-sm border-0">
                <h4 class="fw-bold mb-4">Kelola Kegiatan</h4>
                
                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <form action="<?= base_url('dashboard/kegiatan/simpan') ?>" method="post" class="row g-2 mb-4 bg-white p-3 rounded border">
                    <div class="col-md-3"><input type="text" name="judul" class="form-control" placeholder="Judul" required></div>
                    <div class="col-md-2"><input type="text" name="kategori" class="form-control" placeholder="Kategori" required></div>
                    <div class="col-md-2"><input type="date" name="tanggal" class="form-control" required></div>
                    <div class="col-md-3"><input type="text" name="deskripsi" class="form-control" placeholder="Deskripsi"></div>
                    <div class="col-md-2"><button type="submit" class="btn btn-success w-100">Simpan</button></div>
                </form>

                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($kegiatan)): ?>
                            <?php foreach($kegiatan as $row): ?>
                            <tr>
                                <td><?= esc($row['tanggal_pelaksanaan']) ?></td>
                                <td><?= esc($row['judul']) ?></td>
                                <td><?= esc($row['kategori']) ?></td>
                                <td><?= esc($row['deskripsi']) ?></td>
                                <td>
                                    <button type="button" class="btn btn-warning btn-sm text-white" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">Edit</button>
                                    <a href="<?= base_url('dashboard/kegiatan/hapus/'.$row['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kegiatan ini?')">Hapus</a>
                                </td>
                            </tr>

                            <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-warning text-dark">
                                            <h5 class="modal-title fw-bold">Edit Kegiatan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="<?= base_url('dashboard/kegiatan/update') ?>" method="post">
                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <div class="mb-3">
                                                    <label class="form-label">Judul Kegiatan</label>
                                                    <input type="text" name="judul" class="form-control" value="<?= esc($row['judul']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Kategori</label>
                                                    <input type="text" name="kategori" class="form-control" value="<?= esc($row['kategori']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Tanggal Pelaksanaan</label>
                                                    <input type="date" name="tanggal" class="form-control" value="<?= esc($row['tanggal_pelaksanaan']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Deskripsi</label>
                                                    <input type="text" name="deskripsi" class="form-control" value="<?= esc($row['deskripsi']) ?>">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Belum ada kegiatan yang terdaftar.</td>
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