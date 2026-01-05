<?php

class Keranjang extends Controller
{
    public function index()
    {
        $data['judul'] = 'Keranjang Belanja';

        $data['menu_keranjang'] = [];
        $data['total_harga'] = 0;

        if (isset($_SESSION['keranjang']) && !empty($_SESSION['keranjang'])) {
            foreach ($_SESSION['keranjang'] as $id => $jumlah) {
                $menu = $this->model('Menu_model')->getMenuById($id);
                if ($menu) {
                    $subtotal = $menu['harga'] * $jumlah;
                    $data['menu_keranjang'][] = [
                        'id_menu'    => $menu['id_menu'],
                        'nama_menu'  => $menu['nama_menu'],
                        'harga'      => $menu['harga'],
                        'jumlah'     => $jumlah,
                        'subtotal'   => $subtotal
                    ];
                    $data['total_harga'] += $subtotal;
                }
            }
        }

        $this->viewLayout('keranjang/index', $data);
    }

    public function tambah($id)
    {
        if (!isset($_SESSION['login'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }

        if (isset($_SESSION['keranjang'][$id])) {
            $_SESSION['keranjang'][$id] += 1;
        } else {
            $_SESSION['keranjang'][$id] = 1;
        }

        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        
        if (strpos($referer, '/keranjang') !== false) {
            header('Location: ' . BASEURL . '/keranjang');
        } else {
            header('Location: ' . BASEURL . '/menu#menu-' . $id);
        }
        exit;
    }

    public function kurang($id)
    {
        if (!isset($_SESSION['login'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }

        if (isset($_SESSION['keranjang'][$id])) {
            $_SESSION['keranjang'][$id] -= 1;
            if ($_SESSION['keranjang'][$id] <= 0) {
                unset($_SESSION['keranjang'][$id]);
            }
        }

        header('Location: ' . BASEURL . '/keranjang');
        exit;
    }

    public function hapus()
    {
        unset($_SESSION['keranjang']);
        header('Location: ' . BASEURL . '/menu');
        exit;
    }

    public function checkout()
    {
        if (empty($_SESSION['keranjang'])) {
            header('Location: ' . BASEURL . '/menu');
            exit;
        }

        $total = 0;
        $items = [];
        foreach ($_SESSION['keranjang'] as $id => $qty) {
            $menu = $this->model('Menu_model')->getMenuById($id);

            if ($menu) {
                $subtotal = $menu['harga'] * $qty;
                $total += $subtotal;
                $items[] = [
                    'id' => $id,
                    'qty' => $qty,
                    'harga' => $menu['harga']
                ];
            }
        }

        $dataPesanan = [
            'total' => $total,
            'metode_pembayaran' => $_POST['metode_pembayaran'] ?? 'Cash',
            'no_meja' => $_POST['no_meja']
        ];

        if ($this->model('Pesanan_model')->buatPesanan($dataPesanan, $items)) {
            unset($_SESSION['keranjang']);
            header('Location: ' . BASEURL . '/keranjang/sukses');
            exit;
        } else {
            die("Gagal menyimpan pesanan ke database.");
        }
    }

    public function sukses()
    {
        $data['judul'] = 'Pesanan Berhasil';
        $this->viewLayout('keranjang/sukses', $data);
    }
}
