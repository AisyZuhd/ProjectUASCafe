<?php
// Jika session belum ada, buat array kosong agar tidak error Warning
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}
?>

<div class="container mt-5">
    <h2 class="mb-4"><i class="bi bi-cart3"></i> Keranjang Belanja</h2>
    <div class="row">
        <div class="col-md-8">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Menu</th>
                            <th>Harga</th>
                            <th class="text-center">Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($data['menu_keranjang'])) : ?>
                            <?php foreach ($data['menu_keranjang'] as $item) : ?>
                                <tr>
                                    <td><span class="fw-bold"><?= $item['nama_menu']; ?></span></td>
                                    <td>Rp<?= number_format($item['harga'], 0, ',', '.'); ?></td>
                                    <td class="text-center" style="min-width: 120px;">
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            <a href="<?= BASEURL; ?>/keranjang/kurang/<?= $item['id_menu']; ?>" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 30px; height: 30px; padding: 0; line-height: 28px;">-</a>
                                            <span class="fw-bold"><?= $item['jumlah']; ?></span>
                                            <a href="<?= BASEURL; ?>/keranjang/tambah/<?= $item['id_menu']; ?>" class="btn btn-sm btn-outline-primary rounded-circle" style="width: 30px; height: 30px; padding: 0; line-height: 28px;">+</a>
                                        </div>
                                    </td>
                                    <td>Rp<?= number_format($item['subtotal'], 0, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>

                            <tr class="table-light">
                                <td colspan="3" class="text-end"><strong>Total Harga:</strong></td>
                                <td><strong>Rp<?= number_format($data['total_harga'], 0, ',', '.'); ?></strong></td>
                            </tr>
                        <?php else : ?>
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <i class="bi bi-cart-x fs-1 text-muted"></i>
                                    <p>Keranjang kosong. <a href="<?= BASEURL; ?>/menu">Pesan sekarang!</a></p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 shadow-sm border-0 rounded-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Ringkasan</h4>
                    <a href="<?= BASEURL; ?>/keranjang/hapus" class="btn btn-sm btn-outline-danger" onclick="return confirm('Kosongkan keranjang?')">
                        <i class="bi bi-trash"></i> Reset
                    </a>
                </div>
                <hr>
                <form action="<?= BASEURL; ?>/keranjang/checkout" method="post">
                    <div class="mb-3">
                        <label for="no_meja" class="form-label fw-bold">Nomor Meja</label>
                        <select class="form-select rounded-pill" id="no_meja" name="no_meja" required>
                            <option value="" selected disabled>Pilih Nomor Meja</option>
                            <?php for ($i = 1; $i <= 20; $i++) : ?>
                                <option value="<?= $i; ?>">Meja <?= $i; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-select rounded-pill" required>
                            <option value="" disabled selected>Pilih metode...</option>
                            <option value="Cash">Cash (Bayar di Kasir)</option>
                            <option value="QRIS">QRIS (Gopay/OVO/Dana)</option>
                            <option value="Debit">Debit Card</option>
                        </select>
                    </div>

                    <input type="hidden" name="total_harga" value="<?= $total_bayar ?? 0; ?>">

                    <button type="submit" class="btn btn-success w-100 py-2 rounded-pill fw-bold">
                        <i class="bi bi-bag-check"></i> Pesan Sekarang
                    </button>
                    <script>
                        document.querySelector('form').onsubmit = function() {
                            document.getElementById('btn-pesan').disabled = true;
                            document.getElementById('btn-pesan').innerHTML = 'Memproses...';
                        };
                    </script>
                </form>
            </div>
        </div>
    </div>
</div>