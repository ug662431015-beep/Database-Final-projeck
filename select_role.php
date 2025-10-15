<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Library System - Select Role</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #b3e5fc, #e1bee7);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .card {
      width: 400px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .btn {
      font-size: 1.2em;
      padding: 10px;
      border-radius: 10px;
    }
  </style>
</head>

<body>
  <div class="card text-center p-4">
    <h2 class="mb-4">📚 Library Booking & Return System</h2>
    <p class="mb-4">Please choose your role to continue:</p>

    <div class="d-grid gap-3">
      <a href="user/login.php" class="btn btn-primary">🧑‍🎓 Member Login</a>
      <a href="librarian/login.php" class="btn btn-success">👩‍💼 Admin Login</a>
    </div>

    <hr class="my-4">
    <p class="text-muted small">© <?= date("Y") ?> Library System | Developed by Your Name</p>
  </div>
</body>
</html>
