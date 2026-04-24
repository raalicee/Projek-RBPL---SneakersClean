<?php
session_start(); 
include "koneksi.php";

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

if ($search !== '') {
    $query_str = "SELECT * FROM orders WHERE 
                  kode_order LIKE '%$search%' OR 
                  nama LIKE '%$search%' 
                  ORDER BY kode_order DESC";
} else {
    $query_str = "SELECT * FROM orders ORDER BY id DESC";
}

$query = mysqli_query($conn, $query_str);
$jumlah_data = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pesanan - SneakersClean</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/daftarPesanan.css">
</head>
<body>

<nav class="sidebar">
    <div class="sidebar-logo"><h2>Sneakers<span>Clean</span></h2></div>
    <ul class="nav-links">
        <li><a href="dashboardStaff.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li class="active"><a href="daftarPesanan.php"><i class="fas fa-list-ul"></i> Daftar Pesanan</a></li>
    </ul>
</nav>

<main class="main-content">
    <div class="header-section">
        <h1>Daftar Pemesanan</h1>

        <?php if(isset($_SESSION['sukses'])): ?>
            <div id="notif-status" class="notif-sukses">
                <?= $_SESSION['sukses']; ?>
            </div>
            <?php unset($_SESSION['sukses']); // Langsung hapus agar tidak muncul lagi saat refresh ?>
        <?php endif; ?>

<style>
.notif-sukses {
    position: fixed;
    top: 20px;
    left: 55%; 
    transform: translateX(-50%);
    background-color: #8ce09e; 
    color: white;
    border: 3px solid #000;
    border-radius: 15px;
    padding: 12px 25px;
    font-weight: 700;
    box-shadow: 4px 4px 0px #000;
    z-index: 9999;
    width: fit-content;
}
</style>
        
<form action="daftarPesanan.php" method="GET" class="search-container">
    <div class="search-bar">
        <i class="fas fa-search"></i>
        <input type="text" name="search" placeholder="Cari ID atau pelanggan" value="<?= htmlspecialchars($search) ?>">
    </div>
    
    <button type="submit" class="btn-filter">
        <i class="fas fa-filter"></i> Filter
    </button>
</form>

<div class="list-pesanan">
    <?php if ($jumlah_data > 0): ?>
        <?php while($row = mysqli_fetch_assoc($query)): 
            $kode = "ORD-" . str_pad($row['id'], 3, "0", STR_PAD_LEFT);
            $status_class = strtolower($row['status']);
        ?>
        <a href="detailPemesan.php?id=<?= $row['id'] ?>" class="order-link">
            <div class="order-card">
                <div class="order-info">
                    <h3><?= $kode ?></h3>
                    <p><strong>Pelanggan:</strong> <?= $row['nama'] ?></p>
                    <p><strong>Layanan:</strong> <?= $row['jenis_layanan'] ?></p>
                    <p><strong>Tgl:</strong> <?= $row['tanggal'] ?></p>
                </div>
                <div class="status-tag status-<?= $status_class ?>">
                    <?= $row['status'] ?>
                </div>
            </div>
        </a>
    <?php endwhile; ?>

    <?php else: ?>
        <div class="not-found-box">
            Data Layanan Tidak Ditemukan.
        </div>
    <?php endif; ?>
</div>
</main>
<script>
    window.addEventListener('DOMContentLoaded', (event) => {
        const notif = document.getElementById('notif-status'); 
        
        if (notif) {
            setTimeout(() => {
                notif.style.transition = "opacity 0.5s ease";
                notif.style.opacity = "0";
                
                setTimeout(() => {
                    notif.style.display = "none";
                }, 500);
            }, 3000); 
        }
    });
</script>
</body>
</html>