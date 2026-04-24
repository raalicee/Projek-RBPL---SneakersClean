<?php
session_start(); 
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form updateStatus.php
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $status_baru = mysqli_real_escape_string($conn, $_POST['status']);

    $sql = "UPDATE orders SET status = '$status_baru' WHERE id = '$id'";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        $_SESSION['sukses'] = "Status pesanan berhasil diperbarui!";
        header("Location: daftarPesanan.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: daftarPesanan.php");
    exit();
}
?>