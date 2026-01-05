<footer class="text-center py-4 mt-5 bg-white border-top">
    <p class="text-muted">&copy; 2025 Project UAS Cafe - All Rights Reserved</p>
</footer>


<!-- Mobile Bottom Nav -->
<!-- Mobile Bottom Nav -->
<nav class="navbar fixed-bottom navbar-light bg-white border-top d-lg-none shadow-lg pb-safe">
    <div class="container-fluid justify-content-around">
        <?php if (isset($_SESSION['login']) && $_SESSION['role'] == 'admin') : ?>
            <a href="<?= BASEURL; ?>/menu" class="nav-link text-center small text-muted px-1">
                <i class="bi bi-cup-straw fs-6"></i><br>Menu
            </a>
            <a href="<?= BASEURL; ?>" class="nav-link text-center small text-muted px-1">
                <i class="bi bi-house fs-6"></i><br>Home
            </a>
             <a href="<?= BASEURL; ?>/about" class="nav-link text-center small text-muted px-1">
                <i class="bi bi-info-circle fs-6"></i><br>About
            </a>
            <a href="<?= BASEURL; ?>/admin" class="nav-link text-center small text-muted px-1">
                <i class="bi bi-speedometer2 fs-6"></i><br>Dash
            </a>
            <a href="<?= BASEURL; ?>/admin/pesanan" class="nav-link text-center small text-muted px-1">
                <i class="bi bi-clipboard-data fs-6"></i><br>Lapor
            </a>
            <a href="<?= BASEURL; ?>/akun" class="nav-link text-center small text-muted px-1">
                 <img src="<?= BASEURL; ?>/img/profile/<?= $_SESSION['gambar'] ?? 'default.jpg'; ?>" 
                       alt="Profile" 
                       class="rounded-circle object-fit-cover" 
                       width="20" height="20">
                       <br>Akun
            </a>
        <?php else : ?>
            <a href="<?= BASEURL; ?>" class="nav-link text-center small text-muted px-1">
                <i class="bi bi-house fs-6"></i><br>Home
            </a>
            <?php if (isset($_SESSION['login'])) : ?>
                <a href="<?= BASEURL; ?>/menu" class="nav-link text-center small text-muted px-1">
                    <i class="bi bi-cup-straw fs-6"></i><br>Menu
                </a>
                <a href="<?= BASEURL; ?>/keranjang" class="nav-link text-center small text-dark fw-bold position-relative px-1">
                    <i class="bi bi-cart3 fs-6"></i>
                    <?php if (isset($_SESSION['keranjang']) && count($_SESSION['keranjang']) > 0) : ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; transform: translate(-50%, 0) !important;">
                            <?= count($_SESSION['keranjang']); ?>
                        </span>
                    <?php endif; ?>
                    <br>Cart
                </a>
            <?php endif; ?>
            <a href="<?= BASEURL; ?>/about" class="nav-link text-center small text-muted px-1">
                <i class="bi bi-info-circle fs-6"></i><br>About
            </a>
            <a href="<?= (isset($_SESSION['login'])) ? BASEURL . '/akun' : BASEURL . '/login'; ?>" class="nav-link text-center small text-muted px-1">
                <?php if(isset($_SESSION['login'])): ?>
                    <img src="<?= BASEURL; ?>/img/profile/<?= $_SESSION['gambar'] ?? 'default.jpg'; ?>" 
                       alt="Profile" 
                       class="rounded-circle object-fit-cover" 
                       width="20" height="20"><br>Akun
                <?php else: ?>
                    <i class="bi bi-person fs-6"></i><br>Login
                <?php endif; ?>
            </a>
        <?php endif; ?>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>