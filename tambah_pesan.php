<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pesan - Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Tinggalkan Pesan Anda</h1>
        <p><a href="index.php">&larr; Kembali ke Daftar Pesan</a></p>
        <hr>
        <form action="simpan_pesan.php" method="post">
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