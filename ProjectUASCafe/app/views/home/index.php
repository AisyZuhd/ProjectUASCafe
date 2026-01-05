<div class="container min-vh-100 d-flex align-items-center">
    <div class="row align-items-center w-100 animate-fade-up">
        <div class="col-lg-6 pe-lg-5">
            <span class="badge bg-warning text-dark rounded-pill px-3 mb-3 shadow-sm">Kopi Asli Indonesia</span>
            <h1 class="display-3 fw-bold lh-1 mb-4">
                Nikmati Momen <br>
                <span class="text-primary">Terbaikmu</span> Di Sini
            </h1>
            <p class="lead text-muted mb-5">
                Rasakan kehangatan dalam setiap cangkir. Kami menyajikan kopi pilihan dan hidangan lezat dengan suasana yang menenangkan.
            </p>
            <div class="d-flex gap-3">
                <?php 
                // Cek status login untuk menentukan tujuan link
                $link_pesan = (isset($_SESSION['login'])) ? BASEURL . '/menu' : BASEURL . '/login';
                ?>
                <a class="btn btn-primary btn-lg shadow-lg" href="<?= $link_pesan; ?>" role="button">
                    <i class="bi bi-cup-hot me-2"></i> Pesan Sekarang
                </a>
            </div>

            <!-- Banner Nomor Meja (Dihapus karena sekarang full manual) -->
        </div>
        <div class="col-lg-6 mt-5 mt-lg-0 text-center">
            <div class="position-relative">
                <div class="bg-primary position-absolute top-50 start-50 translate-middle rounded-circle opacity-10" 
                     style="width: 120%; height: 120%; z-index: -1; filter: blur(50px);"></div>
                <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=800"
                     class="img-fluid rounded-4 shadow-lg card-img-top" 
                     style="transform: rotate(2deg);" 
                     alt="Cafe Ambience">
            </div>
        </div>
    </div>
</div>