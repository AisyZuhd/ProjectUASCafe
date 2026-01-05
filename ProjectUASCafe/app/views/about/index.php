<div class="container mt-5">
    <div class="row align-items-center animate-fade-up">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <h1 class="display-4 fw-bold text-primary mb-3">Tentang Go Cafe</h1>
            <p class="lead text-muted mb-4">
                Nikmati pengalaman kuliner terbaik dengan kemudahan pemesanan dalam genggaman Anda.
            </p>
            <p class="mb-4 text-justify">
                Go Cafe hadir sebagai solusi modern bagi pecinta kopi dan kuliner. Aplikasi ini dirancang khusus untuk mempermudah Anda dalam menjelajahi berbagai menu spesial kami, mulai dari kopi pilihan, hidangan utama yang lezat, hingga camilan peneman santai.
            </p>
            <p class="mb-5 text-justify">
                Dengan antarmuka yang ramah pengguna, Anda dapat melihat detail menu, harga, dan melakukan pemesanan tanpa harus mengantre. Kami berkomitmen untuk menyajikan rasa otentik dan pelayanan terbaik bagi setiap pelanggan.
            </p>
            <?php if (isset($_SESSION['login'])) : ?>
                <a href="<?= BASEURL; ?>/menu" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">
                    <i class="bi bi-cup-straw me-2"></i> Lihat Menu
                </a>
            <?php else : ?>
                <a href="<?= BASEURL; ?>/login" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Login untuk Pesan
                </a>
            <?php endif; ?>
        </div>
        <div class="col-lg-6 text-center">
            <div class="p-4 bg-white rounded-5 shadow-lg position-relative overflow-hidden">
                <div class="display-1 text-primary mb-3">
                    <i class="bi bi-shop-window"></i>
                </div>
                <h3 class="fw-bold mb-3">Kenyamanan Anda, Prioritas Kami</h3>
                <p class="text-muted">
                    Kami memadukan teknologi dan rasa untuk menciptakan momen berharga di setiap tegukan dan gigitan.
                </p>
                
                <div class="row mt-4 g-3">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-4">
                            <i class="bi bi-wifi fs-2 text-primary"></i>
                            <h6 class="mt-2 fw-bold">Free WiFi</h6>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-4">
                            <i class="bi bi-music-note-beamed fs-2 text-primary"></i>
                            <h6 class="mt-2 fw-bold">Live Music</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
