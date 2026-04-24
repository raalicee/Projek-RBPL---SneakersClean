<?php
session_start();
include "koneksi.php";

$kode = "ORD-".rand(100,999);

$nama = $_POST['nama'];
$telepon = $_POST['telepon'];
$alamat = $_POST['alamat'];
$sepatu = $_POST['jenis_sepatu'];
$layanan = $_POST['jenis_layanan'];
$catatan = $_POST['catatan'];
$metode = $_POST['metode'];

$query = mysqli_query($conn, "INSERT INTO orders 
    (kode_order, nama, telepon, alamat, jenis_sepatu, jenis_layanan, catatan, metode_pembayaran, status, tanggal) 
    VALUES 
    ('$kode', '$nama', '$telepon', '$alamat', '$sepatu', '$layanan', '$catatan', '$metode', 'Process', NOW())"
);

if($query) {
    $_SESSION['sukses'] = "Permintaan Layanan Berhasil Dibuat.";
    header("Location: riwayatOrder.php");
    exit();
} else {
    echo "Gagal mendaftar: " . mysqli_error($conn);
}
?>