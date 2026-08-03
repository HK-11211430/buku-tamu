<?php
// File: admin/login.php
// Deskripsi: Halaman login untuk admin. Menyajikan form untuk memasukkan
// username dan password. Proses autentikasi ditangani oleh proses_login.php.

// Memulai sesi agar dapat membaca/menyimpan data session (mis. status login, pesan error)
session_start();
// Jika sudah login (session 'is_login' ter-set), langsung arahkan ke dashboard admin
if (isset($_SESSION['is_login'])) {
    header("Location: ../admin/admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="../views/style.css">
</head>

<body>
    <div class="container" style="max-width: 400px;">
        <h2>Login Admin</h2>
        <hr>
        <?php
        // Jika ada pesan error dari proses_login.php, tampilkan di atas form
        // Proses login akan menyimpan pesan di session key 'login_error' jika gagal
        if (isset($_SESSION['login_error'])) {
            echo '<p style="color:red;">' . $_SESSION['login_error'] . '</p>';
            unset($_SESSION['login_error']); // Hapus pesan setelah ditampilkan agar tidak muncul lagi
        }
        ?>
        <!-- Form login mengirim POST ke proses_login.php -->
        <form action="../admin/proses_login.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <button type="submit" class="btn">Login</button>
        </form>
        <p style="margin-top: 20px;"><a href="../public/index.php">Kembali ke Halaman Utama</a></p>
    </div>
</body>

</html>