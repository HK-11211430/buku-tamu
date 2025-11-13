<?php
session_start();
if (!isset($_SESSION['is_login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="navbar">
            <span>Selamat datang, <strong><?php echo $_SESSION['username']; ?></strong>!</span>
            <a href="logout.php" style="float:right;">Logout</a>
        </div>

        <h2>Manajemen Buku Tamu</h2>
        <p>Di halaman ini Anda dapat mengelola pesan yang masuk.</p>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Pesan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include 'koneksi.php';
                $sql = "SELECT id, nama, pesan FROM tamu ORDER BY id DESC";
                $result = mysqli_query($koneksi, $sql);
                $no = 1;

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['pesan']) . "</td>";
                        echo "<td>
                                <a href='edit_pesan.php?id=" . $row['id'] . "' class='btn'>Edit</a>
                                <a href='hapus_pesan.php?id=" . $row['id'] . "' 
                                   class='btn btn-danger' 
                                   onclick='return confirm(\"Apakah Anda yakin ingin menghapus pesan ini?\");'>
                                   Hapus
                                </a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>Tidak ada data.</td></tr>";
                }
                mysqli_close($koneksi);
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>