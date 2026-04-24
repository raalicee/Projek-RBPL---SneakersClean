<?php
session_start();
include "koneksi.php";

$query = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
$jumlah_data = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - SneakersClean</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/riwayatTransaksi.css"> </head>
<body>

<div class="app-wrapper">
    <nav class="sidebar">
        <div class="sidebar-logo"><h2>Sneakers<span>Clean</span></h2></div>
        <ul class="nav-links">
            <li><a href="dashboardOwner.php"><i class="fas fa-home"></i> Beranda</a></li>
            <li><a href="dataCust.php"><i class="fas fa-users"></i> Data Pelanggan</a></li>
            <li><a href="riwayatPemesanan.php"><i class="fas fa-file-invoice"></i> Riwayat Pemesanan</a></li>
            <li class="active"><a href="riwayatTransaksi.php"><i class="fas fa-wallet"></i> Riwayat Transaksi</a></li>
            <li><a href="laporanKeuangan.php"><i class="fas fa-file-alt"></i> Laporan Keuangan</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <h1 class="section-title">Riwayat Transaksi</h1>

        <div class="list-container">
            <?php if ($jumlah_data > 0): ?>
                <?php while($row = mysqli_fetch_assoc($query)): 
                    // Logika Harga berdasarkan layanan
                    $layanan = strtolower($row['jenis_layanan']);
                    $harga = ($layanan == 'unyellowing') ? 45000 : (($layanan == 'whitening') ? 40000 : 35000);

                    // Format Kode Transaksi & Order
                    $id_formatted = str_pad($row['id'], 3, "0", STR_PAD_LEFT);
                    $kode_trx = "TRX-" . $id_formatted;
                    $kode_ord = "ORD-" . $id_formatted;
                    
                   $status_bayar = $row['pembayaran'];
                   $status_class = str_replace(' ', '-', strtolower($status_bayar));
                ?>
                    <div class="order-card">
                        <div class="order-main">
                            <div class="order-header">
                                <h2><?= $kode_trx ?> (<?= $kode_ord ?>)</h2>
                                <span class="status-tag status-<?= $status_class ?>">
                                    <?= htmlspecialchars($status_bayar) ?>
                                </span>
                            </div>
                            <div class="order-details">
                                <p><strong>Pelanggan:</strong> <?= htmlspecialchars($row['nama']) ?></p>
                                <p><strong>Layanan:</strong> <?= htmlspecialchars($row['jenis_layanan']) ?></p>
                                <p><strong>Total:</strong> Rp. <?= number_format($harga, 0, ',', '.') ?> | <strong>Tgl:</strong> <?= date('d F Y', strtotime($row['tanggal'])) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>

            <?php else: ?>
                <div class="empty-state">
                    Belum Ada Riwayat Transaksi
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

</body>
</html>