<?php
include '../config.php';

if (isset($_POST['register'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = md5($_POST['password']);

  // ตรวจสอบว่าอีเมลซ้ำหรือไม่
  $check = $conn->query("SELECT * FROM Member WHERE Email='$email'");
  if ($check->num_rows > 0) {
    echo "<div class='alert alert-danger text-center'>❌ This email is already registered!</div>";
  } else {
    // เพิ่มข้อมูลผู้ใช้ใหม่
    $sql = "INSERT INTO Member (Name, Email, Password) VALUES ('$name','$email','$password')";
    if ($conn->query($sql)) {
      // ✅ สมัครเสร็จแล้วให้พาไปหน้า login.php ทันที
      header("Location: login.php");
      exit();
    } else {
      echo "<div class='alert alert-danger text-center'>❌ Registration failed! Please try again.</div>";
    }
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>User Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
  <div class="card shadow p-4" style="width: 400px;">
    <h3 class="text-center mb-3">🧑‍💻 User Register</h3>

    <form method="post">
      <input type="text" name="name" class="form-control mb-2" placeholder="Full Name" required>
      <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
      <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
      <button name="register" class="btn btn-success w-100">Register</button>
    </form>

    <p class="text-center mt-3">
      Already have an account? <a href="login.php">Login here</a>
    </p>
  </div>
</body>
</html>
