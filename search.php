<?php
include "include/config.php";
session_start();

// Cek login
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

//Ambil filter dari form
$invoice_id  = isset($_GET['invoice_id']) ? trim($_GET['invoice_id']) : '';
$customer_id = isset($_GET['customer_id']) ? trim($_GET['customer_id']) : '';
$product_id  = isset($_GET['product_id']) ? trim($_GET['product_id']) : '';
$date_start  = isset($_GET['date_start']) ? $_GET['date_start'] : '';
$date_end    = isset($_GET['date_end']) ? $_GET['date_end'] : '';
$page        = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;

// Variabel pagination
$limit  = 20;
$offset = ($page - 1) * $limit;

// Flag apakah user sudah menekan tombol "Cari"
$is_search = isset($_GET['search']);

// --- Query hanya dijalankan jika user menekan tombol "Cari" ---
$totalRow   = 0;
$totalPages = 0;
$dataStmt   = null;

if ($is_search) {
    $queryBase = "FROM fact_transaction f 
                  JOIN dim_customer c ON f.cust_id = c.cust_id 
                  JOIN dim_product p ON f.product_id = p.product_id 
                  WHERE 1=1";
    $params    = [];

    // Filter invoice
    if (!empty($invoice_id)) {
        $queryBase .= " AND f.invoice_id LIKE ?";
        $params[]   = "%$invoice_id%";
    }

    // Filter customer
    if (!empty($customer_id)) {
        $queryBase .= " AND f.cust_id = ?";
        $params[]   = $customer_id;
    }

    // Filter produk
    if (!empty($product_id)) {
        $queryBase .= " AND f.product_id = ?";
        $params[]   = $product_id;
    }

    // Filter tanggal
    if (!empty($date_start) && !empty($date_end)) {
        $queryBase .= " AND f.date_id BETWEEN ? AND ?";
        $params[]   = $date_start;
        $params[]   = $date_end;
    } elseif (!empty($date_start)) {
        $queryBase .= " AND f.date_id >= ?";
        $params[]   = $date_start;
    } elseif (!empty($date_end)) {
        $queryBase .= " AND f.date_id <= ?";
        $params[]   = $date_end;
    }

    // Hitung total data
    $countQuery = "SELECT COUNT(*) AS total $queryBase";
    $countStmt  = sqlsrv_query($conn, $countQuery, $params);

    if ($countStmt && $countData = sqlsrv_fetch_array($countStmt, SQLSRV_FETCH_ASSOC)) {
        $totalRow = $countData['total'];
    }

    $totalPages = ceil($totalRow / $limit);

    // Query data
    $dataQuery  = "SELECT f.date_id, f.invoice_id, c.cust_name, p.product_desc, f.qty, f.unit_price, 
                          f.total_price, f.total_tax, f.grand_total 
                   $queryBase 
                   ORDER BY f.date_id DESC 
                   OFFSET ? ROWS FETCH NEXT ? ROWS ONLY";
    $dataParams = array_merge($params, [$offset, $limit]);
    $dataStmt   = sqlsrv_query($conn, $dataQuery, $dataParams);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Search Data</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="input.css">
    <link rel="stylesheet" href="search.css">
</head>
<body>
    <div class="sidebar">
        <h2 class="logo">
            <img src="image/logo.png" width=180px>
        </h2>
        <ul class="nav">
            <li><a href="dashboard.php">🏠 Dashboard</a></li>
            <li><a href="search.php" class="active">🔍 Search Data</a></li>
            <li><a href="input.php">📦 Input</a></li>
            <li><a href="inputcsv.php">📊 Input CSV</a></li>
        </ul>
        <ul class="nav2">
            <li><a href="logout.php">🔑 Log Out</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="search-card">
            <h3>🔍 Cari Data Transaksi</h3>

            <form method="GET" class="filter-form">
                <input
                    type="text"
                    name="invoice_id"
                    placeholder="Cari Invoice ID"
                    value="<?= htmlspecialchars($invoice_id); ?>"
                >

                <select name="customer_id">
                    <option value="">-- Semua Customer --</option>
                    <?php
                    $custQuery  = "SELECT cust_id, cust_name FROM dim_customer";
                    $custResult = sqlsrv_query($conn, $custQuery);

                    while ($row = sqlsrv_fetch_array($custResult, SQLSRV_FETCH_ASSOC)) {
                        $selected = ($customer_id == $row['cust_id']) ? "selected" : "";
                        echo "<option value='".$row['cust_id']."' $selected>".$row['cust_name']."</option>";
                    }
                    ?>
                </select>

                <select name="product_id">
                    <option value="">-- Semua Produk --</option>
                    <?php
                    $prodQuery  = "SELECT product_id, product_desc FROM dim_product";
                    $prodResult = sqlsrv_query($conn, $prodQuery);

                    while ($row = sqlsrv_fetch_array($prodResult, SQLSRV_FETCH_ASSOC)) {
                        $selected = ($product_id == $row['product_id']) ? "selected" : "";
                        echo "<option value='".$row['product_id']."' $selected>".$row['product_desc']."</option>";
                    }
                    ?>
                </select>

                <input
                    type="date"
                    name="date_start"
                    value="<?= htmlspecialchars($date_start); ?>"
                >
                <input
                    type="date"
                    name="date_end"
                    value="<?= htmlspecialchars($date_end); ?>"
                >

                <button type="submit" name="search" value="1">🔎 Cari</button>
            </form>

            <!-- TABEL HASIL -->
            <?php if ($is_search): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Invoice ID</th>
                            <th>Customer</th>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Harga Satuan</th>
                            <th>Total Harga</th>
                            <th>Pajak</th>
                            <th>Grand Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($dataStmt && sqlsrv_has_rows($dataStmt)) {
                            while ($row = sqlsrv_fetch_array($dataStmt, SQLSRV_FETCH_ASSOC)) {
                                echo "<tr>
                                    <td>".$row['date_id']->format('Y-m-d')."</td>
                                    <td>".$row['invoice_id']."</td>
                                    <td>".$row['cust_name']."</td>
                                    <td>".$row['product_desc']."</td>
                                    <td>".$row['qty']."</td>
                                    <td>Rp ".number_format($row['unit_price'], 0, ',', '.')."</td>
                                    <td>Rp ".number_format($row['total_price'], 0, ',', '.')."</td>
                                    <td>Rp ".number_format($row['total_tax'], 0, ',', '.')."</td>
                                    <td><b>Rp ".number_format($row['grand_total'], 0, ',', '.')."</b></td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='9' class='no-data'>Tidak ada data ditemukan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>

                <!-- PAGINATION -->
                <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php
                        for ($i = 1; $i <= $totalPages; $i++) {
                            $link = "?search=1&page=$i";

                            if ($invoice_id) {
                                $link .= "&invoice_id=".urlencode($invoice_id);
                            }
                            if ($customer_id) {
                                $link .= "&customer_id=".urlencode($customer_id);
                            }
                            if ($product_id) {
                                $link .= "&product_id=".urlencode($product_id);
                            }
                            if ($date_start) {
                                $link .= "&date_start=$date_start";
                            }
                            if ($date_end) {
                                $link .= "&date_end=$date_end";
                            }

                            $active = ($i == $page) ? "class='active'" : "";
                            echo "<a href='$link' $active>$i</a>";
                        }
                        ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
