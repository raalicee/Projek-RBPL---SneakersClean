<?php
include "koneksi.php";

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM orders WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) { echo "Pesanan tidak ditemukan."; exit; }

$status_garansi = $data['status_garansi'] ?? '';

$layanan = $data['jenis_layanan'];
$harga = 0;
if($layanan == "Deep Clean") { $harga = 35000; } 
elseif($layanan == "Unyellowing") { $harga = 45000; } 
elseif($layanan == "Whitening") { $harga = 40000; }

$kode_display = "ORD-" . str_pad($data['id'], 3, "0", STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #<?= $kode_display ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/detailOrder.css">
    <style>
        .notif-garansi {
            padding: 20px;
            border: 2px solid #000;
            border-radius: 20px;
            box-shadow: 5px 5px 0px #000;
            text-align: left;
            margin-top: 10px;
        }
        .notif-garansi.kuning { background-color: #FFE0B2; }
        .notif-garansi.hijau { background-color: #C8E6C9; }
        .notif-garansi h4 { font-weight: 700; margin-bottom: 5px; font-size: 16px; }
        .notif-garansi p { font-size: 13px; line-height: 1.4; }

        .warranty-not-available {
            background-color: #D9D9D9;
            padding: 20px;
            border-radius: 20px;
            border: 2px solid #333;
            box-shadow: 5px 5px 0px #333;
            text-align: left;
            margin-top: 10px;
        }
        .warranty-not-available h4 { font-size: 18px; font-weight: 700; margin-bottom: 5px; }
        .warranty-not-available p { font-size: 13px; color: #333; }
        
        .btn-warranty-red {
            display: block; width: 100%; background: #E53935; color: white; 
            padding: 15px; border-radius: 15px; border: 2px solid #000;
            font-weight: 700; text-decoration: none; text-align: center;
            box-shadow: 5px 5px 0px #000; margin-top: 10px;
        }
    </style>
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

<main class="main-content">
    <div class="container">
        <a href="riwayatOrder.php" class="back-link"><i class="fas fa-arrow-left"></i> Kembali ke Riwayat</a>
        
        <h1 class="page-title">Detail Pesanan</h1>
        
        <div class="header-box">
            <h2><?= $kode_display ?></h2>
            <p><strong>Layanan:</strong> <?= $layanan ?></p>
            <p><strong>Tanggal Pesan:</strong> <?= date('d F Y', strtotime($data['tanggal'])) ?></p>
            <p><strong>Biaya:</strong> Rp <?= number_format($harga, 0, ',', '.') ?></p>
            
            <?php if($status_garansi == 'Diproses'): ?>
                <span class="status-badge-inline" style="background:#C5E1A5; color: #2E7D32;">Garansi Diproses</span>
            <?php elseif($status_garansi == 'Selesai'): ?>
                <span class="status-badge-inline" style="background:#A5D6A7; color: #1B5E20;">Garansi Selesai</span>
            <?php else: ?>
                <span class="status-badge-inline"><?= $data['status'] ?></span>
            <?php endif; ?>
        </div>

        <h3 class="section-title">Riwayat Status</h3>
        <div class="timeline">
            <div class="t-item active">
                <h4>Pesanan Dibuat</h4>
                <p>Menunggu sepatu diantar ke toko</p>
            </div>

            <?php $isProcess = ($data['status'] == 'Process' || $data['status'] == 'Ready' || $data['status'] == 'Done'); ?>
            <div class="t-item <?= $isProcess ? 'active' : '' ?>">
                <h4>Proses Pencucian</h4>
                <p>Sepatu sedang dicuci intensif</p>
            </div>

            <?php $isDone = ($data['status'] == 'Ready' || $data['status'] == 'Done'); ?>
            <div class="t-item <?= $isDone ? 'active' : '' ?>">
                <h4>Selesai & Quality Control</h4>
                <p>Sepatu siap diambil atau dikirim</p>
            </div>
        </div>

        <h3 class="section-title">Opsi Garansi</h3>
        <div class="warranty-section">
            <?php if($status_garansi == 'Diproses'): ?>
                <div class="notif-garansi kuning">
                    <h4>Permintaan Garansi Sudah Diajukan</h4>
                    <p>Permintaan garansi anda sedang diproses oleh sistem. Mohon tunggu konfirmasi.</p>
                </div>

            <?php elseif($status_garansi == 'Selesai'): ?>
                <div class="notif-garansi hijau">
                    <h4>Permintaan Garansi Berhasil Diklaim</h4>
                    <p>Anda berhasil mendapatkan potongan 50% dari harga asli.</p>
                </div>

            <?php elseif($data['status'] == 'Done'): ?>
                <a href="formGaransi.php?id=<?= $data['id']; ?>" class="btn-warranty-red">
                    Ajukan Garansi
                </a>
                <p style="font-size: 11px; color: #999; text-align: center; margin-top: 10px;">Garansi berlaku maksimal 3 hari setelah status "Done"</p>

            <?php else: ?>
                <div class="warranty-not-available">
                    <h4>Garansi belum tersedia</h4>
                    <p>Garansi dapat diajukan setelah status pesanan "Done"</p>
                </div>
            <?php endif; ?>
        </div>    
    </div>
</main>

</body>
</html>