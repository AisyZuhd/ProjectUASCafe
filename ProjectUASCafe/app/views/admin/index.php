<div class="container mt-4 animate-fade-up">
    <div class="p-5 mb-4 bg-light rounded-4 shadow-sm">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold text-primary">Halo, <?= $_SESSION['nama']; ?>!</h1>
            <p class="col-md-8 fs-4 text-muted">Selamat datang di dashboard pengelolaan Cafe. Di sini Anda bisa memantau performa penjualan dan mengelola menu dengan mudah.</p>
            <hr class="my-4">
            <p>Gunakan navigasi di atas untuk mengakses laporan pesanan atau manajemen menu.</p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card bg-white h-100 border-0 shadow-sm rounded-4 p-3 border-start border-primary border-5">
                <div class="d-flex align-items-center">
                    <div class="icon-shape bg-primary text-white rounded-circle p-3 me-3">
                        <i class="bi bi-cup-hot fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">Total Menu</h6>
                        <h3 class="fw-bold mb-0"><?= $data['ringkasan']['total_menu'] ?? 0; ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-white h-100 border-0 shadow-sm rounded-4 p-3 border-start border-success border-5">
                <div class="d-flex align-items-center">
                    <div class="icon-shape bg-success text-white rounded-circle p-3 me-3">
                        <i class="bi bi-cash-stack fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">Total Pendapatan</h6>
                        <h3 class="fw-bold mb-0">Rp<?= number_format($data['ringkasan']['total_pendapatan'] ?? 0, 0, ',', '.'); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-white h-100 border-0 shadow-sm rounded-4 p-3 border-start border-warning border-5">
                <div class="d-flex align-items-center">
                    <div class="icon-shape bg-warning text-white rounded-circle p-3 me-3">
                        <i class="bi bi-clock-history fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">Pesanan Aktif</h6>
                        <h3 class="fw-bold mb-0"><?= $data['ringkasan']['pesanan_aktif'] ?? 0; ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>