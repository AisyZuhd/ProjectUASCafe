<?php
class Admin extends Controller
{
    public function __construct()
    {
        // Cek apakah sudah login & role-nya admin
        if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
            header('Location: ' . BASEURL . '/login');
            exit;
        }
    }

    // Halaman Dashboard Utama Admin
    public function index()
    {
        $data['judul'] = 'Dashboard Admin';

        // Pastikan memanggil model Admin_model dan menyimpannya di index 'ringkasan'
        $data['ringkasan'] = $this->model('Admin_model')->getRingkasan();

        $this->view('templates/header', $data);
        $this->view('admin/index', $data);
        $this->view('templates/footer');
    }

    // Halaman Riwayat Pesanan (Menggunakan View PostgreSQL)
    public function pesanan()
    {
        $data['judul'] = 'Laporan Pesanan';

        // Pastikan memanggil model Pesanan_model dan method getLaporanView
        $data['pesanan'] = $this->model('Pesanan_model')->getLaporanView();

        $this->view('templates/header', $data);
        $this->view('admin/pesanan', $data); // Data dikirim ke sini
        $this->view('templates/footer');
    }

    public function proses($id)
    {
        // Pastikan pemanggilan model sudah benar
        if ($this->model('Pesanan_model')->ubahStatus($id, 'Selesai') > 0) {
            header('Location: ' . BASEURL . '/admin/pesanan');
            exit;
        } else {
            // Jika gagal, beritahu errornya agar tidak putih saja
            echo "Gagal mengubah status. ID tidak ditemukan atau Prosedur bermasalah.";
            exit;
        }
    }

    public function tambah_menu()
    {
        $nama_file = $_FILES['gambar']['name'];
        $tmp_name = $_FILES['gambar']['tmp_name'];
        $error = $_FILES['gambar']['error'];
        $nama_baru = 'default.jpg'; // Default value

        // Jika ada gambar diupload (error === 0)
        if ($error === 0) {
            $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
            $nama_baru = uniqid() . '.' . $ekstensi;

            // CARA TERAMAN: Gunakan direktori relatif terhadap file ini
            $tujuan = dirname(__DIR__, 2) . '/public/img/menu/' . $nama_baru;

            if (!move_uploaded_file($tmp_name, $tujuan)) {
                echo "<script>alert('Gagal upload gambar!'); window.location='" . BASEURL . "/menu';</script>";
                exit;
            }
        }

        if ($this->model('Menu_model')->tambahDataMenu($_POST, $nama_baru) > 0) {
            header('Location: ' . BASEURL . '/menu');
            exit;
        } else {
             echo "<script>alert('Gagal tambah menu!'); window.location='" . BASEURL . "/menu';</script>";
        }
    }

    public function ubah_menu()
    {
        $nama_file = $_FILES['gambar']['name'];
        $tmp_name = $_FILES['gambar']['tmp_name'];
        $error = $_FILES['gambar']['error'];
        $nama_baru = null; 

        // Jika ada gambar diupload (error === 0)
        if ($error === 0) {
            $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
            $nama_baru = uniqid() . '.' . $ekstensi;
            $tujuan = dirname(__DIR__, 2) . '/public/img/menu/' . $nama_baru;

            if (!move_uploaded_file($tmp_name, $tujuan)) {
                echo "<script>alert('Gagal upload gambar!'); window.location='" . BASEURL . "/menu';</script>";
                exit;
            }
        }

        // Jalankan update
        $this->model('Menu_model')->ubahDataMenu($_POST, $nama_baru);
        
        // Redirect selalu, terlepas ada rowCount yang berubah atau tidak (misal cuma ganti nama ke nama sama)
        header('Location: ' . BASEURL . '/menu');
        exit;
    }

    public function hapus_menu($id)
    {
        if ($this->model('Menu_model')->hapusDataMenu($id) > 0) {
            header('Location: ' . BASEURL . '/menu');
            exit;
        }
    }

    public function ubahStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id_pesanan'];
            $status = $_POST['status'];

            if ($this->model('Pesanan_model')->ubahStatus($id, $status) > 0) {
                header('Location: ' . BASEURL . '/admin/pesanan');
                exit;
            }
        }
    }

    public function detail($id)
    {
        ob_start(); // Buffer output to catch any stray HTML/Text
        try {
            $detail = $this->model('Pesanan_model')->getDetailPesanan($id);
            ob_clean(); // Discard any prior output
            header('Content-Type: application/json');
            echo json_encode($detail);
        } catch (Exception $e) {
            ob_clean();
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Server Error: ' . $e->getMessage()]);
        }
    }

    public function qr_code()
    {
        $data['judul'] = 'QR Code Menu';
        
        // --- LOGIC IP ADDRESS OTOMATIS (IMPROVED) ---
        $ip_server = $this->getLocalIpAddress();

        // Fallback jika tetap localhost
        if ($ip_server == '127.0.0.1' || $ip_server == '::1') {
             $ip_server = 'localhost'; 
        }

        // Logic baru: Force replace Hostname apapun (termasuk .test / .local) dengan IP Address
        // 1. Parse BASEURL saat ini
        $parsed_url = parse_url(BASEURL);
        
        // 2. Reconstruct URL dengan IP
        $scheme = isset($parsed_url['scheme']) ? $parsed_url['scheme'] . '://' : 'http://';
        $port = isset($parsed_url['port']) ? ':' . $parsed_url['port'] : '';
        $path = isset($parsed_url['path']) ? $parsed_url['path'] : '/';
        $query = isset($parsed_url['query']) ? '?' . $parsed_url['query'] : '';

        // FIX LARAGON PATH: Jika path dimulai dengan /ProjectUASCafe dan belum ada /htdocs
        if (strpos($path, '/htdocs') === false && strpos($path, '/ProjectUASCafe') === 0) {
            $path = '/htdocs' . $path;
        }
        
        // Ganti host dengan IP + Port (jika ada)
        $base_url_fixed = $scheme . $ip_server . $port . $path . $query;
        
        $data['link_qr'] = $base_url_fixed;
        $data['ip_address'] = $ip_server . $port; // Tampilkan port
        $data['debug_url'] = $base_url_fixed; // Kirim URL lengkap untuk ditampilkan

        $this->view('templates/header', $data);
        $this->view('admin/qrcode', $data);
        $this->view('templates/footer');
    }

    private function getLocalIpAddress() {
        // Prioritas 1: Coba ambil IP LAN yang valid via gethostbynamel
        $ips = gethostbynamel(gethostname());
        if ($ips && is_array($ips)) {
            foreach ($ips as $ip) {
                // Filter IP Loopback & IP Privat (biasanya 192.168.x.x, 10.x.x.x, 172.x.x.x)
                if ($ip !== '127.0.0.1' && $ip !== '::1') {
                    // Sederhana: ambil IP pertama yang bukan loopback
                    return $ip; 
                }
            }
        }

        // Prioritas 2: Parsing ipconfig (Khusus Windows) jika metode di atas gagal/hanya return loopback
        $output = [];
        @exec('ipconfig', $output);
        foreach ($output as $line) {
            // RegEx cari IPv4 Address............: 192.168.x.x
            if (preg_match('/IPv4 Address.*:\s*([\d\.]+)/', $line, $matches)) {
                 $ip = $matches[1];
                 if ($ip !== '127.0.0.1') return $ip;
            }
        }

        // Fallback terakhir
        return getHostByName(getHostName());
    }

}
