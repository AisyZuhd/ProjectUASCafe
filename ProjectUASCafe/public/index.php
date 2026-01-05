<?php
// Memulai session untuk login nanti
if(!session_id()) session_start();

// Memanggil file init.php
require_once '../app/init.php';

// Menjalankan class App
$app = new App;