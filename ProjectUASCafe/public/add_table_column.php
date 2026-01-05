<?php
// public/add_table_column.php
require_once '../app/init.php';

$db = new Database;

echo "<h1>Database Migration: Add Table Number</h1>";

try {
    // Cek kolom no_meja di tabel pesanan
    $checkQuery = "SELECT column_name FROM information_schema.columns WHERE table_name = 'pesanan' AND column_name = 'no_meja'";
    $db->query($checkQuery);
    $result = $db->single();

    if ($result) {
        echo "<p>Kolom 'no_meja' sudah ada.</p>";
    } else {
        // Tambahkan kolom no_meja
        $db->query("ALTER TABLE pesanan ADD COLUMN no_meja VARCHAR(10) DEFAULT '-'");
        $db->execute();
        echo "<p>Berhasil menambahkan kolom 'no_meja'.</p>";
    }
} catch (PDOException $e) {
    echo "<p>Error: " . $e->getMessage() . "</p>";
}
