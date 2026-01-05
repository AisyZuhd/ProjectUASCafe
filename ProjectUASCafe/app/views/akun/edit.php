<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden animate-fade-up">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h4 class="mb-0 fw-bold">Edit Profil</h4>
                </div>
                <div class="card-body p-5">
                    <form action="<?= BASEURL; ?>/akun/update" method="post" enctype="multipart/form-data">
                        <div class="text-center mb-4">
                            <?php 
                            $foto = !empty($data['user']['gambar']) ? $data['user']['gambar'] : 'default.jpg';
                            ?>
                            <img src="<?= BASEURL; ?>/img/profile/<?= $foto; ?>" 
                                 alt="Profile" 
                                 class="rounded-circle shadow-sm object-fit-cover" 
                                 width="120" height="120">
                            <div class="mt-3">
                                <label for="gambar" class="btn btn-sm btn-outline-primary rounded-pill">
                                    <i class="bi bi-camera"></i> Ganti Foto
                                </label>
                                <input type="file" name="gambar" id="gambar" class="d-none" accept="image/*" onchange="previewImage(this)">
                            </div>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" name="nama_lengkap" class="form-control rounded-4" id="nama" value="<?= $data['user']['nama_lengkap']; ?>" required>
                            <label for="nama">Nama Lengkap</label>
                        </div>

                        <div class="form-floating mb-4">
                            <input type="text" name="username" class="form-control rounded-4" id="username" value="<?= $data['user']['username']; ?>" required>
                            <label for="username">Username</label>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary rounded-pill py-3 fw-bold">Simpan Perubahan</button>
                            <a href="<?= BASEURL; ?>/akun" class="btn btn-light rounded-pill py-3">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.querySelector('img.rounded-circle').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
