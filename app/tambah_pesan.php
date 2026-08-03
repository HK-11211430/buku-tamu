<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pesan - Buku Tamu</title>
    <link rel="stylesheet" href="../views/style.css">
</head>

<body>
    <div class="container">
        <!--
            File: app/tambah_pesan.php
            Fungsi: Menyajikan formulir publik untuk pengunjung meninggalkan pesan.
            Alur: Form POST dikirim ke `app/simpan_pesan.php` yang akan menyimpan data ke DB.
            Catatan keamanan: Pastikan `simpan_pesan.php` melakukan validasi dan sanitasi input.
        -->
        <h1>Tinggalkan Pesan Anda</h1>
        <p><a href="../public/index.php">Kembali ke Daftar Pesan</a></p>
        <hr>
        <!-- Formulir input pesan pengunjung. Semua field diwajibkan (required). -->
        <form action="../app/simpan_pesan.php" method="post">
            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama" required>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <label for="pesan">Pesan:</label>
            <textarea id="pesan" name="pesan" rows="5" required></textarea>
            <button type="submit" class="btn">Kirim Pesan</button>
        </form>
    </div>
</body>

</html>