<!DOCTYPE html>
<html lang="id">

<?php
include "include/config.php"; 
session_start();

// jika belum login, alihkan ke halaman login
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="dashboard.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
  <div class="sidebar">
    <h2 class="logo"><img src="image/logo.png" width= 180px;></h2>
    <ul class="nav">
      <li><a href="dashboard.php" class="active">🏠 Dashboard</a></li>
      <li><a href="search.php">🔍 Search Data</a></li>
      <li><a href="input.php">📦 Input</a></li>
      <li><a href="inputcsv.php">📊 Input CSV</a></li>
    </ul>

    <ul class="nav2">
      <li><a href="logout.php">🔑 Log Out</a></li>
    </ul>
    
  </div>

  <div class="main-content">
    <header>
      <h1>Sales Dashboard</h1>
      <div class="profile">
        <img src="image/icon.png" width=50px alt="User">
        <span><?php echo $_SESSION['user']; ?></span>
      </div>
    </header>

    <div class="card2">
      <iframe title="Skripsi_GMP" width="1140" height="541.25" src="https://app.powerbi.com/reportEmbed?reportId=2de47700-0b58-4f97-8f55-1a80e4a2275f&autoAuth=true&embeddedDemo=true" frameborder="0" allowFullScreen="true"></iframe>
  </div>
</body>
</html>
