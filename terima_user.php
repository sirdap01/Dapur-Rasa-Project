<?php
include 'koneksi.php';
$id = intval($_GET['id']);
mysqli_query($conn, "UPDATE users SET status = 'approved' WHERE id = $id");
header("Location: datauser.php");
exit();
?>
