<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Sederhana</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="navbar">
            <a href="index.php">Beranda</a>
            <a href="tambah_pesan.php">Tambah Pesan</a>
            <a href="login.php" style="float:right;">Login Admin</a>
        </div>

        <h1>Daftar Pesan Buku Tamu</h1>
        <hr>

        <?php
        // Menyertakan file koneksi
        include 'koneksi.php';

        // Query untuk mengambil semua data dari tabel tamu
        $sql = "SELECT nama, email, pesan, tanggal FROM tamu ORDER BY id DESC";
        $result = mysqli_query($koneksi, $sql);

        if (mysqli_num_rows($result) > 0) {
            // Menampilkan data untuk setiap baris
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='pesan'>";
                echo "<p><strong>" . htmlspecialchars($row["nama"]) . "</strong></p>";
                echo "<p>" . nl2br(htmlspecialchars($row["pesan"])) . "</p>";
                echo "<p class='meta'>Email: " . htmlspecialchars($row["email"]) . " | Tanggal: " . $row["tanggal"] . "</p>";
                echo "</div>";
            }
        } else {
            echo "<p>Belum ada pesan.</p>";
        }

        // Menutup koneksi
        mysqli_close($koneksi);
        ?>
    </div>
</body>

</html>