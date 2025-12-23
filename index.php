<!DOCTYPE html>
<html lang="en">

<?php
include "include/config.php"; // koneksi SQL Server
ob_start();
session_start();

if (isset($_POST["login"])) {
    $username = $_POST["user"];
    $userpass = $_POST["pass"];

    // Query login untuk SQL Server
    $sql = "SELECT * FROM account WHERE username = '$username' AND password = '$userpass'";
    $stmt = sqlsrv_query($conn, $sql);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if (sqlsrv_fetch($stmt)) {
        // Ambil data user
        $_SESSION['user'] = $username; 
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>alert('Username atau password salah!');</script>";
    }
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Account</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="login-container">
        <img src="image/logo.png">

        <div class="login-card">
            <div class="login-header">
                <h2>Login Account</h2>
                <p>Enter your credentials to access your account</p>
            </div>

            <!-- ✅ Tambahkan method POST -->
            <form class="login-form" id="loginForm" method="POST" action="">
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" id="user" name="user" required>
                        <label for="user">Username</label>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper password-wrapper">
                        <input type="password" id="password" name="pass" required>
                        <label for="password">Password</label>
                    </div>
                </div>

                <button type="submit" class="login-btn" name="login">
                    <span class="btn-text">Login</span>
                </button>
            </form>
        </div>
    </div>
</body>
</html>