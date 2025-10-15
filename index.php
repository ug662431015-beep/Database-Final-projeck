<?php
include '../config.php';
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit();
}

$user = $_SESSION['user'];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>User Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-5 bg-light">
  <div class="container">

    <!-- ส่วนหัว -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>📚 Welcome, <?= htmlspecialchars($user['Name']) ?></h2>
      <a href="logout.php" class="btn btn-outline-danger">Logout</a>
    </div>

    <h4>Available Books</h4>

    <!-- 🧩 ฟอร์มเลือกหนังสือหลายเล่ม -->
    <form method="post">
      <table class="table table-striped align-middle">
        <thead class="table-secondary">
          <tr>
            <th width="5%"></th>
            <th>Title</th>
            <th>Author</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $result = $conn->query("SELECT * FROM Book WHERE Status='Available'");
          if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td><input type='checkbox' name='bookIDs[]' value='{$row['BookID']}'></td>
                      <td>{$row['Title']}</td>
                      <td>{$row['Author']}</td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='3' class='text-center text-muted'>No books available right now.</td></tr>";
          }
          ?>
        </tbody>
      </table>

      <button name="borrowMultiple" class="btn btn-warning mt-2">📦 Borrow Selected Books</button>
    </form>

    <?php
    // ✅ เมื่อกด Borrow หลายเล่ม
    if (isset($_POST['borrowMultiple'])) {
      if (!empty($_POST['bookIDs'])) {
        $member = $user['MemberID'];
        $date = date('Y-m-d');
        $due = date('Y-m-d', strtotime('+14 days'));

        foreach ($_POST['bookIDs'] as $bookID) {
          // เพิ่มในตาราง Booking
          $conn->query("INSERT INTO Booking (MemberID, BookID, BookingDate, DueDate, Status)
                        VALUES ('$member','$bookID','$date','$due','Borrowed')");

          // อัปเดตสถานะหนังสือ
          $conn->query("UPDATE Book SET Status='Borrowed' WHERE BookID='$bookID'");
        }

        echo "<div class='alert alert-success mt-3'>✅ Selected books borrowed successfully!</div>";
      } else {
        echo "<div class='alert alert-warning mt-3'>⚠️ Please select at least one book to borrow.</div>";
      }
    }
    ?>

    <a href="mybookings.php" class="btn btn-primary mt-4">📖 View My Borrowed Books</a>

  </div>
</body>
</html>
