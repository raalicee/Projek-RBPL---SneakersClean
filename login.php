<?php
session_start();
include "koneksi.php";

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($query);

    if($user){

        if(password_verify($password, $user['password'])){

            $_SESSION['user'] = $user['name'];
            header("Location: dashboardCust.php");
            exit;

        }else{
            $error = "Password salah";
        }

    }else{
        $error = "Email tidak ditemukan";
    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <div class="card">

        <img src="image/logo.png" class="logo">

        <h2>Login</h2>

        <?php if($error != ""){ ?>
            <p style="color:red;"><?php echo $error; ?></p>
        <?php } ?>

        <form method="POST">

            <div class="input-group">
                <span class="icon">👤</span>
                <input type="email" name="email" placeholder="Email address" required>
            </div>

            <div class="input-group">
                <span class="icon">🔒</span>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit" class="btn">
                Sign in →
            </button>

        </form>

        <p class="bottom-text">
            You are new? <a href="signup.php">Create new</a>
        </p>

    </div>

</div>

</body>
</html>
