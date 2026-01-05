<?php
class User_model
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getUserByUsername($username)
    {
        $this->db->query('SELECT * FROM users WHERE username = :username');
        $this->db->bind('username', $username);
        return $this->db->single();
    }

    public function tambahUser($data)
    {
        $query = "INSERT INTO users (username, password, nama_lengkap, role) 
              VALUES (:username, :password, :nama, 'customer')";

        $this->db->query($query);
        $this->db->bind('username', $data['username']);
        
        // Hash password menggunakan PASSWORD_DEFAULT (BCRYPT)
        $password_hash = password_hash($data['password'], PASSWORD_DEFAULT);
        $this->db->bind('password', $password_hash);
        
        $this->db->bind('nama', $data['nama']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    // Fungsi untuk mengubah password (digunakan saat migrasi/ganti password)
    public function updatePassword($id, $newHash) 
    {
        $query = "UPDATE users SET password = :password WHERE id_user = :id";
        $this->db->query($query);
        $this->db->bind('password', $newHash);
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateUser($data)
    {
        $query = "UPDATE users SET 
                    nama_lengkap = :nama,
                    username = :username,
                    gambar = :gambar
                  WHERE id_user = :id";
        
        $this->db->query($query);
        $this->db->bind('nama', $data['nama_lengkap']);
        $this->db->bind('username', $data['username']);
        $this->db->bind('gambar', $data['gambar']);
        $this->db->bind('id', $data['id_user']);

        $this->db->execute();
        return $this->db->rowCount();
    }
}
