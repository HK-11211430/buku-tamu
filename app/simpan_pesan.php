// File: admin/simpan_pesan.php
// Deskripsi: Menerima input POST dari formulir publik (`app/tambah_pesan.php`) dan
// menyimpannya ke tabel `tamu` di database.
// Alur: Terima nama/email/pesan -> sanitasi sederhana -> INSERT -> redirect.
<?php
// Sertakan file koneksi (menghasilkan variabel $koneksi)
require_once __DIR__ . '/../database/koneksi.php';
// Ambil data dari formulir menggunakan metode POST
// Gunakan mysqli_real_escape_string untuk menghindari karakter berbahaya di query.
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$email = mysqli_real_escape_string($koneksi, $_POST['email']);
$pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);
// Query SQL untuk memasukkan data ke tabel 'tamu'
$sql = "INSERT INTO tamu (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";
// Jalankan query
if (mysqli_query($koneksi, $sql)) {
    // Jika berhasil, redirect kembali ke halaman utama
    header("Location: ../public/index.php");
    exit();
} else {
    // Jika gagal, tampilkan pesan error (berguna pada tahap development)
    echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
} // Tutup koneksi
mysqli_close($koneksi);

// Catatan keamanan:
// - mysqli_real_escape_string memberikan perlindungan dasar, namun penggunaan
//   prepared statements (mysqli_stmt / PDO) lebih aman terhadap SQL Injection.
// - Lakukan validasi input (panjang, format email) sebelum menyimpan.