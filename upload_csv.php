<?php
include "include/config.php";
session_start();

// Jika belum login
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['upload'])) {
    $fileName = $_FILES['file']['name'];
    $fileTmp  = $_FILES['file']['tmp_name'];
    $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Validasi ekstensi file
    if ($fileExt !== 'csv') {
        echo "<script>alert('❌ Hanya file CSV yang diizinkan!'); window.history.back();</script>";
        exit;
    }

    // Buka file CSV
    if (($handle = fopen($fileTmp, "r")) !== FALSE) {
        $row = 0;
        $successCount = 0;
        $failCount = 0;

        // Lewati baris pertama (header)
        fgetcsv($handle, 1000, ",");

        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $row++;

            // Pastikan jumlah kolom sesuai
            if (count($data) < 7) {
                $failCount++;
                continue;
            }

            // Ambil data dari CSV
            $date_id     = trim($data[0]);
            $invoice_id  = trim($data[1]);
            $cust_id     = trim($data[2]);
            $product_id  = trim($data[3]);
            $qty         = floatval($data[4]);
            $unit_price  = floatval($data[5]);
            $total_tax   = floatval($data[6]);

            // Hitung otomatis
            $total_price = $qty * $unit_price;
            $grand_total = $total_price + $total_tax;

            // Cek duplikasi invoice
            $checkQuery = "SELECT COUNT(*) AS count FROM fact_transaction WHERE invoice_id = ?";
            $checkParams = array($invoice_id);
            $checkStmt = sqlsrv_query($conn, $checkQuery, $checkParams);
            $checkRow = sqlsrv_fetch_array($checkStmt, SQLSRV_FETCH_ASSOC);

            if ($checkRow['count'] > 0) {
                $failCount++;
                continue; // Lewati jika invoice sudah ada
            }

            // Simpan ke database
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
                $successCount++;
            } else {
                $failCount++;
            }
        }

        fclose($handle);

        echo "<script>
                alert('✅ Upload selesai! \\nBerhasil: $successCount data \\nGagal: $failCount data');
                window.location.href = 'inputcsv.php';
              </script>";
    } else {
        echo "<script>alert('❌ Gagal membaca file CSV.'); window.history.back();</script>";
    }
}
?>
