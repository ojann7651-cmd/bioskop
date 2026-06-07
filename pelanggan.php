<?php
include 'koneksi.php';

$data = mysqli_query($conn,"SELECT * FROM pelanggan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pelanggan</title>
</head>
<body>

<h2>Data Pelanggan</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>No HP</th>
    <th>Email</th>
</tr>

<?php while($row = mysqli_fetch_array($data)){ ?>
<tr>
    <td><?php echo $row['id_pelanggan']; ?></td>
    <td><?php echo $row['nama']; ?></td>
    <td><?php echo $row['no_hp']; ?></td>
    <td><?php echo $row['email']; ?></td>
</tr>
<?php } ?>

</table>

<br>
<a href="index.php">Kembali</a>

</body>
</html>