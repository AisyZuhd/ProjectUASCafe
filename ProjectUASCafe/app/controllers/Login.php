<?php
class Login extends Controller
{
    public function index()
    {
        $data['judul'] = 'Login Customer';
        $this->view('templates/header', $data);
        $this->view('login/index');
        $this->view('templates/footer');
    }

    public function prosesLogin()
    {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $user = $this->model('User_model')->getUserByUsername($username);

        if ($user) {
            // Cek apakah password cocok
            // Cek Password (Hash & Legacy Support)
            $passwordValid = false;

            if (password_verify($password, $user['password'])) {
                $passwordValid = true;
            } elseif ($password == $user['password']) {
                // Legacy: Password masih plaintext, update ke hash
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $this->model('User_model')->updatePassword($user['id_user'], $newHash);
                $passwordValid = true;
            }

            if ($passwordValid) {
                // Session regenerate untuk keamanan

                // SET SESSION JIKA BENAR
                session_regenerate_id(true); // Mencegah Session Fixation
                

                $_SESSION['login'] = true;
                $_SESSION['user_id'] = $user['id_user'];
                $_SESSION['nama'] = $user['nama_lengkap'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['gambar'] = $user['gambar'];

                // Arahkan sesuai role
                if ($user['role'] == 'admin') {
                    header('Location: ' . BASEURL . '/admin');
                } else {
                    // Redirect ke halaman home (bukan beranda karena controller Beranda tidak ada)
                    header('Location: ' . BASEURL);
                }
                exit; // Pastikan berhenti di sini
            } else {
                // JIKA PASSWORD SALAH
                echo "<script>
                    alert('Password yang Anda masukkan salah!');
                    window.location.href = '" . BASEURL . "/login';
                  </script>";
                exit;
            }
        } else {
            // JIKA USERNAME TIDAK ADA
            echo "<script>
                alert('Username tidak ditemukan!');
                window.location.href = '" . BASEURL . "/login';
              </script>";
            exit;
        }
    }

    public function logout()
    {
        session_destroy();
        header('Location: ' . BASEURL . '/login');
    }

    // Menampilkan halaman daftar
    public function daftar()
    {
        $data['judul'] = 'Daftar Akun';
        $this->view('templates/header', $data);
        $this->view('login/daftar', $data);
        $this->view('templates/footer');
    }

    // Memproses penyimpanan user baru
    public function simpanUser()
    {
        if ($this->model('User_model')->tambahUser($_POST) > 0) {
            // Beri alert sukses (opsional)
            echo "<script>alert('Pendaftaran Berhasil! Silakan Login.'); window.location='" . BASEURL . "/login';</script>";
        } else {
            echo "<script>alert('Pendaftaran Gagal.'); window.location='" . BASEURL . "/login/daftar';</script>";
        }
    }
}
