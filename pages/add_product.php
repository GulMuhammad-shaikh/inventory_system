<?php
include '../config/db.php';
session_start();
if(!isset($_SESSION['user_id'])) header('Location: /login.php');
include '../includes/header.php';
if(isset($_POST['add'])){
  $name=$_POST['name']; $category=$_POST['category'];
  $quantity=(int)$_POST['quantity']; $price=(float)$_POST['price'];
  $stmt=$conn->prepare("INSERT INTO products (name,category,quantity,price) VALUES (?,?,?,?)");
  $stmt->bind_param('ssid',$name,$category,$quantity,$price);
  if($stmt->execute()) $msg='Product added successfully';
  else $err='Error: '.$conn->error;
}
?>
<h3>Add Product</h3>
<?php if(!empty($msg)) echo '<div class="alert alert-success">'.$msg.'</div>'; if(!empty($err)) echo '<div class="alert alert-danger">'.$err.'</div>'; ?>
<form method="post">
  <div class="mb-3"><input class="form-control" name="name" placeholder="Product Name" required></div>
  <div class="mb-3"><input class="form-control" name="category" placeholder="Category"></div>
  <div class="mb-3"><input type="number" class="form-control" name="quantity" placeholder="Quantity" required></div>
  <div class="mb-3"><input class="form-control" name="price" placeholder="Price" required></div>
  <button class="btn btn-primary" name="add">Add Product</button>
</form>
<?php include '../includes/footer.php'; ?>