<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pengurus | HIMASI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="d-flex">
        <?= view('dashboard/sidebar') ?>
        
        <div class="flex-grow-1 p-4">
            <div class="card p-4 shadow-sm border-0">
                <h4 class="fw-bold mb-4">Kelola Data Pengurus</h4>
                
                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('dashboard/pengurus/save') ?>" method="post" enctype="multipart/form-data" class="mb-4 p-3 border rounded bg-white">
                    <div class="row g-2">
                        <div class="col-md-3"><input type="text" name="nama" class="form-control" placeholder="Nama" required></div>
                        <div class="col-md-2"><input type="text" name="jabatan" class="form-control" placeholder="Jabatan" required></div>
                        <div class="col-md-2"><input type="text" name="divisi" class="form-control" placeholder="Divisi" required></div>
                        <div class="col-md-1"><input type="text" name="angkatan" class="form-control" placeholder="Angkatan" required></div>
                        <div class="col-md-3"><input type="file" name="foto" class="form-control" required></div>
                        <div class="col-md-1"><button type="submit" class="btn btn-success w-100">+</button></div>
                    </div>
                </form>

                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Divisi</th>
                            <th>Angkatan</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($pengurus)): ?>
                            <?php foreach($pengurus as $p): ?>
                            <tr>
                                <td><?= esc($p['nama']) ?></td>
                                <td><?= esc($p['jabatan']) ?></td>
                                <td><?= esc($p['divisi']) ?></td>
                                <td><?= esc($p['angkatan']) ?></td>
                                <td><img src="<?= base_url('uploads/'.$p['foto']) ?>" width="50" alt="Foto"></td>
                                <td>
                                    <button type="button" class="btn btn-warning btn-sm text-white" data-bs-toggle="modal" data-bs-target="#editModal<?= $p['id'] ?>">Edit</button>
                                    
                                    <a href="<?= base_url('dashboard/pengurus/hapus/'.$p['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus pengurus ini?')">Hapus</a>
                                </td>
                            </tr>

                            <div class="modal fade" id="editModal<?= $p['id'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-warning text-dark">
                                            <h5 class="modal-title fw-bold">Edit Pengurus</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="<?= base_url('dashboard/pengurus/update') ?>" method="post" enctype="multipart/form-data">
                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                                <div class="mb-3">
                                                    <label class="form-label">Nama</label>
                                                    <input type="text" name="nama" class="form-control" value="<?= esc($p['nama']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Jabatan</label>
                                                    <input type="text" name="jabatan" class="form-control" value="<?= esc($p['jabatan']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Divisi</label>
                                                    <input type="text" name="divisi" class="form-control" value="<?= esc($p['divisi']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Angkatan</label>
                                                    <input type="text" name="angkatan" class="form-control" value="<?= esc($p['angkatan']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Foto Baru (Opsional)</label>
                                                    <input type="file" name="foto" class="form-control">
                                                    <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto.</small>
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
                                <td colspan="6" class="text-center">Belum ada data pengurus.</td>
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