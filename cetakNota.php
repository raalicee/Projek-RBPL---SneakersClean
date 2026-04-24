<?php
include "koneksi.php";
$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

if ($id != '') {
    $query = mysqli_query($conn, "SELECT * FROM orders WHERE id = '$id'");
    $data = mysqli_fetch_assoc($query);

    $daftar_harga = ['Deep Clean' => 35000, 'Unyellowing' => 45000, 'Whitening' => 40000];
    $harga_awal = $daftar_harga[$data['jenis_layanan']];
    $is_garansi = (!empty($data['garansi']) && $data['garansi'] != '-') ? true : false;
    $diskon = $is_garansi ? ($harga_awal * 0.5) : 0;
    $total_bayar = $harga_awal - $diskon;

    if ($data['pembayaran'] != 'Lunas') {
        // Update status di orders
        mysqli_query($conn, "UPDATE orders SET pembayaran = 'Lunas' WHERE id = '$id'");
        
        // Insert ke transaksi
        mysqli_query($conn, "INSERT INTO transaksi (id_order, total, tgl_transaksi, status) 
                            VALUES ('$id', '$total_bayar', NOW(), 'Lunas')");
    }
} else {
    header("Location: daftarPesanan.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nota SneakersClean</title>
    <style>
        body { font-family: 'Poppins', sans-serif; display: flex; justify-content: center; padding: 20px; }
        .nota-box {
            width: 400px;
            margin: 20px auto;
            padding: 20px;
            border: 3px solid #000;
            border-radius: 20px;
            position: relative;
            background: #fff;
            font-family: 'Courier New', Courier, monospace; 
        }
        .btn-close-nota {
            position: absolute;
            top: 10px;
            right: 15px;
            text-decoration: none;
            color: #000;
            font-size: 24px;
            font-weight: bold;
        }
        .header { text-align: center; margin-bottom: 20px; }
        .info { font-size: 12px; margin-bottom: 5px; }
        .line { border-top: 1px solid #ccc; margin: 10px 0; }
        .bold { font-weight: 700; }
        .flex { display: flex; justify-content: space-between; }
        @media print { .no-print { display: none; } }

    </style>
</head>
<body>
    <div class="nota-box">
        <a href="detailPemesan.php?id=<?= $id ?>" class="btn-close-nota">&times;</a>

        <div class="header">
            <h3 style="margin:0;">SneakersClean</h3>
            <span style="font-size:10px;">Tanggal: <?= date('d/m/Y ; H.i') ?></span>
        </div>

        <div class="info">Pelanggan: <?= $data['nama'] ?></div>
        <div class="info">Layanan: <?= $data['jenis_layanan'] ?></div>
        <div class="info">Garansi: <?= $is_garansi ? 'Ya' : 'Tidak' ?></div>

        <div class="line"></div>

        <div class="flex info">
            <span>Total Harga:</span>
            <span>Rp. <?= number_format($harga_awal, 0, ',', '.') ?></span>
        </div>
        <div class="flex info" style="color:red;">
            <span>Diskon Garansi (50%):</span>
            <span>- Rp. <?= number_format($diskon, 0, ',', '.') ?></span>
        </div>
        <div class="flex info">
            <span>Metode Pembayaran:</span>
            <span><?= htmlspecialchars($data['metode_pembayaran'] ?? 'Cash') ?></span>
        </div>

        <div class="line" style="border-top: 2px solid #000;"></div>

        <div class="flex bold" style="font-size:16px;">
            <span>Total Bayar</span>
            <span>Rp. <?= number_format($total_bayar, 0, ',', '.') ?></span>
        </div>

    </div>
</body>
</html>