<?php 
    include 'koneksi.php';
    $id = $_GET['id'];

    mysqli_query($conn, "DELETE FROM undangan_perpisahan WHERE id='$id'")

    header("location: index.php");
?>