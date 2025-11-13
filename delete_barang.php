<?php
session_start();
include('koneksi_cod.php');
$id_barang=$_GET['id_barang'];
$stmt=mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang=$id_barang");
header("Location: barang.php");
?>