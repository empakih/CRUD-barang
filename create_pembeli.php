<?php
if (isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];
    include ("koneksi_cod.php");

    $result = mysqli_query($koneksi, "INSERT INTO pembeli (nama, no_hp, alamat) VALUES ('$nama', '$no_hp', '$alamat')");

    header("Location: pembeli.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head><title>Create/Add</title></head>
<body>
    <h1>Memasukan Data pembeli pada database!</h1>
    <form action="create_pembeli.php" method="POST">
        <table>
            <tr>
                <td>Nama Pembeli</td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr>
                <td>Nomor Hp Pembeli</td>
                <td><input type="number" name="no_hp"></td>
            </tr>
            <tr>
                <td>Alamat Pembeli</td>
                <td><input type="text" name="alamat"></td>
            </tr>
            <tr><td><input type="submit" name="submit"></td></tr>
        </table>
    </form>
</body>
</html>