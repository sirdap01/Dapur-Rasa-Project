<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Akses ditolak.");
}

include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $query = "DELETE FROM users WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        header("Location: datauser.php");
        exit();
    } else {
        echo "Gagal menghapus akun. Error: " . mysqli_error($conn);
    }
} else {
    echo "ID pengguna tidak ditemukan.";
}
?>
