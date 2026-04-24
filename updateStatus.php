<?php
include "koneksi.php";

$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

if ($id == '') {
    header("Location: daftarPesanan.php");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM orders WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Pesanan tidak ditemukan.";
    exit;
}

$kode_display = "ORD-" . str_pad($data['id'], 3, "0", STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pemesanan <?= $kode_display ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/updateStatus.css">
    <style>
        .detail-card {
            padding: 30px;
            max-width: 600px;
            margin: 20px auto;
        }

        .form-group, .section-garansi {
            margin-bottom: 35px; 
        }

        .section-label {
            display: block;
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .payment-box-warning, .payment-box-success {
            display: block;
            padding: 20px;
            border-radius: 15px;
            border: 3px solid #000;
            box-shadow: 5px 5px 0px #000;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .payment-box-warning { background-color: #FFE0B2 !important; }
        .payment-box-success { background-color: #98E2A7 !important; }

        select, input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            border: 3px solid #000;
            border-radius: 12px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        .btn-payment-action, .btn-simpan, .btn-kembali, .btn-batal {
            display: block;
            width: 100%;
            padding: 15px;
            border-radius: 20px;
            border: 3px solid #000;
            font-weight: 700;
            font-size: 16px;
            text-align: center;
            text-decoration: none;
            box-shadow: 5px 5px 0px #000;
            cursor: pointer;
            transition: transform 0.1s, box-shadow 0.1s;
            margin-top: 10px;
        }

        .btn-payment-action:active {
            transform: translate(2px, 2px);
            box-shadow: 2px 2px 0px #000;
        }

        .btn-proses, .btn-simpan { background-color: #2D3269 !important; color: #fff !important; }
        .btn-kembali, .btn-batal { background-color: #BDBDBD !important; color: #fff !important; }
        .btn-approve { background-color: #4CAF50 !important; color: #fff !important; }
    </style>
</head>
<body>

<nav class="sidebar">
    <div class="sidebar-logo"><h2>Sneakers<span>Clean</span></h2></div>
    <ul class="nav-links">
        <li><a href="dashboardStaff.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
        <li class="active"><a href="daftarPesanan.php"><i class="fas fa-list-ul"></i> Daftar Pesanan</a></li>
    </ul>
</nav>

<main class="main-content">
    <div class="detail-card">
        <div class="order-header">
            <h2><?= $kode_display ?></h2>
            <p>Pelanggan: <?= $data['nama'] ?></p>
            <p>Layanan: <?= $data['jenis_layanan'] ?></p>
            <p>Total: Rp. <?= number_format(45000, 0, ',', '.') ?></p>
        </div>

        <form action="prosesUpdateStatus.php" method="POST" class="form-group clearfix">
            <input type="hidden" name="id" value="<?= $id ?>">
            
            <label class="section-label">Update Status Pengerjaan</label>
            <select name="status"> 
                <option value="Waiting" <?= ($data['status'] == 'Waiting') ? 'selected' : '' ?>>Waiting</option>
                <option value="Process" <?= ($data['status'] == 'Process') ? 'selected' : '' ?>>Process</option>
                <option value="Ready" <?= ($data['status'] == 'Ready') ? 'selected' : '' ?>>Ready</option>
                <option value="Done" <?= ($data['status'] == 'Done') ? 'selected' : '' ?>>Done</option>
            </select>
            
            <button type="submit" name="btn_update" class="btn-simpan" style="margin-top: 15px;">Simpan</button>
        </form>

        <form action="prosesSimpanGaransi.php" method="POST" class="form-group">
            <input type="hidden" name="id" value="<?= $id ?>">
            
            <label class="section-label">Catatan & Garansi</label>
            
            <div style="margin-bottom: 10px;">
                <p style="font-size: 13px; font-weight: 600; margin-bottom: 5px;">Catatan Hasil Pengerjaan</p>
                <input type="text" name="catatan" value="<?= htmlspecialchars($data['catatan']) ?>" readonly 
                    style="background-color: #E0E0E0; cursor: not-allowed; border: 2px solid #000; border-radius: 10px; padding: 10px; width: 100%; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <p style="font-size: 13px; font-weight: 600; margin-bottom: 5px;">Proses Garansi</p>
                <input type="text" name="garansi" placeholder="Maksimal H+3 setelah diambil." required
                    style="border: 2px solid #000; border-radius: 10px; padding: 10px; width: 100%; box-sizing: border-box;">
            </div>

            <button type="submit" name="btn_garansi" class="btn-payment-action btn-proses">
                Simpan Catatan & Garansi
            </button>
        </form>

        <div class="form-group" style="margin-top: 30px;">
            <label class="section-label">Pemrosesan Pembayaran</label>
            
            <?php if (trim($data['status']) == 'Done'): ?>
                <div class="payment-box-success">
                    Pesanan <?= $kode_display ?> sudah selesai. Silahkan lanjutkan pembayaran.
                </div>
                <a href="prosesBayar.php?id=<?= $id ?>" class="btn-simpan btn-full" style="background:#2D3269; color:white; padding:12px; border-radius:15px; border:2px solid #000; box-shadow:4px 4px 0px #000;">
                    Proses Pembayaran
                </a>
                <a href="daftarPesanan.php" class="btn-batal btn-full">Batal</a>
            <?php else: ?>
                <div class="payment-box-warning">
                    Status harus "Done" sebelum melanjutkan ke pembayaran
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

</body>
</html>