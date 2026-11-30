<?php
include 'config/database.php';

$username = getenv('ADMIN_USERNAME') ?: "ISI_USERNAME_ADMIN_ANDA_DISINI";
$password = getenv('ADMIN_PASSWORD') ?: "ISI_PASSWORD_ADMIN_ANDA_DISINI";
$nama     = "Administrator Utama";
$role     = "admin";

// Enkripsi password dengan standar keamanan terbaru PHP
$password_hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (nama_lengkap, username, password, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nama, $username, $password_hash, $role);

if ($stmt->execute()) {
    echo "User Admin berhasil dibuat!<br>";
    echo "Username: $username<br>";
    echo "Password: $password";
} else {
    echo "Gagal: " . $conn->error;
}
?>