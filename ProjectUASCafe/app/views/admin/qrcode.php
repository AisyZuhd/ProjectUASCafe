<div class="container mt-5 mb-5 animate-fade-up">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-5">
                    <h2 class="fw-bold text-primary mb-3">Scan Menu</h2>
                    <p class="text-muted mb-4">Scan QR Code ini untuk membuka menu cafe di smartphone Anda.</p>
                    
                    <div class="bg-light p-4 rounded-4 d-inline-block mb-4 shadow-sm">
                        <!-- Menggunakan API QR Server untuk generate QR Code -->
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=<?= urlencode($data['link_qr']); ?>" 
                             alt="QR Code Menu" 
                             class="img-fluid" 
                             style="max-width: 250px;">
                    </div>
                    
                    <p class="small text-muted mt-3">
                        *Pastikan perangkat Anda terhubung ke jaringan (WiFi) yang sama dengan server : 
                        <strong><?= $data['ip_address']; ?></strong>
                    </p>
                    
                    <div class="alert alert-info mt-3 p-2 text-break">
                        <strong>Link QR:</strong> <br>
                        <a href="<?= $data['link_qr']; ?>" target="_blank"><?= $data['link_qr']; ?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
