<?php
include("koneksi_cod.php");
$read = mysqli_query($koneksi, "SELECT * FROM pembeli ORDER BY id_pembeli DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head><title>Table Pembeli</title></head>
<body>
    <h1>Menampilkan table pembeli dari database</h1>
    <a href="create_pembeli.php"><button>Tambah Data Pembeli</button></a>
    <table border="1">
        <tr>
            <td colspan="3" align="center">Table Pembeli</td>
        </tr>
        <tr>
            <th>ID pembeli</th>
            <th>Nama</th>
            <th>Nomor Hp</th>
            <th>Alamat</th>
        </tr>
        <?php
        while($data_pengguna = mysqli_fetch_array($read)){
            echo "<tr>";
            echo "<td>".$data_pengguna['id_pembeli']."</td>";
            echo "<td>".$data_pengguna['nama']."</td>";
            echo "<td>".$data_pengguna['no_hp']."</td>";
            echo "<td>".$data_pengguna['alamat']."</td>";
            echo "<td><a href ='update_pembeli.php?id_pembeli=$data_pengguna[id_pembeli]'>Edit</a> | <a 
            href = 'delete_pembeli.php?id_pembeli=$data_pengguna[id_pembeli]'>Delete</a></td></tr>";
        }
        ?>
    </table>
</body>
</html>
