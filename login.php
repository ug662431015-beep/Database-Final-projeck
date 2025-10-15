<?php
include '../config.php'; // config.php มี session_start() อยู่แล้ว

if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $password = md5($_POST['password']);

  $result = $conn->query("SELECT * FROM Member WHERE Email='$email' AND Password='$password'");
  if ($result->num_rows > 0) {
    $_SESSION['user'] = $result->fetch_assoc();
    header("Location: index.php");
    exit();
  } else {
    $error = "❌ Invalid Email or Password";
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>User Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
  <div class="card shadow p-4" style="width: 400px;">
    <h3 class="text-center mb-3">🔓 User Login</h3>
    <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="post">
      <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
      <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
      <button name="login" class="btn btn-primary w-100">Login</button>
      <p class="text-center mt-3">No account? <a href="register.php">Register</a></p>
    </form>
  </div>
</body>
</html>

</html>
