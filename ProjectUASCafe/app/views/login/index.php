<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow border-0 rounded-4 p-4">
                <div class="card-body text-center">
                    <i class="bi bi-person-circle text-primary" style="font-size: 4rem;"></i>
                    <h3 class="fw-bold mt-2">Login</h3>
                    <p class="text-muted">Silakan masuk untuk memesan</p>
                    
                    <form action="<?= BASEURL; ?>/login/prosesLogin" method="post">
                        <div class="mb-3 text-start">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control rounded-pill" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control rounded-pill" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">Masuk</button>
                    </form>

                    <div class="mt-4">
                        <p class="text-muted mb-0">Belum punya akun?</p>
                        <a href="<?= BASEURL; ?>/login/daftar" class="text-primary fw-bold text-decoration-none">Daftar Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>