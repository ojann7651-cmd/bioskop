<?php
include 'koneksi.php';

$data = mysqli_query($conn,"
SELECT
pemesanan.id_pemesanan,
pelanggan.nama,
film.judul_film,
pemesanan.jumlah_tiket,
pemesanan.popcorn,
pemesanan.minuman,
pemesanan.total_harga,
pemesanan.tanggal_pesan
FROM pemesanan
JOIN pelanggan
ON pemesanan.id_pelanggan = pelanggan.id_pelanggan
JOIN film
ON pemesanan.id_film = film.id_film
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pemesanan</title>
</head>
<body>

<h2>Data Pemesanan Tiket Bioskop</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Pelanggan</th>
    <th>Film</th>
    <th>Jumlah Tiket</th>
    <th>Popcorn</th>
    <th>Minuman</th>
    <th>Total Harga</th>
    <th>Tanggal</th>
</tr>

<?php while($row = mysqli_fetch_array($data)){ ?>
<tr>
    <td><?php echo $row['id_pemesanan']; ?></td>
    <td><?php echo $row['nama']; ?></td>
    <td><?php echo $row['judul_film']; ?></td>
    <td><?php echo $row['jumlah_tiket']; ?></td>
    <td><?php echo $row['popcorn']; ?></td>
    <td><?php echo $row['minuman']; ?></td>
    <td><?php echo $row['total_harga']; ?></td>
    <td><?php echo $row['tanggal_pesan']; ?></td>
</tr>
<?php } ?>

</table>

<br>
<a href="index.php">Kembali</a>

</body>
</html>