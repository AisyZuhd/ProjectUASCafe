<?php
class Menu extends Controller
{
    public function index()
    {
        $data['judul'] = 'Daftar Menu';
        $data['active_category'] = 'all'; // Default active
        $data['menu'] = $this->model('Menu_model')->getAllMenu();

        $this->viewLayout('menu/index', $data);
    }

    public function daftar()
    {
        $data['judul'] = 'Daftar Akun Baru';
        $this->viewLayout('login/daftar', $data);
    }

    public function simpanUser()
    {
        if ($this->model('User_model')->tambahUser($_POST) > 0) {
            header('Location: ' . BASEURL . '/login');
        } else {
            header('Location: ' . BASEURL . '/login/daftar');
        }
    }

    public function kategori($id_kategori)
    {
        $data['judul'] = 'Kategori Menu';
        $data['active_category'] = $id_kategori; // Set active ID
        $data['menu'] = $this->model('Menu_model')->getMenuByKategori($id_kategori);
        $this->viewLayout('menu/index', $data);
    }
}
