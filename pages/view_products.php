<?php
include '../config/db.php';
session_start();
if(!isset($_SESSION['user_id'])) header('Location: /login.php');
include '../includes/header.php';
$search = '';
if(isset($_GET['s'])) $search = $conn->real_escape_string($_GET['s']);
$query = "SELECT * FROM products";
if($search!=='') $query .= " WHERE name LIKE '%$search%' OR category LIKE '%$search%'";
$res = $conn->query($query);
?>
<h3>Products</h3>
<form class="row g-2 mb-3" method="get">
  <div class="col-auto"><input class="form-control" name="s" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>"></div>
  <div class="col-auto"><button class="btn btn-outline-secondary">Search</button></div>
</form>
<table class="table table-striped">
  <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Quantity</th><th>Price</th><th>Actions</th></tr></thead>
  <tbody>
<?php while($row=$res->fetch_assoc()): ?>
  <tr <?php if($row['quantity']<5) echo 'class="table-danger"'; ?>>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo htmlspecialchars($row['name']); ?></td>
    <td><?php echo htmlspecialchars($row['category']); ?></td>
    <td><?php echo $row['quantity']; ?></td>
    <td><?php echo $row['price']; ?></td>
    <td>
      <a class="btn btn-sm btn-info" href="/pages/edit_product.php?id=<?php echo $row['id']; ?>">Edit</a>
      <a class="btn btn-sm btn-danger" href="/pages/delete_product.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
  </tr>
<?php endwhile; ?>
  </tbody>
</table>
<?php include '../includes/footer.php'; ?>