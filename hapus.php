<?php
include 'koneksi.php';
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM sepatu WHERE id_barang=$id");
header("Location: index.php");
?>
