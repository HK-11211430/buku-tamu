<?php
// File: app/edit_pesan.php
// Deskripsi: Halaman edit pesan yang hanya dapat diakses admin.
// Fungsi: Mengambil data pesan berdasarkan `id` dari URL, menampilkan form
// pre-filled untuk diedit, dan mengirim hasil ke `app/update_pesan.php`.

session_start();

// Cek apakah admin sudah login; jika belum, arahkan ke halaman login
if (!isset($_SESSION['is_login'])) {
    header("Location: ../admin/login.php");
    exit;
}

// Sertakan koneksi database (variabel $koneksi)
include '../database/koneksi.php';

// Ambil ID dari URL (contoh: edit_pesan.php?id=5)
// IMPORTANT: selalu validasi input dari URL. Disarankan menggunakan (int) casting
// untuk memastikan $id adalah integer sebelum digunakan di query, misal:
// $id = (int)($_GET['id'] ?? 0);
$id = $_GET['id'];

// Query untuk mengambil data pesan berdasarkan ID.
// Catatan keamanan: query ini memasukkan $id langsung ke SQL — untuk keamanan
// lebih baik gunakan prepared statements (mysqli_stmt atau PDO) untuk menghindari SQL Injection.
$sql = "SELECT * FROM tamu WHERE id = $id";
$result = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan, redirect kembali ke halaman admin
if (!$data) {
    header("Location: ../admin/admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesan - Buku Tamu</title>
    <link rel="stylesheet" href="../views/style.css">
</head>

<body>
    <div class="container">
        <h1>Edit Pesan</h1>
        <p><a href="../admin/admin.php">; Kembali ke Halaman Admin</a></p>
        <hr>
        <form action="../app/update_pesan.php" method="post">
            <!-- Input tersembunyi menyimpan ID pesan yang akan diupdate -->
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

            <label for="nama">Nama:</label>
            <!-- htmlspecialchars digunakan untuk mencegah XSS saat menampilkan nilai lama -->
            <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" required>

            <label for="pesan">Pesan:</label>
            <textarea id="pesan" name="pesan" rows="5" required><?php echo htmlspecialchars($data['pesan']); ?></textarea>

            <button type="submit" class="btn btn-success">Update Pesan</button>
        </form>
    </div>
</body>

</html>