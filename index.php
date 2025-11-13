<?php
include("koneksi_cod.php");
$barang = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id_barang DESC");
$pembeli = mysqli_query($koneksi, "SELECT * FROM pembeli ORDER BY id_pembeli DESC");
$kurir  = mysqli_query($koneksi, "SELECT * FROM kurir ORDER BY id_kurir DESC");
?>
<!DOCTYPE html>
<head><title>Table Barang, Pembeli, Kurir</title></head>
<body>
    <h2>Menampilkan data barang, pembeli, dan kurir dari database</h2>
    <h3>Table Barang</h3>
    <table border="1">
        <tr>
            <th>ID Barang</th>
            <th>Nama</th>
            <th>Harga</th>
        </tr>
        <?php while($data = mysqli_fetch_array($barang)){ ?>
            <tr>
                <td><?= $data['id_barang']; ?></td>
                <td><?= $data['nama']; ?></td>
                <td><?= $data['harga']; ?></td>
            </tr>
        <?php } ?>
    </table>
    <h3>Table Pembeli</h3>
    <table border="1">
        <tr>
            <th>ID Pembeli</th>
            <th>Nama</th>
            <th>No HP</th>
            <th>Alamat</th>
        </tr>
        <?php while($data = mysqli_fetch_array($pembeli)){ ?>
            <tr>
                <td><?= $data['id_pembeli']; ?></td>
                <td><?= $data['nama']; ?></td>
                <td><?= $data['no_hp']; ?></td>
                <td><?= $data['alamat']; ?></td>
            </tr>
        <?php } ?>
    </table>
    <h3>Table Kurir</h3>
    <table border="1">
        <tr>
            <th>ID Kurir</th>
            <th>Nama</th>
            <th>No HP</th>
        </tr>
        <?php while($data = mysqli_fetch_array($kurir)){ ?>
            <tr>
                <td><?= $data['id_kurir']; ?></td>
                <td><?= $data['nama']; ?></td>
                <td><?= $data['no_hp']; ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
