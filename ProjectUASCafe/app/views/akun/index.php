<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden animate-fade-up">
                <div class="card-body p-5 text-center">
                    <div class="mb-4">
                        <?php 
                        $foto = !empty($data['user']['gambar']) ? $data['user']['gambar'] : 'default.jpg';
                        ?>
                        <div class="d-inline-block p-1 rounded-circle bg-light position-relative">
                           <img src="<?= BASEURL; ?>/img/profile/<?= $foto; ?>" 
                                alt="Profile" 
                                class="rounded-circle shadow-sm object-fit-cover" 
                                width="120" height="120"
                                onerror="this.src='https://ui-avatars.com/api/?name=<?= $data['user']['username']; ?>&background=random'">
                        </div>
                    </div>
                    
                    <h3 class="fw-bold mb-1"><?= $data['user']['nama_lengkap'] ?? $data['user']['username']; ?></h3>
                    <p class="text-muted mb-2">@<?= $data['user']['username']; ?></p>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-4">
                        <?= ucfirst($data['user']['role']); ?>
                    </span>
                    
                    <div class="d-grid gap-3">
                        <a href="<?= BASEURL; ?>/akun/edit" class="btn btn-outline-primary rounded-pill py-2">
                            <i class="bi bi-pencil me-2"></i> Edit Profil
                        </a>
                        <a href="<?= BASEURL; ?>/login/logout" class="btn btn-danger rounded-pill py-2">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4 text-muted small">
                <p>Terdaftar sebagai Member Go Cafe</p>
            </div>
        </div>
    </div>
</div>
