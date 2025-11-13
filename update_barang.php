<?php
include("koneksi_cod.php");
if(isset($_POST['update'])){
    $id_barang = $_POST ['id_barang'];
    $nama = $_POST ['nama'];
    $harga = $_POST ['harga'];
    $result= mysqli_query($koneksi, "UPDATE barang SET nama='$nama', harga='$harga' WHERE id_barang=$id_barang");
    header("Location:barang.php");
}
$id_barang = $_GET['id_barang'];
$result = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang=$id_barang");
while($user_data = mysqli_fetch_array($result)){
    $nama = $user_data['nama'];
    $harga = $user_data['harga'];
}
?>
<html>
<head>
    <title>Edit barang dan harga</title>
</head>
<body>
    <a href="barang.php">Batal</a>
    <br><br/>
    <form method="post" action="update_barang.php">
        <table border="0">
            <tr>
                <td>Nama Barang</td>
                <td><input type="text" name="nama" value=<?php echo $nama;?>></td>
            </tr>
            <tr>
                <td>Harga barang</td>
                <td><input type="number" name="harga" value=<?php echo $harga;?>></td>
            </tr>
            <tr>
                <td><input type="hidden" name="id_barang" value=<?php echo $_GET['id_barang'];?>></td>
                <td><input type="submit" name="update" value="Update"></td>
            </tr>
        </table>
    </form>
</body>
</html>