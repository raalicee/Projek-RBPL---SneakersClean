<?php
include "koneksi.php";

$nama_lama = $_GET['nama'];

$query = "SELECT nama, telepon, alamat FROM orders WHERE nama = '$nama_lama' LIMIT 1";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pelanggan - SneakersClean</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            background-color: #fdf2f2; 
            font-family: 'Poppins', sans-serif; 
            display: flex; justify-content: center; align-items: center; min-height: 100vh; 
        }

        .form-box {
            background: white; border: 4px solid #000; border-radius: 30px;
            padding: 40px 30px; box-shadow: 10px 10px 0px #000;
            width: 100%; max-width: 450px;
        }

        .form-header h3 { text-align: center; font-size: 24px; font-weight: 800; margin-bottom: 30px; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 700; font-size: 15px; margin-bottom: 8px; }
        .form-group input {
            width: 100%; padding: 15px; border: 2px solid #000; border-radius: 12px;
            font-family: 'Poppins', sans-serif; font-weight: 600; outline: none;
        }

        .btn-group { display: flex; flex-direction: column; gap: 15px; margin-top: 30px; }

        .btn-simpan {
            background-color: #2D3269; color: white; border: 3px solid #000;
            padding: 16px; border-radius: 20px; font-weight: 800; cursor: pointer;
            box-shadow: 5px 5px 0px #000;
        }

        .btn-batal {
            background-color: #BDBDBD; color: white; border: 3px solid #000;
            padding: 16px; border-radius: 20px; font-weight: 800; text-align: center;
            text-decoration: none; box-shadow: 5px 5px 0px #000;
        }
    </style>
</head>
<body>

    <div class="form-box">
        <div class="form-header">
            <h3>Edit Data Pelanggan</h3>
        </div>

        <form action="prosesEditCust.php" method="POST">
            <input type="hidden" name="nama_lama" value="<?= $nama_lama ?>">

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_baru" value="<?= htmlspecialchars($data['nama']) ?>" required>
            </div>

            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="telepon" value="<?= htmlspecialchars($data['telepon']) ?>" required>
            </div>

            <div class="form-group">
                <label>Alamat Lengkap</label>
                <input type="text" name="alamat" value="<?= htmlspecialchars($data['alamat']) ?>" required>
            </div>
            
            <div class="btn-group">
                <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                <a href="dataCust.php" class="btn-batal">Batal</a>
            </div>
        </form>
    </div>

</body>
</html>