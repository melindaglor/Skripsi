<?php
include "include/config.php";
session_start();

// Cek login
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// Proses jika tombol submit ditekan
if (isset($_POST['submit'])) {

    // --- Ambil data dari form ---
    $date_id    = !empty($_POST['date_id']) ? $_POST['date_id'] : date('Y-m-d');
    $invoice_id  = $_POST['invoice_id'];
    $cust_id     = $_POST['customer_id'];  
    $product_id  = $_POST['product_id'];  
    $qty         = $_POST['qty'];
    $unit_price  = $_POST['unit_price'];
    $total_tax   = $_POST['total_tax'];

    // --- Hitung otomatis ---
    $total_price = $unit_price * $qty;
    $grand_total = $total_price + $total_tax;

    // --- Query insert ke fact_transaction ---
    $query = "INSERT INTO fact_transaction 
              (date_id, invoice_id, cust_id, product_id, qty, unit_price, total_price, total_tax, grand_total) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $params = array(
        $date_id,
        $invoice_id,
        $cust_id,
        $product_id,
        $qty,
        $unit_price,
        $total_price,
        $total_tax,
        $grand_total
    );

    $stmt = sqlsrv_query($conn, $query, $params);

    if ($stmt) {
        $message = "✅ Data transaksi berhasil disimpan!";
    } else {
        $message = "❌ Gagal menyimpan data. Error: " . print_r(sqlsrv_errors(), true);
    }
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
      <li><a href="input.php" class="active">📦 Input</a></li>
      <li><a href="inputcsv.php">📊 Input CSV</a></li>
    </ul>

    <ul class="nav2">
      <li><a href="logout.php">🔑 Log Out</a></li>
    </ul>
  </div>

  <div class="main-content">
    <div class="card">
        <h3>Input Data Transaksi</h3>
        <form method="POST" action="">
            <label>Tanggal Transaksi</label>
            <input type="date" name="date_id" id="date_id" value="<?= date('Y-m-d'); ?>">

            <label for="invoice_id">Invoice ID</label>
            <input type="text" id="invoice_id" name="invoice_id" placeholder="Masukkan ID invoice" required>

            <label for="cust_id">Nama Customer</label>
            <select name="customer_id" required>
                <option value="">-- Pilih Customer --</option>
                <?php
                $custQuery = "SELECT cust_ID, cust_name FROM dim_customer";
                $custResult = sqlsrv_query($conn, $custQuery);
                while ($row = sqlsrv_fetch_array($custResult, SQLSRV_FETCH_ASSOC)) {
                    echo "<option value='".$row['cust_ID']."'>".$row['cust_name']."</option>";
                }
                ?>
            </select>

            <label for="product_id">Nama Produk</label>
            <select name="product_id" required>
                <option value="">-- Pilih Produk --</option>
                <?php
                $prodQuery = "SELECT product_ID, product_desc FROM dim_product";
                $prodResult = sqlsrv_query($conn, $prodQuery);
                while ($row = sqlsrv_fetch_array($prodResult, SQLSRV_FETCH_ASSOC)) {
                    echo "<option value='".$row['product_ID']."'>".$row['product_desc']."</option>";
                }
                ?>
            </select>
                        
            <label for="qty">Quantity</label>
            <input type="number" id="qty" name="qty" placeholder="Masukkan jumlah" required>
            
            <label for="unit_price">Harga Satuan (Rp)</label>
            <input type="number" id="unit_price" name="unit_price" placeholder="Masukkan harga satuan" required>
            
            <label for="price">Harga Total (Rp)</label>
            <input type="number" id="total_price" name="total_price" class="readonly" readonly>

            <label for="total_tax">Total Pajak (Rp)</label>
            <input type="number" id="total_tax" name="total_tax" placeholder="Masukkan harga pajak" required>

            <label for="tax">Grand Total (Rp)</label>
            <input type="number" id="grand_total" name="grand_total" class="readonly" readonly>

            <div class="form-buttons">
                <button type="submit" name="submit">💾 Simpan Data</button>
            </div>
        </form>
    </div>


    <?php if(isset($message)) echo "<p style='margin-top:20px;color:green;'>$message</p>"; ?>

  </div>

<script>
    // Fungsi hitung otomatis
    const qtyInput = document.getElementById("qty");
    const unitInput = document.getElementById("unit_price");
    const taxInput = document.getElementById("total_tax");
    const totalInput = document.getElementById("total_price");
    const grandInput = document.getElementById("grand_total");

    function hitungTotal() {
      const qty = parseFloat(qtyInput.value) || 0;
      const harga = parseFloat(unitInput.value) || 0;
      const pajak = parseFloat(taxInput.value) || 0;

      const total = qty * harga;
      const grand = total + pajak;

      totalInput.value = total.toFixed(2);
      grandInput.value = grand.toFixed(2);
    }

    // Jalankan fungsi setiap kali ada perubahan
    qtyInput.addEventListener("input", hitungTotal);
    unitInput.addEventListener("input", hitungTotal);
    taxInput.addEventListener("input", hitungTotal);
</script>

</body>
</html>

