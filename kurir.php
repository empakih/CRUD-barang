<?php
include("koneksi_cod.php");
$read = mysqli_query($koneksi, "SELECT * FROM kurir ORDER BY id_kurir DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head><title>Table Kurir</title></head>
<body>
    <h1>Menampilkan table kurir dari database</h1>
    <a href="create_kurir.php"><button>Tambah Data Kurir</button></a>
    <table border="1">
        <tr>
            <td colspan="3" align="center">Table Kurir</td>
        </tr>
        <tr>
            <th>ID Kurir</th>
            <th>Nama</th>
            <th>Nomor Hp</th>
        </tr>
        <?php
        while($data_pengguna = mysqli_fetch_array($read)){
            echo "<tr>";
            echo "<td>".$data_pengguna['id_kurir']."</td>";
            echo "<td>".$data_pengguna['nama']."</td>";
            echo "<td>".$data_pengguna['no_hp']."</td>";
            echo "<td><a href ='update_kurir.php?id_kurir=$data_pengguna[id_kurir]'>Edit</a> | <a 
            href = 'delete_kurir.php?id_kurir=$data_pengguna[id_kurir]'>Delete</a></td></tr>";
        }
        ?>
    </table>
</body>
</html>
