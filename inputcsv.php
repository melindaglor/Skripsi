<?php
include "include/config.php";
session_start();

// Jika belum login
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Input Data</title>
  <link rel="stylesheet" href="dashboard.css">
  <link rel="stylesheet" href="input.css">
</head>
<body>
  <div class="sidebar">
    <h2 class="logo"><img src="image/logo.png" width=180px></h2>
    <ul class="nav">
      <li><a href="dashboard.php">🏠 Dashboard</a></li>
      <li><a href="search.php">🔍 Search Data</a></li>
      <li><a href="input.php">📦 Input</a></li>
      <li><a href="inputcsv.php" class="active">📊 Input CSV</a></li>
    </ul>

    <ul class="nav2">
      <li><a href="logout.php">🔑 Log Out</a></li>
    </ul>
  </div>

  <div class="main-content">

    <div class="card2">
      <h3>📂 Upload File Otomatis (CSV)</h3>

        <p style="margin-bottom: 10px; margin-top: 20px;">
            💾 <a href="template_csv.php" style="color: #4e73df; font-weight: 600; text-decoration: none;">
            Download Template CSV
            </a>
        </p>

      <form action="upload_csv.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="file" accept=".csv" required>
        <button type="submit" name="upload">Upload</button>
      </form>
    </div>
  </div>

</body>
</html>

