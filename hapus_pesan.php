<?php
session_start();
// Cek login
if (!isset($_SESSION['is_login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Query untuk menghapus data
$sql = "DELETE FROM tamu WHERE id=$id";

if (mysqli_query($koneksi, $sql)) {
    // Redirect kembali ke halaman admin setelah berhasil
    header("Location: admin.php");
    exit;
} else {
    echo "Error: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
