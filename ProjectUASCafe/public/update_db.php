<?php
// public/update_db.php
// Script to add 'gambar' column to 'users' table (PostgreSQL)

require_once '../app/init.php';

$db = new Database;

echo "<h1>Database Migration (PostgreSQL)</h1>";

try {
    // Cek apakah kolom sudah ada
    $checkQuery = "SELECT column_name FROM information_schema.columns WHERE table_name = 'users' AND column_name = 'gambar'";
    $db->query($checkQuery);
    $result = $db->single();

    if ($result) {
        echo "<p>Kolom 'gambar' sudah ada.</p>";
    } else {
        // Tambahkan kolom
        $db->query("ALTER TABLE users ADD COLUMN gambar VARCHAR(255) DEFAULT 'default.jpg'");
        $db->execute();
        echo "<p>Berhasil menambahkan kolom 'gambar'.</p>";
    }
} catch (PDOException $e) {
    echo "<p>Error: " . $e->getMessage() . "</p>";
}
