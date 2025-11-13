<?php
// Sertakan file koneksi
include 'koneksi.php';

// Ambil data dari formulir menggunakan metode POST
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$email = mysqli_real_escape_string($koneksi, $_POST['email']);
$pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);

// Query SQL untuk memasukkan data ke tabel 'tamu'
$sql = "INSERT INTO tamu (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";

// Jalankan query
if (mysqli_query($koneksi, $sql)) {
    // Jika berhasil, redirect kembali ke halaman utama
    header("Location: index.php");
    exit();
} else {
    // Jika gagal, tampilkan pesan error
    echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
}

// Tutup koneksi
mysqli_close($koneksi);
// Catatan: mysqli_real_escape_string() penting untuk mencegah serangan SQL Injection dasar.