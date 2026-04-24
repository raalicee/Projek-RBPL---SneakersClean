<?php
session_start();
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lama = $_POST['nama_lama'];
    $nama_baru = mysqli_real_escape_string($conn, $_POST['nama_baru']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    $query = "UPDATE orders SET 
              nama = '$nama_baru', 
              telepon = '$telepon', 
              alamat = '$alamat' 
              WHERE nama = '$nama_lama'";

    if (mysqli_query($conn, $query)) {
        $_SESSION['sukses'] = "Data pelanggan berhasil diperbarui.";
        header("Location: dataCust.php");
        exit();
    }
}
?>