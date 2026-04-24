<?php
include "koneksi.php";

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM orders WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) { echo "Pesanan tidak ditemukan."; exit; }

$kode_display = "ORD-" . str_pad($data['id'], 3, "0", STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Garansi #<?= $kode_display ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/formGaransi.css">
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
    <div class="form-card">
        <h2 class="form-title">Form Pengajuan Garansi</h2>
        <p class="form-subtitle">Garansi Pesanan #<?= $kode_display ?></p>

        <form id="garansiForm" onsubmit="handleFormSubmit(event)">
            <input type="hidden" name="id_order" value="<?= $data['id'] ?>">

            <div class="form-group">
            <label>Deskripsi Masalah</label>
            <textarea name="deskripsi" placeholder="Contoh: noda di bagian samping sepatu tidak hilang" required></textarea>
            </div>

            <div class="form-group">
                <label>Upload foto bukti</label>
                <input type="file" name="foto_bukti" accept="image/*" required>
            </div>

            <button type="submit" id="submitBtn" class="btn-submit">Kirim Form Garansi</button>
            <a href="detailOrder.php?id=<?= $id ?>" id="cancelBtn" class="btn-cancel">Batal</a>

            <div id="statusMessage" style="text-align: center; margin-top: 15px; font-size: 12px; font-weight: 600;"></div>
        </form>
    </div>
</main>

<script>
function handleFormSubmit(event) {
    event.preventDefault(); 

    const form = document.getElementById('garansiForm');
    const formData = new FormData(form); 
    const submitBtn = document.getElementById('submitBtn');
    const statusMsg = document.getElementById('statusMessage');

    submitBtn.style.backgroundColor = '#A0A0A0'; 
    submitBtn.innerText = 'Mengirim...';
    statusMsg.innerText = 'Sistem memeriksa kelayakan garansi';

    fetch('prosesGaransi.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
    if(data.trim() === "success") { 
        setTimeout(() => {
            statusMsg.style.color = '#2E7D32';
            statusMsg.innerText = 'Permintaan Garansi "Berhasil"';
            setTimeout(() => {
                window.location.href = 'detailOrder.php?id=' + formData.get('id_order');
            }, 1500);
        }, 1000);
    } else {
        alert("Pesan Error Server: " + data);
    }
});
}
</script>

</body>
</html>