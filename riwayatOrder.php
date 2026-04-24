<?php
session_start();
include "koneksi.php";

$query = mysqli_query($conn,"SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/riwayatOrder.css">
</head>
<body>

<nav class="sidebar">
    <div class="sidebar-logo"><h2>Sneakers<span>Clean</span></h2></div>
    <ul class="nav-links">
        <li><a href="dashboardCust.php"><i class="fas fa-home"></i> Beranda</a></li>
        <li><a href="formDaftar.php"><i class="fas fa-plus-circle"></i> Daftar Layanan</a></li>
        <li class="active"><a href="riwayatOrder.php"><i class="fas fa-history"></i> Riwayat</a></li>
    </ul>
</nav>

<div class="main-content">
    <div class="container">
    
    <?php if(isset($_SESSION['sukses'])): ?>
        <div class="alert-success">
            <?= $_SESSION['sukses']; ?>
        </div>
        <?php unset($_SESSION['sukses']); // Langsung hapus agar tidak muncul lagi saat refresh ?>
    <?php endif; ?>

    <h2 class="title">Riwayat Pesanan</h2>

    <?php
    while($data = mysqli_fetch_assoc($query)){
        
        $layanan = $data['jenis_layanan'];
        $harga = 0;

        if($layanan == "Deep Clean") {
            $harga = 35000;
        } elseif($layanan == "Unyellowing") {
            $harga = 45000;
        } elseif($layanan == "Whitening") {
            $harga = 40000;
        }

        $kode_display = "ORD-" . str_pad($data['id'], 3, "0", STR_PAD_LEFT);

        $statusClass = strtolower($data['status']); 
        ?>

        <a href="detailOrder.php?id=<?= $data['id']; ?>" class="order-card">
            <div class="order-header">
                <div>
                    <h3><?= $kode_display; ?></h3>
                    <p><?= $layanan; ?> - Rp <?= number_format($harga, 0, ',', '.'); ?></p>
                    <small>Tanggal Pesan: <?= $data['tanggal']; ?></small>
                </div>
                <span class="status <?= $statusClass; ?>"><?= $data['status']; ?></span>
            </div>
        </a>

    <?php } ?>
</div>
</div>

</body>
</html>