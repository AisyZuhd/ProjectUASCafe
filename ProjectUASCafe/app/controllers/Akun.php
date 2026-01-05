<?php
class Akun extends Controller
{
    public function index()
    {
        if (!isset($_SESSION['login'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }

        $data['judul'] = 'Akun Saya';
        $data['user'] = $this->model('User_model')->getUserByUsername($_SESSION['username'] ?? ''); // Get fresh data
        
        if (!$data['user']) {
            header('Location: ' . BASEURL . '/login/logout');
            exit;
        }
        $this->view('templates/header', $data);
        $this->view('akun/index', $data);
        $this->view('templates/footer');
    }

    public function edit()
    {
        if (!isset($_SESSION['login'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }

        $data['judul'] = 'Edit Profil';
        $data['user'] = $this->model('User_model')->getUserByUsername($_SESSION['username']);

        $this->view('templates/header', $data);
        $this->view('akun/edit', $data);
        $this->view('templates/footer');
    }

    public function update()
    {
        if (!isset($_SESSION['login'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }

        // Ambil data user lama
        $userLama = $this->model('User_model')->getUserByUsername($_SESSION['username']);
        
        $data = [
            'id_user' => $userLama['id_user'],
            'nama_lengkap' => $_POST['nama_lengkap'],
            'username' => $_POST['username'],
            'gambar' => $userLama['gambar'] ?? 'default.jpg' // Default jika belum ada kolom
        ];

        // Cek apakah ada gambar yang diupload
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
            $namaFile = $_FILES['gambar']['name'];
            $tmpName = $_FILES['gambar']['tmp_name'];
            $ektensiGambar = explode('.', $namaFile);
            $ektensiGambar = strtolower(end($ektensiGambar));
            $namaFileBaru = uniqid() . '.' . $ektensiGambar;
            
            // Path tujuan (Pastikan folder ada)
            $tujuan = dirname(__DIR__, 2) . '/public/img/profile/';
            if (!file_exists($tujuan)) {
                mkdir($tujuan, 0777, true);
            }

            // Pindah file
            if (move_uploaded_file($tmpName, $tujuan . $namaFileBaru)) {
                $data['gambar'] = $namaFileBaru;
            }
        }

        if ($this->model('User_model')->updateUser($data) >= 0) { // >= 0 karena kalau tidak ada perubahan rowCount = 0
            // Update Session
            $_SESSION['username'] = $data['username'];
            $_SESSION['nama_lengkap'] = $data['nama_lengkap']; // Kalau disimpan di session
            $_SESSION['gambar'] = $data['gambar'];
            
            // Redirect
            header('Location: ' . BASEURL . '/akun');
            exit;
        }
    }
}
