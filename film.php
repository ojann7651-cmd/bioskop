<?php
include 'koneksi.php';

$data = mysqli_query($conn,"SELECT * FROM film");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Film</title>
</head>
<body>

<h2>Data Film</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Judul Film</th>
    <th>Genre</th>
    <th>Durasi</th>
    <th>Harga Tiket</th>
</tr>

<?php while($row = mysqli_fetch_array($data)){ ?>
<tr>
    <td><?php echo $row['id_film']; ?></td>
    <td><?php echo $row['judul_film']; ?></td>
    <td><?php echo $row['genre']; ?></td>
    <td><?php echo $row['durasi']; ?></td>
    <td><?php echo $row['harga_tiket']; ?></td>
</tr>
<?php } ?>

</table>

<br>
<a href="index.php">Kembali</a>

</body>
</html>