<?php
include 'config/db.php';
session_start();
include 'includes/header.php';

$total = 0;
$low = 0;
$res = $conn->query("SELECT SUM(quantity) AS total_qty FROM products");
if($r = $res->fetch_assoc()) $total = $r['total_qty'] ?: 0;
$res2 = $conn->query("SELECT COUNT(*) AS low_count FROM products WHERE quantity < 5");
if($r2 = $res2->fetch_assoc()) $low = $r2['low_count'] ?: 0;
?>
<h1 class="mb-4">Dashboard</h1>
<div class="row">
  <div class="col-md-4">
    <div class="card text-white bg-success mb-3">
      <div class="card-body">
        <h5 class="card-title">Total Stock</h5>
        <p class="card-text display-6"><?php echo $total; ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card text-white bg-danger mb-3">
      <div class="card-body">
        <h5 class="card-title">Low Stock Items</h5>
        <p class="card-text display-6"><?php echo $low; ?></p>
      </div>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>