<?php
session_start();
// Cek login
if (!isset($_SESSION['is_login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// Ambil data dari formulir
$id = $_POST['id'];
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$email = mysqli_real_escape_string($koneksi, $_POST['email']);
$pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);

// Query SQL untuk mengupdate data
$sql = "UPDATE tamu SET nama='$nama', email='$email', pesan='$pesan' WHERE id=$id";

// Jalankan query
if (mysqli_query($koneksi, $sql)) {
    // Jika berhasil, redirect kembali ke halaman admin
    header("Location: admin.php");
    exit();
} else {
    // Jika gagal, tampilkan pesan error
    echo "Error updating record: " . mysqli_error($koneksi);
}

// Tutup koneksi
mysqli_close($koneksi);
