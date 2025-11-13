<?php
include("koneksi_cod.php");
if(isset($_POST['update'])){
    $id_kurir = $_POST ['id_kurir'];
    $nama = $_POST ['nama'];
    $no_hp = $_POST ['no_hp'];
    $result= mysqli_query($koneksi, "UPDATE kurir SET nama='$nama', no_hp='$no_hp' WHERE id_kurir=$id_kurir");
    header("Location: kurir.php");
}
$id_kurir = $_GET['id_kurir'];
$result = mysqli_query($koneksi, "SELECT * FROM kurir WHERE id_kurir=$id_kurir");
while($user_data = mysqli_fetch_array($result)){
    $nama = $user_data ['nama'];
    $no_hp = $user_data ['no_hp'];
}
?>
<html>
<head>
    <title>Edit data pembeli</title>
</head>
<body>
    <a href="kurir.php">Batal</a>
    <br><br/>
    <form method="post" action="update_kurir.php">
        <table border="0">
            <tr>
                <td>Nama Kurir</td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr>
                <td>Nomor Hp Kurir</td>
                <td><input type="number" name="no_hp"></td>
            </tr>
            <tr>
                <td><input type="hidden" name="id_kurir" value=<?php echo $_GET['id_kurir'];?>></td>
                <td><input type="submit" name="update" value="Update"></td>
            </tr>
        </table>
    </form>
</body>
</html>