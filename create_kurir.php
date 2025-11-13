<?php
if (isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $no_hp = $_POST['no_hp'];
    include ("koneksi_cod.php");

    $result = mysqli_query($koneksi, "INSERT INTO kurir (nama, no_hp) VALUES ('$nama', '$no_hp')");

    header("Location: kurir.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head><title>Create/Add</title></head>
<body>
    <h1>Memasukan Data barang pada database!</h1>
    <form action="create_kurir.php" method="POST">
        <table>
            <tr>
                <td>Nama kurir</td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr>
                <td>Nomor Hp</td>
                <td><input type="number" name="no_hp"></td>
            </tr>
            <tr><td><input type="submit" name="submit"></td></tr>
        </table>
    </form>
</body>
</html>