<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <span class="text-blue-himasi fw-bold text-uppercase" style="font-size: 0.85rem;">Daftar Kegiatan</span>
                <h2 class="fw-bold mt-2">Program Kerja HIMASI</h2>
                <div class="mx-auto bg-primary rounded" style="width: 60px; height: 4px; background-color: #3b629b !important;"></div>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="p-4 bg-light text-center border-bottom text-secondary" style="font-size: 2.5rem;">👨‍💻</div>
                        <div class="card-body p-4">
                            <h5 class="fw-bold text-dark">HIMASI Tech Academy</h5>
                            <p class="text-muted small">Pelatihan intensif coding, web development, dan UI/UX design secara berkala untuk mempersiapkan mahasiswa menghadapi dunia industri.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="p-4 bg-light text-center border-bottom text-secondary" style="font-size: 2.5rem;">📣</div>
                        <div class="card-body p-4">
                            <h5 class="fw-bold text-dark">Sistem Informasi Seminar</h5>
                            <p class="text-muted small">Seminar nasional tahunan yang menghadirkan pakar IT dan praktisi profesional guna membahas tren teknologi masa kini.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="p-4 bg-light text-center border-bottom text-secondary" style="font-size: 2.5rem;">🤝</div>
                        <div class="card-body p-4">
                            <h5 class="fw-bold text-dark">HIMASI Peduli</h5>
                            <p class="text-muted small">Aksi pengabdian masyarakat berupa sosialisasi pemanfaatan teknologi digital dan internet sehat untuk desa binaan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?= $this->endSection() ?>