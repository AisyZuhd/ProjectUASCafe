<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5 animate-fade-up">
        <div>
            <h2 class="fw-bold mb-0">Menu Spesial</h2>
            <p class="text-muted mb-0">Temukan rasa favoritmu hari ini</p>
        </div>
        <div class="mt-3 mt-md-0">
             <?php if (isset($_SESSION['no_meja']) && $_SESSION['no_meja'] !== '-') : ?>
                 <span class="badge bg-white text-dark shadow-sm py-2 px-3 border rounded-pill">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> Meja <?= $_SESSION['no_meja']; ?>
                 </span>
             <?php endif; ?>
        </div>
    </div>

    <!-- Categories -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-5 animate-fade-up" style="animation-delay: 0.1s;">
        <a href="<?= BASEURL; ?>/menu" class="btn <?= ($data['active_category'] == 'all') ? 'btn-primary' : 'btn-outline-primary'; ?> rounded-pill px-4" onclick="saveScroll()">Semua</a>
        <a href="<?= BASEURL; ?>/menu/kategori/1" class="btn <?= ($data['active_category'] == 1) ? 'btn-primary' : 'btn-outline-primary'; ?> rounded-pill px-4" onclick="saveScroll()">Kopi</a>
        <a href="<?= BASEURL; ?>/menu/kategori/2" class="btn <?= ($data['active_category'] == 2) ? 'btn-primary' : 'btn-outline-primary'; ?> rounded-pill px-4" onclick="saveScroll()">Non-Kopi</a>
        <a href="<?= BASEURL; ?>/menu/kategori/3" class="btn <?= ($data['active_category'] == 3) ? 'btn-primary' : 'btn-outline-primary'; ?> rounded-pill px-4" onclick="saveScroll()">Makanan</a>
    </div>

    <!-- Menu Grid -->
    <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-4 g-3 g-md-4 animate-fade-up" style="animation-delay: 0.2s;">
        <?php foreach ($data['menu'] as $m) : ?>
            <div class="col">
                <div class="card h-100 shadow-sm" id="menu-<?= $m['id_menu']; ?>">
                    <?php
                    $gambar = (!empty($m['gambar'])) ? $m['gambar'] : 'default.jpg';
                    $src_gambar = BASEURL . '/img/menu/' . $gambar;
                    ?>
                    
                    <div class="position-relative overflow-hidden bg-light" style="padding-top: 75%;">
                        <img src="<?= $src_gambar; ?>"
                            class="card-img-top position-absolute top-0 start-0 w-100 h-100"
                            alt="<?= $m['nama_menu']; ?>"
                            style="object-fit: cover;">
                        <div class="position-absolute top-0 end-0 m-2">
                             <span class="badge bg-white text-dark shadow-sm rounded-pill">
                                Rp<?= number_format($m['harga'], 0, ',', '.'); ?>
                             </span>
                        </div>
                    </div>

                    <div class="card-body d-flex flex-column text-center p-4">
                        <h6 class="card-title fw-bold mb-1 text-truncate"><?= $m['nama_menu']; ?></h6>
                        <!-- <p class="small text-muted mb-3">Deskripsi singkat menu...</p> -->
                        
                        <div class="mt-auto pt-3">
                            <?php if ($_SESSION['role'] == 'customer') : ?>
                                <a href="<?= BASEURL; ?>/keranjang/tambah/<?= $m['id_menu']; ?>" 
                                   class="btn btn-outline-primary btn-sm w-100 rounded-pill hover-filled"
                                   onclick="saveScroll()">
                                    <i class="bi bi-plus-lg"></i> Tambah
                                </a>
                            <?php elseif ($_SESSION['role'] == 'admin') : ?>
    <div class="d-flex gap-2">
         <button type="button" 
                class="btn btn-outline-success btn-sm w-100 rounded-pill tombolUbah"
                data-bs-toggle="modal" 
                data-bs-target="#modalUbah"
                data-id="<?= $m['id_menu']; ?>"
                data-nama="<?= $m['nama_menu']; ?>"
                data-harga="<?= $m['harga']; ?>"
                data-kategori="<?= $m['id_kategori']; ?>">
            <i class="bi bi-pencil"></i> Edit
        </button>
         <a href="<?= BASEURL; ?>/admin/hapus_menu/<?= $m['id_menu']; ?>"
            class="btn btn-outline-danger btn-sm w-100 rounded-pill"
            onclick="return confirm('Yakin ingin menghapus menu ini?');">
            <i class="bi bi-trash"></i> Hapus
        </a>
    </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Floating Cart for Mobile -->


