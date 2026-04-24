<?php
session_start();
include "koneksi.php";

$query_str = "SELECT * FROM orders ORDER BY id DESC";
$query = mysqli_query($conn, $query_str);
$jumlah_data = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemesanan - SneakersClean</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/riwayatPemesanan.css">
</head>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
        body { background-color: #fdf2f2; font-family: 'Poppins', sans-serif; }
        .app-wrapper { display: flex; min-height: 100vh; }
        
.app-wrapper { 
    display: flex; 
    min-height: 100vh; 
}
        .sidebar {
            width: 260px; background: #fff; border-right: 1px solid #eee;
            display: flex; flex-direction: column; padding: 20px; position: fixed; height: 100%;
        }
        .sidebar-logo h2 { font-size: 22px; margin-bottom: 40px; color: #333; }
        .sidebar-logo span { color: #A4B2DE; }
        .nav-links { list-style: none; flex-grow: 1; }
        .nav-links li { margin-bottom: 15px; }
        .nav-links a {
            text-decoration: none; color: #666; display: flex; align-items: center;
            padding: 12px 15px; border-radius: 10px; transition: 0.3s;
        }
        .nav-links li.active a, .nav-links a:hover { background: #A4B2DE; color: white; }
        .nav-links i { margin-right: 10px; }

.main-content { 
    margin-left: 260px;
    flex-grow: 1; 
    padding: 40px; 
    display: flex;
    flex-direction: column;
    align-items: center; 
}

.list-container {
    width: 100%;
    max-width: 800px; 
    display: flex;
    flex-direction: column;
    align-items: center;
}

.section-title {
    font-size: 24px;
    font-weight: 800;
    margin-bottom: 30px;
    align-self: flex-start; 
    max-width: 800px;
    width: 100%;
}

.order-card {
    background-color: #b5c0e9;
    border: 3px solid #000;
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 25px;
    box-shadow: 6px 6px 0px #000; 
    width: 100%;
}

.order-header { 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    margin-bottom: 12px; 
}

.order-header h2 { 
    margin: 0; 
    font-size: 22px; 
    font-weight: 900; 
}

.order-details p { 
    margin: 5px 0; 
    font-size: 14px; 
    color: #333; 
    line-height: 1.6;
}

.status-tag {
    padding: 5px 15px;
    border-radius: 12px;
    font-weight: 700;
    font-size: 12px;
    border: 2px solid #000;
}
.status-done { background-color: #a3e635; }
.status-process { background-color: #6366f1; color: white; }
.status-ready { background-color: #fde047; }
.status-waiting { background-color: #f97316; color: white; }

.empty-state {
    background-color: #8ce09e;
    color: white;
    border: 3px solid #000;
    border-radius: 15px;
    padding: 25px;
    text-align: center;
    font-weight: 700;
    font-size: 18px;
    box-shadow: 4px 4px 0px #000;
    width: 100%;
    max-width: 500px;
    margin-top: 50px;
}

@media (max-width: 768px) {
    .sidebar { width: 80px; }
    .main-content { margin-left: 80px; }
    .sidebar-logo h2, .nav-links span { display: none; } 
}
</style>
<body>

<div class="app-wrapper">
    <nav class="sidebar">
        <div class="sidebar-logo"><h2>Sneakers<span>Clean</span></h2></div>
        <ul class="nav-links">
            <li><a href="dashboardOwner.php"><i class="fas fa-home"></i> Beranda</a></li>
            <li><a href="dataCust.php"><i class="fas fa-users"></i> Data Pelanggan</a></li>
            <li class="active"><a href="riwayatPemesanan.php"><i class="fas fa-file-invoice"></i> Riwayat Pemesanan</a></li>
            <li><a href="riwayatTransaksi.php"><i class="fas fa-wallet"></i> Riwayat Transaksi</a></li>
            <li><a href="laporanKeuangan.php"><i class="fas fa-file-alt"></i> Laporan Keuangan</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <h1 class="section-title">Riwayat Pemesanan</h1>

        <div class="list-container">
            <?php if ($jumlah_data > 0): ?>
                <?php while($row = mysqli_fetch_assoc($query)): 
                    // Logika Penentuan Harga
                    $layanan = strtolower($row['jenis_layanan']);
                    $harga = 0;
                    if ($layanan == 'deep clean') {
                        $harga = 35000;
                    } elseif ($layanan == 'unyellowing') {
                        $harga = 45000;
                    } elseif ($layanan == 'whitening') {
                        $harga = 40000;
                    }

                    // Format Kode Order (Contoh: ORD-001)
                    $kode_order = "ORD-" . str_pad($row['id'], 3, "0", STR_PAD_LEFT);
                    
                    $status_class = strtolower($row['status']);
                ?>
                    <div class="order-card">
                        <div class="order-main">
                            <div class="order-header">
                                <h2><?= $kode_order ?></h2>
                                <span class="status-tag status-<?= $status_class ?>">
                                    <?= ucfirst($row['status']) ?>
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
                    Belum Ada Riwayat Pemesanan
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

</body>
</html>