<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login_view.php");
    exit;
}

$koneksi = new mysqli("127.0.0.1:3307", "root", "", "dapur_rasa");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$resep_id = intval($_POST['resep_id']);
$user_id = intval($_POST['user_id']);

if (isset($_POST['tambah_favorit'])) {
    $koneksi->query("INSERT IGNORE INTO favorit (user_id, resep_id) VALUES ($user_id, $resep_id)");
} elseif (isset($_POST['hapus_favorit'])) {
    $koneksi->query("DELETE FROM favorit WHERE user_id = $user_id AND resep_id = $resep_id");
}

header("Location: detailresep.php?id=$resep_id");
exit;
?>
