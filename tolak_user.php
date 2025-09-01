<?php
include 'koneksi.php';
$id = intval($_GET['id']);
mysqli_query($conn, "UPDATE users SET status = 'rejected' WHERE id = $id");
header("Location: datauser.php");
exit();
?>
