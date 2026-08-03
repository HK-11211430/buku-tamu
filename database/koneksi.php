<?php
// File: database/koneksi.php
// Deskripsi: Mengatur koneksi ke database MySQL menggunakan ekstensi mysqli.
// Variabel yang dihasilkan: $koneksi (resource koneksi) — digunakan oleh file lain.
// Konfigurasi koneksi database (ubah sesuai lingkungan Anda)
$host     = "localhost";
$user     = "root"; // Default user XAMPP
$password = "";     // Default password XAMPP (kosong)
$database = "tamu";
// Membuat koneksi ke database
$koneksi = mysqli_connect($host, $user, $password, $database);
// Memeriksa koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
//     // Jika koneksi gagal, hentikan skrip dan tampilkan pesan error.
    //     // Pada lingkungan produksi, hindari menampilkan error detail ke pengguna.
// Catatan keamanan:
// - Pertimbangkan menggunakan ekstensi PDO dengan prepared statements jika aplikasi
//   menerima input pengguna yang akan dimasukkan ke query, untuk mencegah SQL Injection.
// - Simpan informasi sensitif (user/password) di file konfigurasi terpisah di luar webroot
//   atau gunakan variabel lingkungan untuk keamanan lebih baik.
