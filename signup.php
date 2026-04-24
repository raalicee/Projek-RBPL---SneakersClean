<?php
include "koneksi.php";

$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // cek email sudah ada atau belum
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($cek) > 0){

        $message = "Email sudah digunakan";

    }else{

        // enkripsi password
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // simpan ke database
        mysqli_query($conn, "INSERT INTO users (name,email,password)
        VALUES ('$name','$email','$hash')");

        $message = "Register berhasil! Silakan login";

        // redirect ke login setelah 2 detik
        header("refresh:2;url=login.php");

    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sign Up</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <div class="card">

        <img src="image/logo.png" class="logo">

        <h2>Sign up</h2>

        <?php if($message != ""){ ?>
            <p style="color:green;"><?php echo $message; ?></p>
        <?php } ?>

        <form method="POST">

            <div class="input-group">
                <span class="icon">👤</span>
                <input type="text" name="name" placeholder="Full Name" required>
            </div>

            <div class="input-group">
                <span class="icon">✉️</span>
                <input type="email" name="email" placeholder="Email address" required>
            </div>

            <div class="input-group">
                <span class="icon">🔒</span>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit" class="btn">
                Sign up
            </button>

        </form>

        <p class="bottom-text">
            Already have account? <a href="login.php">Go here</a>
        </p>

    </div>

</div>

</body>
</html>