<?php
include("koneksi_cod.php");
if(isset($_POST['update'])){
    $id_pembeli = $_POST ['id_pembeli'];
    $nama = $_POST ['nama'];
    $no_hp = $_POST ['no_hp'];
    $alamat = $_POST ['alamat'];
    $result= mysqli_query($koneksi, "UPDATE pembeli SET nama='$nama', no_hp='$no_hp', alamat='$alamat' WHERE id_pembeli=$id_pembeli");
    header("Location:pembeli.php");
}
$id_pembeli = $_GET['id_pembeli'];
$result = mysqli_query($koneksi, "SELECT * FROM pembeli WHERE id_pembeli=$id_pembeli");
while($user_data = mysqli_fetch_array($result)){
    $nama = $user_data ['nama'];
    $no_hp = $user_data ['no_hp'];
    $alamat = $user_data ['alamat'];
}
?>
<html>
<head>
    <title>Edit data pembeli</title>
</head>
<body>
    <a href="pembeli.php">Batal</a>
    <br><br/>
    <form method="post" action="update_pembeli.php">
        <table border="0">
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
            <tr>
                <td><input type="hidden" name="id_pembeli" value=<?php echo $_GET['id_pembeli'];?>></td>
                <td><input type="submit" name="update" value="Update"></td>
            </tr>
        </table>
    </form>
</body>
</html>