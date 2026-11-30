<?php
// Set timezone agar waktu pencatatan data akurat sesuai WIB/WITA/WIT
date_default_timezone_set('Asia/Jakarta');

$host     = getenv('DB_HOST') ?: "localhost";
$username = getenv('DB_USER') ?: "ISI_USER_DB_ANDA_DISINI";       // Default lokal XAMPP: root
$password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : "ISI_PASSWORD_DB_ANDA_DISINI"; // Default lokal XAMPP: ""
$database = getenv('DB_NAME') ?: "db_minat_bakat";

// Membuat koneksi menggunakan MySQLi Object Oriented
$conn = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi Database Gagal: " . $conn->connect_error);
}

// Fungsi bantu untuk base_url (opsional, agar link rapi)
function base_url($path = '') {
    $root = "http://localhost/phpmyadmin/index.php?route=/database/sql&db=db_minat_bakat";
    return $root . '/' . ltrim($path, '/');
}
?>