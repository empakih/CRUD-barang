<?php
if (isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    include ("koneksi_cod.php");

    $result = mysqli_query($koneksi, "INSERT INTO barang (nama, harga) VALUES ('$nama', '$harga')");

    header("Location: barang.php");
}
?>
<!DOCTYPE html>
<head><title>Create/Add</title></head>
<body>
    <h1>Memasukan Data barang pada database</h1>
    <form action="create_barang.php" method="POST">
        <table>
            <tr>
                <td>Nama barang</td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr>
                <td>Harga barang</td>
                <td><input type="number" name="harga"></td>
            </tr>
            <tr><td><input type="submit" name="submit"></td></tr>
        </table>
    </form>
</body>
</html>