<?php
include "koneksi.php";

$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';
if ($id == '') { header("Location: daftarPesanan.php"); exit; }

$query = mysqli_query($conn, "SELECT * FROM orders WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

// Logika Daftar Harga
$daftar_harga = [
    'Deep Clean' => 35000,
    'Unyellowing' => 45000,
    'Whitening' => 40000
];

$harga_awal = isset($daftar_harga[$data['jenis_layanan']]) ? $daftar_harga[$data['jenis_layanan']] : 0;

$is_garansi = (!empty($data['garansi']) && $data['garansi'] != '-') ? true : false;
$diskon = $is_garansi ? ($harga_awal * 0.5) : 0;
$total_bayar = $harga_awal - $diskon;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran <?= $data['id'] ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/updateStatus.css"> 
    <style>
    body {
        background-color: #fdf2f2;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        font-family: 'Poppins', sans-serif;
    }

    .final-card {
        background: white; 
        border: 3px solid #000; 
        border-radius: 25px;
        padding: 30px; 
        box-shadow: 8px 8px 0px #000; 
        width: 90%;
        max-width: 350px;
        box-sizing: border-box;
    }

    .final-card h2 {
        text-align: center; 
        margin: 0 0 25px 0; 
        font-size: 22px;
    }

    .line { border-top: 2px solid #000; margin: 15px 0; }
    
    .flex-row { 
        display: flex; 
        justify-content: space-between; 
        margin-bottom: 10px; 
        font-size: 14px; 
    }

    .text-red { color: #FF5252; font-weight: 600; }
    
    .total-row { 
        font-size: 18px; 
        font-weight: 700; 
        margin-top: 10px; 
    }

    .btn-cetak-nota {
        background: #2D3269;
        color: white;
        display: block;
        width: 100%;
        border-radius: 20px;
        border: 3px solid #000;
        padding: 12px; 
        font-size: 16px;
        font-weight: 700;
        text-align: center;
        text-decoration: none;
        box-shadow: 4px 4px 0px #000;
        cursor: pointer;
        margin-top: 25px;
        box-sizing: border-box;
        transition: transform 0.1s;
    }

    .btn-cetak-nota:active {
        transform: translate(2px, 2px);
        box-shadow: 2px 2px 0px #000;
    }
</style>
</head>
<body style="background-color: #fdf2f2;">
    <div class="final-card">
        <h2 style="text-align:center; margin-bottom:25px;">Finalisasi Transaksi</h2>
        
        <div class="flex-row">
            <span>Harga Normal</span>
            <span>Rp. <?= number_format($harga_awal, 0, ',', '.') ?></span>
        </div>
        
        <div class="flex-row">
            <span class="text-red">Diskon Garansi (50%)</span>
            <span class="text-red"><?= $is_garansi ? "- Rp. ".number_format($diskon, 0, ',', '.') : "Rp. 0" ?></span>
        </div>
        
        <div class="flex-row">
            <span>Metode Pembayaran</span>
            <span><?= htmlspecialchars($data['metode_pembayaran'] ?? 'Belum dipilih') ?></span>
        </div>

        <div class="line"></div>

        <div class="flex-row total-row">
            <span>Total Bayar</span>
            <span>Rp. <?= number_format($total_bayar, 0, ',', '.') ?></span>
        </div>

        <a href="cetakNota.php?id=<?= $id ?>" class="btn-neubrutalism btn-cetak-nota" style="margin-top:30px; display:block; text-decoration:none;">
            Cetak Nota
        </a>
    </div>
</body>
</html>