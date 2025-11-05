<?php
include '../config/db.php';
session_start();
if(!isset($_SESSION['user_id'])) header('Location: /login.php');
$id = (int)$_GET['id'];
$res = $conn->query("SELECT * FROM products WHERE id=$id");
if(!$res->num_rows) { header('Location: view_products.php'); exit; }
$row = $res->fetch_assoc();
if(isset($_POST['update'])){
  $name=$_POST['name']; $category=$_POST['category'];
  $quantity=(int)$_POST['quantity']; $price=(float)$_POST['price'];
  $stmt=$conn->prepare("UPDATE products SET name=?, category=?, quantity=?, price=? WHERE id=?");
  $stmt->bind_param('ssid i',$name,$category,$quantity,$price,$id);
  // fix: bind types correct below
  $stmt = $conn->prepare("UPDATE products SET name=?, category=?, quantity=?, price=? WHERE id=?");
  $stmt->bind_param('ssidi',$name,$category,$quantity,$price,$id);
  if($stmt->execute()) $msg='Updated successfully';
  else $err='Error: '.$conn->error;
  // reload row
  $res = $conn->query("SELECT * FROM products WHERE id=$id"); $row = $res->fetch_assoc();
}
include '../includes/header.php';
?>
<h3>Edit Product</h3>
<?php if(!empty($msg)) echo '<div class="alert alert-success">'.$msg.'</div>'; if(!empty($err)) echo '<div class="alert alert-danger">'.$err.'</div>'; ?>
<form method="post">
  <div class="mb-3"><input class="form-control" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required></div>
  <div class="mb-3"><input class="form-control" name="category" value="<?php echo htmlspecialchars($row['category']); ?>"></div>
  <div class="mb-3"><input type="number" class="form-control" name="quantity" value="<?php echo $row['quantity']; ?>" required></div>
  <div class="mb-3"><input class="form-control" name="price" value="<?php echo $row['price']; ?>" required></div>
  <button class="btn btn-primary" name="update">Update Product</button>
</form>
<?php include '../includes/footer.php'; ?>