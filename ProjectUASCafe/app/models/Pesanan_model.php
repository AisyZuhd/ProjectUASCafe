<?php
class Pesanan_model
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function buatPesanan($data, $items)
    {
        try {
            // Mulai transaksi
            $this->db->query("BEGIN");
            $this->db->execute();

            // 1. Insert Pesanan
            $query = "INSERT INTO Pesanan (total_harga, id_user, metode_pembayaran, no_meja) 
                  VALUES (:total, :id_u, :metode, :meja) RETURNING id_pesanan";
            $this->db->query($query);
            $this->db->bind('total', $data['total']);
            $this->db->bind('id_u', $_SESSION['user_id']);
            $this->db->bind('metode', $data['metode_pembayaran']);
            $this->db->bind('meja', $data['no_meja']);
            $res = $this->db->single();
            $id_pesanan = $res['id_pesanan'];

            // 2. Insert Detail
            foreach ($items as $item) {
                $queryDetail = "INSERT INTO Detail_Pesanan (ID_pesanan, ID_menu, jumlah, subtotal) 
                            VALUES (:id_p, :id_m, :qty, :sub)";
                $this->db->query($queryDetail);
                $this->db->bind('id_p', $id_pesanan);
                $this->db->bind('id_m', $item['id']);
                $this->db->bind('qty', $item['qty']);
                $this->db->bind('sub', $item['harga'] * $item['qty']);
                $this->db->execute();
            }

            // Komit transaksi
            $this->db->query("COMMIT");
            $this->db->execute();

            return $id_pesanan;
        } catch (Exception $e) {
            // Jika ada error, batalkan semua
            $this->db->query("ROLLBACK");
            $this->db->execute();
            return false;
        }
    }

    public function getLaporanView()
    {
        // Mengambil data langsung dari tabel dengan JOIN, karena View mungkin belum update kolom no_meja
        $query = "SELECT 
                    p.id_pesanan,
                    p.tanggal,
                    p.no_meja,
                    u.nama_lengkap as nama_user,
                    p.total_harga,
                    p.metode_pembayaran,
                    p.status
                  FROM Pesanan p
                  JOIN Users u ON p.id_user = u.id_user
                  ORDER BY p.tanggal DESC";
        
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function ubahStatus($id, $status)
    {
        try {
            $this->db->query("UPDATE pesanan SET status = :status WHERE id_pesanan = :id");
            $this->db->bind('status', $status);
            $this->db->bind('id', $id);
            $this->db->execute();
            return $this->db->rowCount();
        } catch (PDOException $e) {
            // Jika error, tampilkan pesan agar tidak putih
            die("Error Database: " . $e->getMessage());
        }
    }

    public function getDetailPesanan($id_pesanan)
    {
        $this->db->query("SELECT dp.*, m.nama_menu, m.harga 
                      FROM detail_pesanan dp 
                      LEFT JOIN menu m ON dp.id_menu::integer = m.id_menu 
                      WHERE dp.id_pesanan = :id::integer");
        $this->db->bind('id', $id_pesanan);
        return $this->db->resultSet();
    }
}
