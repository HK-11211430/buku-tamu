<?php
// File: app/hapus_pesan.php
// Deskripsi: Menghapus entri pesan berdasarkan `id`. Hanya dapat diakses oleh admin.
// Alur: Menerima parameter `id` via GET, menjalankan query DELETE, lalu redirect kembali.

session_start();

// Pastikan user sudah login sebagai admin
if (!isset($_SESSION['is_login'])) {
    header("Location: ../admin/login.php");
    exit;
}

include '../database/koneksi.php';

// Ambil ID dari URL. Disarankan untuk melakukan casting ke int: (int)$_GET['id']
$id = $_GET['id'];

// Query untuk menghapus data pesan dengan ID yang diberikan
$sql = "DELETE FROM tamu WHERE id=$id";

if (mysqli_query($koneksi, $sql)) {
    // Jika sukses, kembali ke dashboard admin
    header("Location: ../admin/admin.php");
    exit;
} else {
    // Jika gagal, tampilkan error (untuk debugging). 
    echo "Error: " . mysqli_error($koneksi);
}

// Tutup koneksi
mysqli_close($koneksi);
