<div class="container mt-5 animate-fade-up">
    <h3 class="mb-4 fw-bold text-primary">Laporan Pesanan</h3>
    
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive rounded-4">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-primary text-nowrap">
                        <tr>
                            <th class="py-3 ps-4">ID</th>
                            <th class="py-3">Tanggal</th>
                            <th class="py-3">Meja</th>
                            <th class="py-3">Customer</th>
                            <th class="py-3">Total Bayar</th>
                            <th class="py-3">Metode</th>
                            <th class="py-3">Status</th>
                            <th class="text-center py-3 pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['pesanan'] as $psn) : ?>
                            <tr>
                                <td class="ps-4 fw-bold text-primary">#<?= $psn['id_pesanan']; ?></td>
                                <td><?= date('d M Y, H:i', strtotime($psn['tanggal'])); ?></td>
                                <td><span class="badge bg-secondary rounded-pill"><?= $psn['no_meja'] ?? '-'; ?></span></td>
                                <td><span class="fw-semibold"><?= $psn['nama_user']; ?></span></td>
                                <td class="fw-bold text-success">Rp <?= number_format($psn['total_harga'], 0, ',', '.'); ?></td>
                                <td><span class="badge bg-info text-dark bg-opacity-25 border border-info rounded-pill px-3"><?= $psn['metode_pembayaran']; ?></span></td>
                                <td>
                                    <span class="badge rounded-pill px-3 <?= ($psn['status'] == 'Selesai') ? 'bg-success' : 'bg-warning text-dark'; ?>">
                                        <?= $psn['status']; ?>
                                    </span>
                                </td>
                                <td class="text-center pe-4">
                                    <?php if ($psn['status'] !== 'Selesai') : ?>
                                        <form action="<?= BASEURL; ?>/admin/ubahStatus" method="post" style="display:inline;">
                                            <input type="hidden" name="id_pesanan" value="<?= $psn['id_pesanan']; ?>">
                                            <input type="hidden" name="status" value="Selesai">
                                            <button type="submit" class="btn btn-success btn-sm rounded-pill shadow-sm" onclick="return confirm('Tandai pesanan selesai?')">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>
                                    <?php else : ?>
                                        <button class="btn btn-outline-secondary btn-sm rounded-pill" disabled>
                                            <i class="bi bi-file-earmark-check"></i>
                                        </button>
                                        <button type="button" class="btn btn-primary btn-sm btn-detail rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalDetail" data-id="<?= $psn['id_pesanan']; ?>">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($data['pesanan'])) : ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">Belum ada data pesanan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Rincian Pesanan #<span id="detailId"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="listDetail">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.btn-detail').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            document.getElementById('detailId').innerText = id;

            fetch('<?= BASEURL; ?>/admin/detail/' + id)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        console.error(data.error);
                        document.getElementById('listDetail').innerHTML = `<tr><td colspan="3" class="text-center text-danger">${data.error}</td></tr>`;
                        return;
                    }
                    if (!data || data.length === 0) {
                        document.getElementById('listDetail').innerHTML = '<tr><td colspan="3" class="text-center text-muted">Tidak ada item atau gagal memuat detail.</td></tr>';
                        return;
                    }
                    let html = '';
                    data.forEach(item => {
                        let namaMenu = item.nama_menu ? item.nama_menu : '<span class="text-danger">Menu telah dihapus</span>';
                        html += `<tr>
                        <td>${namaMenu}</td>
                        <td>${item.jumlah}</td>
                        <td>Rp ${parseInt(item.subtotal).toLocaleString('id-ID')}</td>
                    </tr>`;
                    });
                    document.getElementById('listDetail').innerHTML = html;
                });
        });
    });
</script>