<?php
include "koneksi.php"; 

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'harian';

// Logika Query SQL berdasarkan filter
if ($filter == 'mingguan') {
    // Filter Mingguan
    $sql_pendapatan = "SELECT SUM(total) as total_pendapatan FROM transaksi WHERE status = 'Lunas' AND YEARWEEK(tgl_transaksi, 1) = YEARWEEK(CURDATE(), 1)";
} elseif ($filter == 'tahunan') {
    // Filter Tahunan
    $sql_pendapatan = "SELECT SUM(total) as total_pendapatan FROM transaksi WHERE status = 'Lunas' AND YEAR(tgl_transaksi) = YEAR(CURDATE())";
} else {
    // Filter Harian (Default)
    $sql_pendapatan = "SELECT SUM(total) as total_pendapatan FROM transaksi WHERE status = 'Lunas' AND DATE(tgl_transaksi) = CURDATE()";
}

$query_total = mysqli_query($conn, $sql_pendapatan);
$data_total = mysqli_fetch_assoc($query_total);
$total_pendapatan = $data_total['total_pendapatan'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan - SneakersClean</title>
    <link rel="stylesheet" href="css/laporanKeuangan.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<style>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Poppins', sans-serif; background-color: #fdf2f2; color: #333; }
    .app-wrapper { display: flex; min-height: 100vh; }

    .sidebar { width: 260px; background: #fff; border-right: 1px solid #eee; display: flex; flex-direction: column; padding: 20px; position: fixed; height: 100%; }
    .sidebar-logo h2 { font-size: 22px; margin-bottom: 40px; color: #333; }
    .sidebar-logo span { color: #A4B2DE; }
    .nav-links { list-style: none; flex-grow: 1; }
    .nav-links li { margin-bottom: 15px; }
    .nav-links a {
        text-decoration: none; color: #666; display: flex; align-items: center;
        padding: 12px 15px; border-radius: 10px; transition: 0.3s;
        gap: 10px;
    }
    .nav-links li.active a, .nav-links a:hover { background: #A4B2DE; color: white; }

    .main-content { margin-left: 270px; flex-grow: 1; padding: 40px; display: flex; flex-direction: column; }
    
    .laporan-container { width: 100%; max-width: 500px; } 

    .filter-group { display: flex; justify-content: center; gap: 15px; margin-bottom: 30px; }
    .filter-btn {
        padding: 10px 20px; background: #fff; border: 3px solid #000; border-radius: 12px;
        font-weight: 700; cursor: pointer; box-shadow: 4px 4px 0px #000;
        text-decoration: none; color: #333; transition: none; 
    }
    
    .filter-btn.active { background: #A4B2DE; color: #fff; border: 3px solid #000; box-shadow: 4px 4px 0px #000; }
    
    .report-card { 
        width: 800px; 
        background: #778ed9; color: white; padding: 30px; 
        border: 3px solid #000; border-radius: 20px; box-shadow: 6px 6px 0px #000;
        margin-bottom: 10px; 
    }
    .report-card h3 { font-size: 16px; opacity: 0.8; margin-bottom: 10px; }
    .report-card p { font-size: 28px; font-weight: 900; } 

    .download-btn {
        width: 800px;
        padding: 15px; background: #2D3269; color: white; border: 3px solid #000;
        border-radius: 15px; font-weight: 800; cursor: pointer;
        box-shadow: 6px 6px 0px #000; font-size: 16px; font-family: 'Poppins', sans-serif;
    }
    .download-btn:hover { background: #3a407d; transform: translateY(-2px); }

    @media (max-width: 768px) {
        .sidebar { width: 80px; padding: 20px 10px; }
        .main-content { margin-left: 80px; padding: 20px; }
        .sidebar-logo h2, .nav-links span { display: none; }
        .nav-links a { justify-content: center; } 
    }
</style>
</style>
<body>

<div class="app-wrapper">
    <nav class="sidebar">
        <div class="sidebar-logo"><h2>Sneakers<span>Clean</span></h2></div>
        <ul class="nav-links">
            <li><a href="dashboardOwner.php"><i class="fas fa-home"></i> Beranda</a></li>
            <li><a href="dataCust.php"><i class="fas fa-users"></i> Data Pelanggan</a></li>
            <li><a href="riwayatPemesanan.php"><i class="fas fa-file-invoice"></i> Riwayat Pemesanan</a></li>
            <li><a href="riwayatTransaksi.php"><i class="fas fa-wallet"></i> Riwayat Transaksi</a></li>
            <li class="active"><a href="laporanKeuangan.php"><i class="fas fa-file-alt"></i> Laporan Keuangan</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <div class="laporan-container">
            <h2>Laporan Keuangan</h2>

            <div class="filter-group">
                <a href="?filter=harian" class="filter-btn <?= $filter == 'harian' ? 'active' : '' ?>">Harian</a>
                <a href="?filter=mingguan" class="filter-btn <?= $filter == 'mingguan' ? 'active' : '' ?>">Mingguan</a>
                <a href="?filter=tahunan" class="filter-btn <?= $filter == 'tahunan' ? 'active' : '' ?>">Tahunan</a>
            </div>

        <div class="report-grid">
            <div class="report-card">
                <?php
                    $filter = isset($_GET['filter']) ? $_GET['filter'] : 'harian';

                    $sql = "SELECT SUM(transaksi.total) as total_pendapatan 
                            FROM transaksi 
                            JOIN orders ON transaksi.id_order = orders.id 
                            WHERE transaksi.status = 'Lunas'";

                    $result = mysqli_query($conn, $sql);

                    $data = mysqli_fetch_assoc($result);
                    $total_pendapatan = $data['total_pendapatan'] ?? 0;
                    ?>

                <h3>Total Pendapatan</h3>
                <p>Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></p>
            </div>
            </div>

        <button class="download-btn" onclick="window.print()">
            <i class="fas fa-download"></i> Download Laporan
        </button>
    </main>
</div>

</body>
</html>