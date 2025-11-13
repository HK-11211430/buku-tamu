<?php
session_start();
// Cek login
if (!isset($_SESSION['is_login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Query untuk mengambil data pesan berdasarkan ID
$sql = "SELECT * FROM tamu WHERE id = $id";
$result = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan, redirect ke halaman admin
if (!$data) {
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesan - Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Edit Pesan</h1>
        <p><a href="admin.php">&larr; Kembali ke Halaman Admin</a></p>
        <hr>
        <form action="update_pesan.php" method="post">
            <!-- Input tersembunyi untuk menyimpan ID -->
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

            <label for="nama">Nama:</label>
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