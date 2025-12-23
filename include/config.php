<?php
$serverName = "LAPTOP-54QL7VN6\\SQLEXPRESS"; 
$connectionOptions = [
    "Database" => "GMP",
    "Uid" => "sa",
    "PWD" => "Test123!",
    "CharacterSet" => "UTF-8"
];

$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}
?>
