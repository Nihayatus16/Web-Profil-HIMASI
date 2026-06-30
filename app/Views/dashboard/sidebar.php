<div class="d-flex flex-column flex-shrink-0 p-3 bg-dark text-white" style="width: 250px; min-height: 100vh;">
    <a href="<?= base_url('dashboard') ?>" class="text-white text-decoration-none mb-3">
        <span class="fs-4 fw-bold">Admin HIMASI</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="<?= base_url('dashboard') ?>" class="nav-link text-white <?= uri_string() == 'dashboard' ? 'active bg-primary' : '' ?>">Dashboard</a>
        </li>
        <li>
            <a href="<?= base_url('dashboard/aspirasi') ?>" class="nav-link text-white <?= uri_string() == 'dashboard/aspirasi' ? 'active bg-primary' : '' ?>">Kelola Aspirasi</a>
        </li>
        <li>
            <a href="<?= base_url('dashboard/pengurus') ?>" class="nav-link text-white <?= uri_string() == 'dashboard/pengurus' ? 'active bg-primary' : '' ?>">Kelola Pengurus</a>
        </li>
        <li>
            <a href="<?= base_url('dashboard/kegiatan') ?>" class="nav-link text-white <?= uri_string() == 'dashboard/kegiatan' ? 'active bg-primary' : '' ?>">Kelola Kegiatan</a>
        </li>
        <li>
            <a href="<?= base_url('dashboard/berkas') ?>" class="nav-link text-white <?= uri_string() == 'dashboard/berkas' ? 'active bg-primary' : '' ?>">Kelola Download</a>
        </li>
    </ul>
    <hr>
    
    <a href="<?= base_url('/') ?>" target="_blank" class="btn btn-outline-light w-100 mb-2">
        <i class="bi bi-globe me-1"></i> Lihat Website
    </a>
    
    <a href="<?= base_url('logout') ?>" class="btn btn-danger w-100">
        <i class="bi bi-box-arrow-right me-1"></i> Logout
    </a>
</div>