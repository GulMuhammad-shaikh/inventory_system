<?php
// Simple CSV export (works as "Excel" openable CSV)
include '../config/db.php';
session_start();
if(!isset($_SESSION['user_id'])) header('Location: /login.php');

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=products_export.csv');

$output = fopen('php://output', 'w');
fputcsv($output, array('ID','Name','Category','Quantity','Price','Created At'));

$res = $conn->query("SELECT * FROM products");
while($row = $res->fetch_assoc()){
  fputcsv($output, $row);
}
fclose($output);
exit;
?>