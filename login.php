<?php
include 'config/db.php';
session_start();
if(isset($_POST['login'])){
  $email = $_POST['email'];
  $pass = $_POST['password'];
  $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
  $stmt->bind_param('s',$email);
  $stmt->execute();
  $res = $stmt->get_result();
  if($row = $res->fetch_assoc()){
    if(password_verify($pass, $row['password'])){
      $_SESSION['user_id'] = $row['id'];
      header('Location: index.php'); exit;
    } else $err='Invalid credentials';
  } else $err='User not found';
}
include 'includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <h3>Login</h3>
    <?php if(!empty($err)) echo '<div class="alert alert-danger">'.$err.'</div>'; ?>
    <form method="post">
      <div class="mb-3"><input class="form-control" required name="email" placeholder="Email"></div>
      <div class="mb-3"><input type="password" class="form-control" required name="password" placeholder="Password"></div>
      <button class="btn btn-primary" name="login">Login</button>
    </form>
  </div>
</div>
<?php include 'includes/footer.php'; ?>