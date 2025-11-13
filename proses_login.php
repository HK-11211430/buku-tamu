<?php
session_start(); // Wajib ada di awal file jika berhubungan dengan session
include 'koneksi.php';

// Ambil data dari form
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

// Query untuk mencari admin berdasarkan username dan password
$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$result = mysqli_query($koneksi, $sql);

// Cek apakah data ditemukan
if (mysqli_num_rows($result) > 0) {
    // Jika ditemukan, buat session
    $_SESSION['username'] = $username;
    $_SESSION['is_login'] = true; // Penanda bahwa sudah login

    // Redirect ke halaman admin
    header("Location: admin.php");
    exit();
} else {
    // Jika tidak ditemukan, buat pesan error dan redirect kembali ke halaman login
    $_SESSION['login_error'] = "Username atau password salah!";
    header("Location: login.php");
    exit();
}
