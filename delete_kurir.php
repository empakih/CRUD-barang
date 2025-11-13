<?php
session_start();
include('koneksi_cod.php');
$id_kurir=$_GET['id_kurir'];
$stmt=mysqli_query($koneksi, "DELETE FROM kurir WHERE id_kurir=$id_kurir");
header("Location: kurir.php");
?>