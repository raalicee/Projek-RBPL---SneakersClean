<?php
session_start();
include "koneksi.php";

// Query Data Pelanggan (Unik dari tabel orders)
$query_pelanggan = "SELECT nama, telepon, alamat FROM orders GROUP BY nama ORDER BY id DESC";
$tampil_pelanggan = mysqli_query($conn, $query_pelanggan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - SneakersClean</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/dataCust.css">    
    <style>
        .notif-sukses {
            position: fixed; top: 20px; left: 55%; transform: translateX(-50%);
            background-color: #8ce09e; color: white; border: 3px solid #000;
            border-radius: 15px; padding: 12px 25px; font-weight: 700;
            box-shadow: 4px 4px 0px #000; z-index: 9999; width: fit-content;
        }
        .modal {
            display: none; position: fixed; z-index: 10000; left: 0; top: 0;
            width: 100%; height: 100%; background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background-color: #fff; margin: 15% auto; padding: 20px;
            border-radius: 20px; width: 320px; text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .warning-icon { font-size: 50px; color: #ff5c5c; margin-bottom: 15px; }
        .modal-buttons { display: flex; justify-content: space-around; margin-top: 20px; }
        .btn-modal-batal { background: white; border: 1px solid #ccc; padding: 10px 25px; border-radius: 10px; cursor: pointer; }
        .btn-modal-hapus { background: #ff5c5c; color: white; border: none; padding: 10px 25px; border-radius: 10px; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>

<?php if(isset($_SESSION['sukses'])): ?>
    <div id="notif-box" class="notif-sukses">
        <?= $_SESSION['sukses']; ?>
    </div>
    <?php unset($_SESSION['sukses']); ?>
<?php endif; ?>

<div class="app-wrapper">
    <nav class="sidebar">
        <div class="sidebar-logo"><h2>Sneakers<span>Clean</span></h2></div>
        <ul class="nav-links">
            <li><a href="dashboardOwner.php"><i class="fas fa-home"></i> Beranda</a></li>
            <li class="active"><a href="dataPelanggan.php"><i class="fas fa-users"></i> Data Pelanggan</a></li>
            <li><a href="riwayatPemesanan.php"><i class="fas fa-file-invoice"></i> Riwayat Pemesanan</a></li>
            <li><a href="riwayatTransaksi.php"><i class="fas fa-wallet"></i> Riwayat Transaksi</a></li>
            <li><a href="laporanKeuangan.php"><i class="fas fa-file-alt"></i> Laporan Keuangan</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <h3 class="section-title">Daftar Pelanggan</h3>
        
        <div class="pelanggan-list">
            <?php if (mysqli_num_rows($tampil_pelanggan) > 0): ?>
                <?php while($data = mysqli_fetch_assoc($tampil_pelanggan)): ?>
                    <div class="pelanggan-card">
                        <div class="pelanggan-info">
                            <h4><?= htmlspecialchars($data['nama']) ?></h4>
                            <p><?= htmlspecialchars($data['telepon']) ?></p>
                            <p><?= htmlspecialchars($data['alamat']) ?></p>
                        </div>
                        <div class="action-icons">
                            <a href="editCust.php?nama=<?= urlencode($data['nama']) ?>"><i class="fas fa-edit"></i></a>
                            <i class="fas fa-trash" style="cursor:pointer; color:red;" onclick="confirmDelete('<?= htmlspecialchars($data['nama']) ?>')"></i>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Tidak ada data pelanggan dari pesanan.</p>
            <?php endif; ?>
        </div>

        <div id="deleteModal" class="modal">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="warning-icon"><i class="fas fa-exclamation-triangle"></i></div>
                    <p>Apakah Anda yakin ingin menghapus data <strong id="customerName"></strong>?</p>
                    <div class="modal-buttons">
                        <button class="btn-modal-batal" onclick="closeModal()">Batal</button>
                        <a id="confirmDeleteBtn" href="#" class="btn-modal-hapus">Hapus</a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const notif = document.getElementById('notif-box');
        if (notif) {
            setTimeout(() => {
                notif.style.transition = "opacity 0.5s ease";
                notif.style.opacity = "0";
                setTimeout(() => notif.remove(), 500);
            }, 3000);
        }
    });

    function confirmDelete(nama) {
        document.getElementById('customerName').innerText = nama;
        document.getElementById('confirmDeleteBtn').href = 'prosesDeleteCust.php?nama=' + encodeURIComponent(nama);
        document.getElementById('deleteModal').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }
</script>
</body>
</html>