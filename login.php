<?php
include 'config.php';

if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $password = md5($_POST['password']); // เข้ารหัสรหัสผ่าน

  // ใช้ Email ให้ตรงกับฐานข้อมูล
  $sql = "SELECT * FROM Librarian WHERE Email='$email' AND Password='$password'";
  $result = $conn->query($sql);

  if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();

    $_SESSION['librarian'] = $row['Name'];

    // ✅ ส่งผู้ใช้ไปหน้า index.php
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
  <title>Login - Library System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex align-items-center justify-content-center vh-100 bg-light">

  <div class="card shadow p-4" style="width: 400px;">
    <h3 class="text-center mb-3">🔐 Librarian Login</h3>

    <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="post">
      <div class="mb-3">
        <label>Email:</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Password:</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <button name="login" class="btn btn-primary w-100">Login</button>
    </form>
  </div>

</body>
</html>

