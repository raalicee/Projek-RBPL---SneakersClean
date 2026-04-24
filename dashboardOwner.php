<?php
include "koneksi.php";

// Query mengambil 5 pesanan terbaru berdasarkan ID terbesar
$query_pesanan = "SELECT * FROM orders ORDER BY id DESC LIMIT 5";
$tampil_pesanan = mysqli_query($conn, $query_pesanan);

$total_pemesan = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders"));
$total_pelanggan = mysqli_num_rows(mysqli_query($conn, "SELECT DISTINCT nama FROM orders"));
$count_ready = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders WHERE status='Ready'"));
$count_process = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders WHERE status='Process'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Owner - SneakersClean</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/dashboardOwner.css">
</head>

<style>
    .order-list {
    margin-top: 10px;
}

.order-item {
    background: #E0E0E0; 
    border: 3px solid #000;
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 6px 6px 0px #000; 
}

.order-info strong {
    display: block;
    font-size: 18px;
    font-weight: 800;
    color: #333;
}

.order-info span {
    font-size: 14px;
    color: #555;
    font-weight: 600;
}

.badge {
    padding: 8px 25px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 800;
    color: #000;
    border: 2px solid #000;
}

.badge.process { background: #7A89E9; } 
.badge.ready { background: #FFE082; }   
.badge.waiting { background: #FF9100; } 
.badge.done { background: #98E2A7; }   
</style>

<body>
    <div class="app-wrapper">
    <nav class="sidebar">
        <div class="sidebar-logo">
            <h2>Sneakers<span>Clean</span></h2>
        </div>
            <ul class="nav-links">
                <li class="active"><a href="dashboardOwner.php"><i class="fas fa-home"></i> Beranda</a></li>
                <li><a href="dataCust.php"><i class="fas fa-users"></i> Data Pelanggan</a></li>
                <li><a href="riwayatPemesanan.php"><i class="fas fa-file-invoice"></i> Riwayat Pemesanan</a></li>
                <li><a href="riwayatTransaksi.php"><i class="fas fa-wallet"></i> Riwayat Transaksi</a></li>
                <li><a href="laporanKeuangan.php"><i class="fas fa-file-alt"></i> Laporan Keuangan</a></li>
            </ul>
    </nav>

    <main class="main-content">
        <div class="welcome-banner">
            <h1>Selamat Datang, Owner!</h1>
            <p>Sistem Manajemen Laundry Sepatu</p>
        </div>

        <h3 class="section-title">Status Pengerjaan</h3>
        <div class="stats-grid">
            <div class="stat-card">
                <p>Total Pemesan</p>
                <div class="count"><?= $total_pemesan ?></div>
            </div>
            <div class="stat-card">
                <p>Total Pelanggan</p>
                <div class="count"><?= $total_pelanggan ?></div>
            </div>
            <div class="stat-card">
                <p>Ready</p>
                <div class="count"><?= $count_ready ?></div>
            </div>
            <div class="stat-card">
                <p>Process</p>
                <div class="count"><?= $count_process ?></div>
            </div>
        </div>  

        <h3 class="section-title">Pemesanan Terbaru</h3>
        <div class="order-list">
            <?php while($row = mysqli_fetch_assoc($tampil_pesanan)): ?>
                <?php 
                    // Membuat kode berurut otomatis ORD-001, dst berdasarkan ID
                    $formatted_id = "ORD-" . str_pad($row['id'], 3, "0", STR_PAD_LEFT);
                    
                    // Mengambil tanggal dari database
                    $tanggal_daftar = date('d-m-Y', strtotime($row['tanggal']));
                    
                    $status_class = strtolower($row['status']); 
                ?>
                <div class="order-item">
                    <div class="order-info">
                        <strong><?= $row['nama'] ?> - <?= $formatted_id ?></strong>
                        <span><?= $row['jenis_layanan'] ?> (<?= $tanggal_daftar ?>)</span>
                    </div>
                    
                    <div class="badge <?= $status_class ?>">
                        <?= ucfirst($row['status']) ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </main>
</div>
</body>
</html>