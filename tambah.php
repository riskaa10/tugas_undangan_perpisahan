<?php  include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tambah perserta undangan</title>
</head>
<body>
    <form method="post">
    nama:<input type="text" name="nama" required><br><br>

    Kelompok:
       <select name="kelompok">
        <option value="">-- pilihan kelompok--</option>
        <option value="orang tua">orang tua</option>
        <option value="guru">guru</option>
        <option value="Tamu khusus">Tamu khusus</option>
       </select>
       <br><br>

    waktu:<input type="time" name="waktu" required><br><br>

</body>
</html>

<?php
if(isset($_POST['save'])){
    mysqli_query($conn, "INSERT INTO undangan_perpisahan (nama, kelompok, waktu) VALUES(
    '$_POST[nama]',
    '$_POST[kelompok]',
    '$_POST[waktu]'
    )");

    header("location: index.php");
}