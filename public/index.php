<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Sederhana</title>
    <link rel="stylesheet" href="../views/style.css">
</head>

<body>
    <div class="container">
        <!-- Navigasi sederhana untuk pengguna: beranda, tambah pesan, dan login admin -->
        <div class="navbar">
            <a href="../public/index.php">Beranda</a>
            <a href="../app/tambah_pesan.php">Tambah Pesan</a>
            <a href="../admin/login.php" style="float:right;">Login Admin</a>
        </div>

        <h1>Daftar Pesan Buku Tamu</h1>
        <hr>

        <?php
        // Menyertakan file koneksi ke database
        // File ini mendefinisikan variabel $koneksi yang digunakan untuk query
        require_once __DIR__ . '/../database/koneksi.php';

        // Query mengambil kolom nama, email, pesan, tanggal dari tabel 'tamu'
        // Hasil diurutkan berdasarkan id DESC sehingga pesan terbaru muncul paling atas
        $sql = "SELECT nama, email, pesan, tanggal FROM tamu ORDER BY id DESC";
        $result = mysqli_query($koneksi, $sql);

        // Jika ada hasil, loop setiap baris dan tampilkan di halaman
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='pesan'>";

                // Tampilkan nama pengirim, gunakan htmlspecialchars untuk mencegah XSS
                //Cross-Site Scripting (XSS) adalah jenis kerentanan keamanan aplikasi web 
                // di mana penyerang menyuntikkan skrip berbahaya 
                echo "<p><strong>" . htmlspecialchars($row["nama"]) . "</strong></p>";

                // Tampilkan pesan; nl2br mengubah newline menjadi <br>, htmlspecialchars mencegah injeksi HTML
                echo "<p>" . nl2br(htmlspecialchars($row["pesan"])) . "</p>";

                // Tampilkan meta informasi: email dan tanggal. Email juga disanitasi.
                echo "<p class='meta'>Email: " .
                    htmlspecialchars($row["email"]) . " | Tanggal: " . $row["tanggal"] . "</p>";
                echo "</div>";
            }
        } else {
            // Jika tidak ada pesan sama sekali, beri informasi ke pengguna
            echo "<p>Belum ada pesan.</p>";
        }        // Menutup koneksi database setelah selesai digunakan
        mysqli_close($koneksi);
        ?>
    </div>
</body>

</html>