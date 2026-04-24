<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Debugging: Pastikan koneksi aman
    if (!$conn) {
        die("Koneksi Database Gagal: " . mysqli_connect_error());
    }

    $id_order = $_POST['id_order'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    // Validasi apakah file ada
    if (!isset($_FILES['foto_bukti']) || $_FILES['foto_bukti']['error'] !== UPLOAD_ERR_OK) {
        die("Error: Foto bukti tidak terupload dengan benar. Cek form enctype.");
    }

    $nama_file = $_FILES['foto_bukti']['name'];
    $tmp_file = $_FILES['foto_bukti']['tmp_name'];
    $folder_tujuan = "uploads/"; 
    $nama_baru = time() . "_" . $nama_file; 

    if (!is_dir($folder_tujuan)) {
        die("Error: Folder 'uploads' tidak ditemukan.");
    }

    if (move_uploaded_file($tmp_file, $folder_tujuan . $nama_baru)) {
        
        $sql = "UPDATE orders SET 
                status_garansi = 'Diproses', 
                catatan = '$deskripsi', 
                foto_bukti = '$nama_baru' 
                WHERE id = '$id_order'";
        
        if (mysqli_query($conn, $sql)) {
            echo "success";
        } else {
            echo "Error SQL: " . mysqli_error($conn);
        }
    } else {
        echo "Error: Gagal memindahkan file ke folder uploads. Cek permission folder.";
    }
}
?>