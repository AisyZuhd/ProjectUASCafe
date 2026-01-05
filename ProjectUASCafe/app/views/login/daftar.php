<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow border-0 rounded-4 p-4">
                <div class="card-body text-center">
                    <i class="bi bi-person-plus-fill text-success" style="font-size: 4rem;"></i>
                    <h3 class="fw-bold mt-2">Daftar Akun</h3>
                    <p class="text-muted">Buat akun untuk mulai menikmati kopi kami</p>

                    <form action="<?= BASEURL; ?>/login/simpanUser" method="post">
                        <div class="mb-3 text-start">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control rounded-pill" placeholder="Nama Anda" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control rounded-pill" placeholder="username123" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control rounded-pill" placeholder="******" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100 rounded-pill py-2">Daftar Akun</button>
                    </form>

                    <div class="mt-3">
                        <a href="<?= BASEURL; ?>/login" class="text-muted text-decoration-none small">Sudah punya akun? Kembali ke Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>