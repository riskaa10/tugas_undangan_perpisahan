<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>undangan perpisahan</title>
</head>
<body>
    <h2>UNDANGAN HARI KELULUSAN SISWA&SISWI SMK RIYDHUL ULUM</h2>
    <h4>KATA SAMBUTAN DARI PANITIA🫡🫡:</h4>
    <h3>💫:“Setiap pertemuan pasti memiliki perpisahan, namun kenangan yang tercipta akan selalu abadi."</h3>
    <p>🎓:“Dengan penuh rasa syukur, kami mengundang Bapak/Ibu/Saudara/i untuk hadir dalam acara perpisahan yang diselenggarakan sebagai penutup kebersamaan yang penuh kenangan. Semoga momen ini menjadi awal langkah baru menuju masa depan yang lebih cerah.”</p>
    <p>tempat: smk riyadhul ulum</p>
    <p>alamat: ujung batu</p>
    <p>waktu: 08:35 - 12:25 </p>
        <h4>silahkan mengisi✍️ buku undangan kehadirannya bapak/ibu yang terhormat🙏.</h4>

    <a href="tambah.php">+ tambah data</a>
    <br>
    <table border="1" cellpadding="10">
    <tr>
        <th>id📌</th>
        <th>namaִֶָ🐇</th>
        <th>kelompok👩🏻‍💻</th>
        <th>waktu⏱️</th>
        <th>aksii🐾</th>
    </tr>

     <?php
    $data = mysqli_query($conn, "SELECT * FROM undangan_perpisahan");
    while($item = mysqli_fetch_array($data)) {
    ?>

    <tr>
        <td><?= $item['id']; ?></td>
        <td><?= $item['nama']; ?></td>
        <td><?= $item['kelompok']; ?></td>
        <td><?= $item['waktu']; ?></td>
         <td>
            <a href="edit.php?id=<?= $item['id']; ?>">edit</a>
            <a href="hapus.php?id=<?=$item['id']; ?>">hapus</a>
            </td>
        
        </tr>
    <?php
        }
    ?>
    </table>
</body>
</html>