<!-- Floating Add Button (Admin) -->
<?php if ($_SESSION['role'] == 'admin') : ?>
    <div class="position-fixed bottom-0 end-0 p-4" style="z-index: 1030;">
        <button type="button" class="btn btn-primary rounded-circle shadow-lg p-3" data-bs-toggle="modal" data-bs-target="#modalTambah" style="width: 60px; height: 60px;">
            <i class="bi bi-plus-lg fs-4"></i>
        </button>
    </div>
<?php endif; ?>

<!-- Modal Tambah Menu -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold position-relative">
                    Tambah Menu
                    <div class="position-absolute bottom-0 start-0 w-50" style="height: 3px; background: var(--primary);"></div>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= BASEURL; ?>/admin/tambah_menu" method="post" enctype="multipart/form-data">
                <div class="modal-body pt-4">
                    <div class="form-floating mb-3">
                        <input type="text" name="nama_menu" class="form-control rounded-4" id="namaMenu" placeholder="Nama Menu" required>
                        <label for="namaMenu">Nama Menu</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" name="harga" class="form-control rounded-4" id="hargaMenu" placeholder="Harga" required>
                        <label for="hargaMenu">Harga (Rp)</label>
                    </div>
                    <div class="form-floating mb-3">
                        <select name="id_kategori" class="form-select rounded-4" id="kategoriMenu">
                            <option value="1">Kopi</option>
                            <option value="2">Non-Kopi</option>
                            <option value="3">Makanan</option>
                        </select>
                        <label for="kategoriMenu">Kategori</label>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted ms-1">Foto Menu</label>
                        <input type="file" name="gambar" class="form-control rounded-4" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-link text-muted text-decoration-none" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ubah Menu -->
<div class="modal fade" id="modalUbah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold position-relative">
                    Ubah Menu
                    <div class="position-absolute bottom-0 start-0 w-50" style="height: 3px; background: var(--primary);"></div>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= BASEURL; ?>/admin/ubah_menu" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id_menu" id="idMenuUbah">
                <div class="modal-body pt-4">
                    <div class="form-floating mb-3">
                        <input type="text" name="nama_menu" class="form-control rounded-4" id="namaMenuUbah" placeholder="Nama Menu" required>
                        <label for="namaMenuUbah">Nama Menu</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" name="harga" class="form-control rounded-4" id="hargaMenuUbah" placeholder="Harga" required>
                        <label for="hargaMenuUbah">Harga (Rp)</label>
                    </div>
                    <div class="form-floating mb-3">
                        <select name="id_kategori" class="form-select rounded-4" id="kategoriMenuUbah">
                            <option value="1">Kopi</option>
                            <option value="2">Non-Kopi</option>
                            <option value="3">Makanan</option>
                        </select>
                        <label for="kategoriMenuUbah">Kategori</label>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted ms-1">Ganti Foto (Opsional)</label>
                        <input type="file" name="gambar" class="form-control rounded-4" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-link text-muted text-decoration-none" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">Update Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Script sederhana untuk mengisi modal Ubah
    const tombolUbah = document.querySelectorAll('.tombolUbah');
    tombolUbah.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nama = this.dataset.nama;
            const harga = this.dataset.harga;
            const kategori = this.dataset.kategori;

            document.getElementById('idMenuUbah').value = id;
            document.getElementById('namaMenuUbah').value = nama;
            document.getElementById('hargaMenuUbah').value = harga;
            document.getElementById('kategoriMenuUbah').value = kategori;
        });
    });
</script>