<?php
// File: admin/proses_login.php
// Deskripsi: Memproses form login admin. Mencocokkan kredensial dengan tabel `admin`.
// Catatan penting: implementasi saat ini memeriksa password secara plaintext —
// untuk produksi HARUS menggunakan password hash (password_hash / password_verify)
// dan prepared statements untuk mencegah SQL Injection.

session_start(); // Wajib ada di awal file jika berhubungan dengan session
include '../database/koneksi.php';
// Ambil data dari form dan sanitasi dasar
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);
// WARNING: Query di bawah ini menggunakan pengecekan password plaintext.
// Di lingkungan nyata, simpan hash password di DB dan gunakan password_verify().
$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$result = mysqli_query($koneksi, $sql);
// Cek apakah data ditemukan
if (mysqli_num_rows($result) > 0) {
    // Jika ditemukan, buat session
    // Untuk keamanan tambahan, bisa panggil session_regenerate_id(true) setelah login
    $_SESSION['username'] = $username;
    $_SESSION['is_login'] = true; // Penanda bahwa sudah login
    // Redirect ke halaman admin
    header("Location: ../admin/admin.php");
    exit();
} else {
    // Jika tidak ditemukan, buat pesan error dan redirect kembali ke halaman login
    $_SESSION['login_error'] = "Username atau password salah!";
    header("Location: ../admin/login.php");
    exit();
}
