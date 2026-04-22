<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>undangan perpisahan</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    background: #f5f7fa;
    text-align: center;
}

h2 {
    color: #2c3e50;
}

a {
    text-decoration: none;
    background: #34db6c;
    color: white;
    padding: 6px 10px;
    border-radius: 4px;
}

table {
    margin: 20px auto;
    border-collapse: collapse;
    width: 80%;
    background: white;
}

th {
    background: #3498db;
    color: white;
}

th, td {
    padding: 8px;
}

tr:nth-child(even) {
    background: #f2f2f2;
}

    </style>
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

    <p>🎓: Setiap pertemuan akan berakhir dengan perpisahan, namun kenangan akan tetap abadi. Terima kasih atas kebersamaan yang telah terjalin. Sampai jumpa di kesuksesan masing-masing.</p>
    <h3>💫: Demikian brakhir sudah acara perpisahan ini. Besar harapan kami atas kehadiran Bapak/Ibu/Saudara/i untuk turut serta dalam momen perpisahan yang penuh makna ini. Atas perhatian dan kehadirannya, kami ucapkan terima kasih.</h3>
</body>
</html>