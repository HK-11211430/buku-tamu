<?php
// File: app/update_pesan.php
// Deskripsi: Menerima data dari formulir edit, melakukan sanitasi sederhana,
// dan mengupdate record pada tabel `tamu`.

session_start();

// Pastikan hanya admin yang dapat mengakses endpoint ini
if (!isset($_SESSION['is_login'])) {
    header("Location: ../admin/login.php");
    exit;
}

require_once __DIR__ . '/../database/koneksi.php';

// Ambil data dari formulir POST
$id = $_POST['id'];

// Gunakan mysqli_real_escape_string untuk mengurangi risiko SQL injection.
// Catatan: Pendekatan yang lebih aman adalah menggunakan prepared statements (mysqli_stmt atau PDO).
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$email = mysqli_real_escape_string($koneksi, $_POST['email']);
$pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);

// Query SQL untuk mengupdate data pesan
$sql = "UPDATE tamu SET nama='$nama', email='$email', pesan='$pesan' WHERE id=$id";

// Jalankan query dan tangani hasilnya
if (mysqli_query($koneksi, $sql)) {
    // Jika berhasil, redirect kembali ke halaman admin
    header("Location: ../admin/admin.php");
    exit();
} else {
    // Jika gagal, tampilkan pesan error (berguna untuk debugging)
    echo "Error updating record: " . mysqli_error($koneksi);
}

// Tutup koneksi
mysqli_close($koneksi);
