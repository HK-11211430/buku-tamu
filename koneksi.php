<?php
// Konfigurasi koneksi database
$host     = "localhost";
$user     = "root"; // Default user XAMPP
$password = "";     // Default password XAMPP (kosong)
$database = "db_tamu";

// Membuat koneksi ke database
$koneksi = mysqli_connect($host, $user, $password, $database);

// Memeriksa koneksi
if (!$koneksi) {
    // Jika koneksi gagal, hentikan skrip dan tampilkan pesan error
    die("Koneksi gagal: " . mysqli_connect_error());
}
