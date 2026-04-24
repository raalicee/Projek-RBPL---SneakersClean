<?php
session_start();
include "koneksi.php";

if (isset($_GET['nama'])) {
    $nama = mysqli_real_escape_string($conn, $_GET['nama']);

    $query = "DELETE FROM orders WHERE nama = '$nama'";

    if (mysqli_query($conn, $query)) {
        $_SESSION['sukses'] = "Data pelanggan berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal menghapus data: " . mysqli_error($conn);
    }
}

header("Location: dataCust.php");
exit();
?>