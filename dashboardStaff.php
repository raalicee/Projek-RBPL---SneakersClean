<?php
include "koneksi.php";

$process    = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders WHERE status='Process'"));
$ready      = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders WHERE status='Ready'"));
$done       = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders WHERE status='Done'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Staff - SneakersClean</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/dashboardStaff.css">
</head>
<body>

<nav class="sidebar">
    <div class="sidebar-logo"><h2>Sneakers<span>Clean</span></h2></div>
    <ul class="nav-links">
        <li class="active"><a href="dashboardStaff.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="daftarPesanan.php"><i class="fas fa-list-ul"></i> Daftar Pesanan</a></li>
    </ul>
</nav>

<main class="main-content">
    <div class="welcome-card">
        <h1>Selamat Datang, Staff!</h1>
        <p>Sistem Manajemen Laundry Sepatu</p>
    </div>

    <h3 class="stats-title">Status Pengerjaan</h3>
    <div class="stats-grid">
        <div class="stat-box"><h2><?= $process ?></h2><p>Process</p></div>
        <div class="stat-box"><h2><?= $done ?></h2><p>Done</p></div>
        <div class="stat-box"><h2><?= $ready ?></h2><p>Ready</p></div>
    </div>

    <a href="daftarPesanan.php" class="btn-action">Lihat Daftar Pesanan</a>
</main>

</body>
</html>