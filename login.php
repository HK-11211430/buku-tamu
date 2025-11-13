<?php
session_start();
// Jika sudah login, redirect ke halaman admin
if (isset($_SESSION['is_login'])) {
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container" style="max-width: 400px;">
        <h2>Login Admin</h2>
        <hr>
        <?php
        // Tampilkan pesan error jika ada
        if (isset($_SESSION['login_error'])) {
            echo '<p style="color:red;">' . $_SESSION['login_error'] . '</p>';
            unset($_SESSION['login_error']); // Hapus pesan setelah ditampilkan
        }
        ?>
        <form action="proses_login.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="btn">Login</button>
        </form>
        <p style="margin-top: 20px;"><a href="index.php">Kembali ke Halaman Utama</a></p>
    </div>
</body>

</html>