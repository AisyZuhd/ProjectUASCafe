<?php
class Menu_model
{
    private $table = 'menu'; // Nama tabel di Postgres
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllMenu()
    {
        $this->db->query('SELECT m.*, k.nama_kategori 
                          FROM ' . $this->table . ' m JOIN kategori k ON m.id_kategori = k.id_kategori');
        return $this->db->resultSet();
    }

    public function getMenuById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id_menu=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahDataMenu($data, $namaGambar)
    {
        // Gunakan id_kategori sesuai struktur JOIN Anda
        $query = "INSERT INTO menu (nama_menu, harga, id_kategori, gambar) 
              VALUES (:nama, :harga, :id_kat, :gambar)";

        $this->db->query($query);
        $this->db->bind('nama', $data['nama_menu']);
        $this->db->bind('harga', $data['harga']);
        $this->db->bind('id_kat', $data['id_kategori']); // Pastikan ini ID (angka)
        $this->db->bind('gambar', $namaGambar);

        $this->db->execute();
        return $this->db->rowCount();
    }
    public function hapusDataMenu($id)
    {
        $this->db->query("DELETE FROM menu WHERE id_menu = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getMenuByKategori($id_kat)
    {
        $this->db->query("SELECT m.*, k.nama_kategori FROM menu m JOIN kategori k ON m.id_kategori = k.id_kategori WHERE m.id_kategori = :id");
        $this->db->bind('id', $id_kat);
        return $this->db->resultSet();
    }

    public function ubahDataMenu($data, $namaGambar = null)
    {
        if ($namaGambar) {
             $query = "UPDATE menu SET nama_menu = :nama, harga = :harga, id_kategori = :id_kat, gambar = :gambar WHERE id_menu = :id";
        } else {
             $query = "UPDATE menu SET nama_menu = :nama, harga = :harga, id_kategori = :id_kat WHERE id_menu = :id";
        }

        $this->db->query($query);
        $this->db->bind('nama', $data['nama_menu']);
        $this->db->bind('harga', $data['harga']);
        $this->db->bind('id_kat', $data['id_kategori']);
        $this->db->bind('id', $data['id_menu']);

        if ($namaGambar) {
            $this->db->bind('gambar', $namaGambar);
        }

        $this->db->execute();
        return $this->db->rowCount();
    }
}
