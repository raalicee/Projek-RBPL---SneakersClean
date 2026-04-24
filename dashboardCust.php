<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Laundry Sepatu</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/dashboardCust.css">
</head>
<body>

<div class="main-wrapper">
    <nav class="sidebar">
        <div class="sidebar-logo"><h2>Sneakers<span>Clean</span></h2></div>
        <ul class="nav-links">
            <li class="active"><a href="dashboardCust.php"><i class="fas fa-home"></i> Beranda</a></li>
            <li><a href="formDaftar.php"><i class="fas fa-plus-circle"></i> Daftar Layanan</a></li>
            <li><a href="riwayatOrder.php"><i class="fas fa-history"></i> Riwayat</a></li>
        </ul>
    </nav>

    <main class="content">
        <header class="top-header">
            <div class="welcome-banner">
                <h3>Selamat Datang!</h3>
                <p>Kelola layanan laundry sepatu anda dengan mudah</p>
            </div>
        </header>

        <section class="section">
            <h4>Akses Cepat</h4>
            <div class="quick-access-grid">
                <a href="formDaftar.php" class="card">
                    <img src="image/sepatu1.png" alt="Icon" class="card-icon" style="width: 80px; height: auto;">
                    <div class="card-info">
                        <h4 style = "font-size: 22px;">Daftar Layanan</h4>
                        <p style = "font-size: 16px;">Pesan Layanan Cuci / Perawatan</p>
                    </div>
                </a>

                <a href="riwayatOrder.php" class="card">
                    <img src="image/list.png" alt="Icon" class="card-icon">
                    <div class="card-info">
                        <h4 style = "font-size: 22px;">Riwayat Pesanan</h4>
                        <p style = "font-size: 16px;">Lacak Status dan Ajukan Garansi</p>
                    </div>
                </a>
            </div>
        </section>

        <section class="section">
            <h4>Status Terbaru</h4>
            <?php
            
            $query = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC LIMIT 1");
            $data = mysqli_fetch_assoc($query);

            if($data){
                $kode_display = "ORD-" . str_pad($data['id'], 3, "0", STR_PAD_LEFT);
                
                $status_label = strtoupper($data['status']);
                $desc = "Pesanan anda sedang dalam tahap " . strtolower($data['status']) . ". ";
                if($data['status'] == "Process") {
                    $desc .= "Tim kami sedang melakukan pembersihan intensif.";
                } elseif($data['status'] == "Ready") {
                    $desc = "Sepatu Anda sudah bersih dan siap diambil!";
                }
                ?>
                
                <div class="status-card">
                    <div class="status-header">
                        <span class="badge-status"><?= $status_label ?></span>
                        <span class="order-id">#<?= $kode_display ?></span>
                    </div>
                    <p><?= $desc ?></p>
                    <p style="font-size: 12px; margin-top: 10px; color: #666;">
                        <i class="fas fa-clock"></i> Tanggal Masuk: <?= $data['tanggal'] ?>
                    </p>
                </div>

            <?php } else { ?>
                <div class="status-card" style="background: #fff; border-style: dashed;">
                    <p>Belum ada pesanan aktif. Mulai cuci sepatu pertamamu!</p>
                </div>
            <?php } ?>
        </section>
    </main>
</div>

</body>
</html>