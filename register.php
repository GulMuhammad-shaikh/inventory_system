<?php
include 'config/db.php';
if(session_status()===PHP_SESSION_NONE) session_start();
if(isset($_POST['register'])){
  $username = $_POST['username'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?,?,?)");
  $stmt->bind_param('sss',$username,$email,$password);
  if($stmt->execute()){
    header('Location: login.php'); exit;
  } else $err='Registration failed: '.$conn->error;
}
include 'includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <h3>Register</h3>
    <?php if(!empty($err)) echo '<div class="alert alert-danger">'.$err.'</div>'; ?>
    <form method="post">
      <div class="mb-3"><input class="form-control" required name="username" placeholder="Username"></div>
      <div class="mb-3"><input class="form-control" required name="email" placeholder="Email"></div>
      <div class="mb-3"><input type="password" class="form-control" required name="password" placeholder="Password"></div>
      <button class="btn btn-success" name="register">Register</button>
    </form>
  </div>
</div>
<?php include 'includes/footer.php'; ?>