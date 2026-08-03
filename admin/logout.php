<?php
// File: admin/logout.php
// Deskripsi: Meng-handle proses logout admin. Menghapus session dan mengarahkan kembali ke login.

session_start();

// Hapus semua variabel session
$_SESSION = array();

// Hancurkan session
session_destroy();

// Redirect ke halaman login
header("Location: login.php");
exit;
