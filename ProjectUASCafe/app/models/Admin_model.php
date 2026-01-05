<?php 

class Admin_model {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getRingkasan() {
        $ringkasan = [];

        // 1. Hitung Total Menu
        $this->db->query("SELECT COUNT(*) as total FROM menu");
        $ringkasan['total_menu'] = $this->db->single()['total'];
        
        // 2. Hitung Total Pendapatan
        $this->db->query("SELECT COALESCE(SUM(total_harga), 0) as total FROM pesanan");
        $ringkasan['total_pendapatan'] = $this->db->single()['total'];
        
        // 3. Hitung Pesanan Aktif
        $this->db->query("SELECT COUNT(*) as total FROM pesanan WHERE status = 'Diproses'");
        $ringkasan['pesanan_aktif'] = $this->db->single()['total'];
        
        return $ringkasan;
    }
}