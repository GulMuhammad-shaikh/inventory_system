<?php
// PDF export placeholder using FPDF library.
// To enable PDF export: download FPDF (http://www.fpdf.org) and place fpdf.php into this reports/ folder.
// Then uncomment the code below.
include '../config/db.php';
session_start();
if(!isset($_SESSION['user_id'])) header('Location: /login.php');

$fpdf_path = __DIR__ . '/fpdf.php';
if(!file_exists($fpdf_path)){
  echo '<div class="alert alert-warning">FPDF not found in reports/. Please download from <a href="http://www.fpdf.org" target="_blank">fpdf.org</a> and place fpdf.php into the <strong>reports/</strong> folder.</div>';
  exit;
}

// Example usage (uncomment after placing fpdf.php):
/*
require_once 'fpdf.php';
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'Product List',0,1);
$res = $conn->query("SELECT * FROM products");
$pdf->SetFont('Arial','',10);
while($row = $res->fetch_assoc()){
  $line = $row['id'].' - '.$row['name'].' (Qty: '.$row['quantity'].') - Price: '.$row['price'];
  $pdf->MultiCell(0,7,$line);
}
$pdf->Output('D','products.pdf');
*/
?>