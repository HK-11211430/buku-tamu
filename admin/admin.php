<?php
// File: admin/admin.php
// Deskripsi: Halaman dashboard admin untuk mengelola pesan buku tamu.
// Fungsi utama: Memastikan user sudah login, menampilkan daftar pesan,
// dan menyediakan aksi untuk mengedit atau menghapus pesan.

// Memulai sesi PHP untuk mengecek status login user
session_start();

// Jika user belum login (session 'is_login' tidak ter-set), arahkan ke halaman login
if (!isset($_SESSION['is_login'])) {
    header("Location: ../admin/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
    <link rel="stylesheet" href="../views/style.css">
</head>

<body>
    <div class="container">
        <!-- Navbar sederhana menampilkan username dan tautan logout -->
        <div class="navbar">
            <span>Selamat datang, <strong><?php echo $_SESSION['username']; ?></strong>!</span>
            <a href="../admin/logout.php" style="float:right;">Logout</a>
        </div>

        <h2>Manajemen Buku Tamu</h2>
        <p>Di halaman ini Anda dapat mengelola pesan yang masuk.</p>

        <!-- Tabel daftar pesan tamu -->
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Pesan</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Menyertakan file koneksi ke database
                include '../database/koneksi.php';

                // Query mengambil id, nama, pesan dari tabel 'tamu', terbaru di atas
                $sql = "SELECT id, nama, pesan, email FROM tamu ORDER BY id DESC";
                $result = mysqli_query($koneksi, $sql);
                $no = 1; // nomor urut untuk tampilan

                // Jika ada baris hasil, tampilkan tiap baris di tabel
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        // Tampilkan nomor urut
                        echo "<td>" . $no++ . "</td>";

                        // Gunakan htmlspecialchars untuk mencegah XSS saat menampilkan data user
                        echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['pesan']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";

                        // Tautan aksi: Edit mengarah ke form edit, Hapus memanggil script hapus dengan konfirmasi
                        // Memecah echo untuk menghindari konflik tanda kutip dan memastikan attribute HTML valid
                        echo "<td>";
                        echo "<a href='../app/edit_pesan.php?id=" . $row['id'] . "' class='btn'>Edit</a> ";
                        echo "<a href='../app/hapus_pesan.php?id=" . $row['id'] . "' class='btn btn-danger' 
                        onclick=\"return confirm('Apakah Anda yakin ingin menghapus pesan ini?');\">Hapus</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    // Jika tidak ada data, tampilkan pesan kosong pada tabel
                    echo "<tr><td colspan='4'>Tidak ada data.</td></tr>";
                }

                // Tutup koneksi database setelah penggunaan
                mysqli_close($koneksi);
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>