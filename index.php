<?php
include 'config.php';
if (!isset($_SESSION['librarian'])) {
  header("Location: login.php");
  exit();
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Library Booking & Return System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">
  <div class="container py-5">
    <h1 class="text-center mb-4">📚 Library Booking & Return System</h1>

    <div class="d-flex justify-content-center gap-4">
      <a href="books.php" class="btn btn-primary btn-lg">Manage Books</a>
      <a href="members.php" class="btn btn-success btn-lg">Manage Members</a>
      <a href="booking.php" class="btn btn-warning btn-lg">Book Borrow</a>
      <a href="return.php" class="btn btn-danger btn-lg">Return Books</a>
    </div>
  </div>
</body>
</html>
