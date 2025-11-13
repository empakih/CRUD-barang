<?php
include("koneksi_cod.php");
$read = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id_barang DESC");
?>

<!DOCTYPE html>
<head><title>Table Barang</title></head>
<body>
    <h1>Menampilkan table barang dari database</h1>
    <a href="create_barang.php"><button>Tambah Data Barang</button></a>
    <table border="1">
        <tr>
            <td colspan="3" align="center">Table Barang</td>
        </tr>
        <tr>
            <th>ID barang</th>
            <th>Nama</th>
            <th>Harga</th>
        </tr>
        <?php
        while($data_pengguna = mysqli_fetch_array($read)){
            echo "<tr>";
            echo "<td>".$data_pengguna['id_barang']."</td>";
            echo "<td>".$data_pengguna['nama']."</td>";
            echo "<td>".$data_pengguna['harga']."</td>";
            echo "<td><a href ='update_barang.php?id_barang=$data_pengguna[id_barang]'>Edit</a> | <a 
            href = 'delete_barang.php?id_barang=$data_pengguna[id_barang]'>Delete</a></td></tr>";
        }
        ?>
    </table>
</body>
</html>
