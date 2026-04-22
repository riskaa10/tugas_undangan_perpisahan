<?php 
    include 'koneksi.php';
    $id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM undangan_perpisahan WHERE id='$id'");
$item = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit data perserta</title>
</head>
<body>
     <h1>ubah data perserta</h1>
    <form method="post">
        nama: <input type="text" name="nama" value="<?= $item['nama']; ?>"><br><br>
        kelompok: <input type="text" name="kelompok"  value="<?= $item['kelompok']; ?>"><br><br>
        waktu: <input type="time" name="waktu"  value="<?= $item['waktu']; ?>"><br><br>

        <button type="submit" name="update">update</button>
  </form>
</body>
</html>

<?php
if(isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE undangan_perpisahan SET
        nama='$_POST[nama]',
        kelompok='$_POST[kelompok]',
        waktu='$_POST[waktu]'
        WHERE id='$id'
        ");
    
    header("location: index.php");
}
?>