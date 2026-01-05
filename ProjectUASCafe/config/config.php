<?php
// Set BASEURL dinamis sesuai host yang diakses (localhost atau IP)
// Ini mencegah session hilang saat redirect
$root = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://");
$root .= $_SERVER['HTTP_HOST'];
$root .= str_replace(basename($_SERVER['SCRIPT_NAME']), "", $_SERVER['SCRIPT_NAME']);
define('BASEURL', $root);
// DB Params (PostgreSQL)
define('DB_HOST', 'localhost');
define('DB_USER', 'postgres'); // Sesuaikan dengan user Anda
define('DB_PASS', 'aishfllhzuhd');
define('DB_NAME', 'projectuas');
define('DB_PORT', '5432');