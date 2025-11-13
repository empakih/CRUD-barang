<?php
session_start();
include('koneksi_cod.php');
$id_pembeli=$_GET['id_pembeli'];
$stmt=mysqli_query($koneksi, "DELETE FROM pembeli WHERE id_pembeli=$id_pembeli");
header("Location: pembeli.php");
?>