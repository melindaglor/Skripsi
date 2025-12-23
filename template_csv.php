<?php
// Tentukan nama file untuk diunduh
$filename = "template_fact_transaction.csv";

// Header HTTP agar browser langsung download file
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// Buka output stream
$output = fopen('php://output', 'w');

// Tulis header kolom (sesuai urutan field tabel)
fputcsv($output, array(
  'date_id',
  'invoice_id',
  'cust_id',
  'product_id',
  'qty',
  'unit_price',
  'total_tax'
));

// Tulis contoh data (optional, bisa hapus kalau mau kosong)
fputcsv($output, array('2025-10-30', 'INV001', 'C001', 'P001', '10', '15000', '1500'));
fputcsv($output, array('2025-10-31', 'INV002', 'C002', 'P003', '5', '20000', '1000'));

// Tutup stream
fclose($output);
exit();
?>
