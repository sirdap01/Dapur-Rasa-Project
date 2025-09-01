<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login_view.php");
    exit;
}

if (!isset($_POST['resep_id'])) {
    die("Resep tidak valid.");
}

$resep_id = intval($_POST['resep_id']);
$koneksi = new mysqli("127.0.0.1:3307", "root", "", "dapur_rasa");

$username = $_SESSION['username'];
$userQuery = $koneksi->query("SELECT id FROM users WHERE username = '$username'");
if (!$userQuery || $userQuery->num_rows === 0) {
    die("User tidak ditemukan.");
}
$user_id = $userQuery->fetch_assoc()['id'];

$cek = $koneksi->query("SELECT * FROM favorit WHERE user_id = $user_id AND resep_id = $resep_id");
if ($cek && $cek->num_rows > 0) {
    // Sudah difavoritkan → hapus
    $koneksi->query("DELETE FROM favorit WHERE user_id = $user_id AND resep_id = $resep_id");
} else {
    // Belum difavoritkan → tambah
    $koneksi->query("INSERT INTO favorit (user_id, resep_id) VALUES ($user_id, $resep_id)");
}

$asal = $_SERVER['HTTP_REFERER'] ?? 'index.php';
header("Location: $asal");
exit;
?>
