<?php
// Pastikan sesi hanya dimulai sekali
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi untuk mengecek apakah user sudah login
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

// Fungsi khusus mengecek apakah user adalah ADMIN
function checkAdmin() {
    checkLogin(); // Cek login dulu
    if ($_SESSION['role'] !== 'admin') {
        // Jika bukan admin, tendang ke halaman depan/dashboard siswa
        echo "<script>alert('Anda tidak memiliki akses ke halaman ini!'); window.location.href='index.php';</script>";
        exit();
    }
}

// Fungsi untuk redirect jika user SUDAH login (dipasang di halaman login/register)
function redirectIfLoggedIn() {
    if (isset($_SESSION['user_id'])) {
        if ($_SESSION['role'] == 'admin') {
            header("Location: admin/index.php");
        } else {
            header("Location: index.php"); // Dashboard siswa
        }
        exit();
    }
}
?>