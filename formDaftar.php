<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Layanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/formDaftar.css">
</head>
<body>

    <nav class="sidebar">
        <div class="sidebar-logo">
            <h2>Sneakers<span>Clean</span></h2>
        </div>
        <ul class="nav-links">
            <li><a href="dashboardCust.php"><i class="fas fa-home"></i> Beranda</a></li>
            <li class="active"><a href="formDaftar.php"><i class="fas fa-plus-circle"></i> Daftar Layanan</a></li>
            <li><a href="riwayatOrder.php"><i class="fas fa-history"></i> Riwayat</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <div class="form-container">
            <h2>Form Pendaftaran</h2>

            <form action="prosesDaftar.php" method="POST" class="form-grid">
                
                <div class="section-title">Data Kontak</div>
                
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Masukkan Nama Anda" required>
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="telepon" placeholder="Contoh: 089XXXX" required>
                </div>

                <div class="form-group full-width">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" placeholder="Contoh: Jl. Rajawali"></textarea>
                </div>

                <div class="section-title">Data Sepatu & Layanan</div>

                <div class="form-group">
                    <label>Jenis Sepatu</label>
                    <select name="jenis_sepatu" required>
                        <option value="">Pilih Jenis Sepatu</option>
                        <option value="Sneakers">Sneakers</option>
                        <option value="Running">Running</option>
                        <option value="Leather">Leather</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jenis Layanan</label>
                    <select name="jenis_layanan" required>
                        <option value="">Pilih Jenis Layanan</option>
                        <option value="Deep Clean">Deep Clean (Rp. 35.000)</option>
                        <option value="Unyellowing">Unyellowing (Rp. 45.000)</option>
                        <option value="Whitening">Whitening (Rp. 40.000)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Metode Pembayaran</label>
                    <select name="metode" required>
                        <option value="">Pilih Metode Pembayaran</option>
                        <option value="Cash">Cash</option>
                        <option value="QRIS">QRIS</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Catatan (Opsional)</label>
                    <input type="text" name="catatan" placeholder="Contoh: Noda kopi di tali">
                </div>

                <button type="submit" class="btn-submit">Kirim Pesanan</button>

            </form>
        </div>
    </main>

</body>
</html>