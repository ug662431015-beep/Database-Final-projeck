<?php 
include 'config.php'; 
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

if (!isset($_SESSION['librarian'])) {
  header("Location: login.php");
  exit();
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Return Books - Auto Fine System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-5 bg-light">
  <div class="container">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>🔁 Return Books</h2>
      <div>
        <a href="index.php" class="btn btn-secondary me-2">🏠 Back to Home</a>
        <a href="logout.php" class="btn btn-outline-danger">Logout</a>
      </div>
    </div>

    <!-- Return Form -->
    <form method="post" class="mb-4" onsubmit="return confirm('Confirm return this book?');">
      <select name="bookingID" class="form-select mb-2" required>
        <option value="">Select Borrowed Book</option>
        <?php
          $borrowed = $conn->query("
            SELECT b.BookingID, bk.Title, m.Name AS Member, b.DueDate
            FROM Booking b
            JOIN Book bk ON b.BookID=bk.BookID
            JOIN Member m ON b.MemberID=m.MemberID
            WHERE b.Status='Borrowed'
          ");
          while($bo = $borrowed->fetch_assoc()) {
            echo "<option value='{$bo['BookingID']}'>{$bo['Title']} - {$bo['Member']} (Due: {$bo['DueDate']})</option>";
          }
        ?>
      </select>
      <button name="returnBook" class="btn btn-danger">Return Book</button>
    </form>

    <?php
    // ✅ เมื่อคืนหนังสือ
    if (isset($_POST['returnBook'])) {
      $bookingID = $_POST['bookingID'];
      $today = date('Y-m-d');

      $stmt = $conn->prepare("SELECT BookID, DueDate FROM Booking WHERE BookingID=?");
      $stmt->bind_param("i", $bookingID);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result && $row = $result->fetch_assoc()) {
        $bookID = $row['BookID'];
        $dueDate = $row['DueDate'];

        // 🔢 คำนวณจำนวนวันที่คืนช้า
        $daysLate = (strtotime($today) - strtotime($dueDate)) / (60 * 60 * 24);
        $fineRate = 5; // 5 บาทต่อวัน
        $fine = $daysLate > 0 ? ceil($daysLate) * $fineRate : 0;

        // ✅ อัปเดตค่าปรับและสถานะ
        $stmt = $conn->prepare("UPDATE Booking SET ReturnDate=?, Status='Returned', Fine=? WHERE BookingID=?");
        $stmt->bind_param("sdi", $today, $fine, $bookingID);
        $stmt->execute();

        $stmt = $conn->prepare("UPDATE Book SET Status='Available' WHERE BookID=?");
        $stmt->bind_param("i", $bookID);
        $stmt->execute();

        echo "<div class='alert alert-success alert-dismissible fade show'>
                ✅ Book returned successfully!<br>
                " . ($fine > 0 
                    ? "⚠️ Returned <b>".ceil($daysLate)."</b> days late.<br>💰 Fine: <b>฿$fine</b>" 
                    : "🎉 Returned on time, no fine!") . "
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
      }
    }

    // ✅ ชำระค่าปรับ
    if (isset($_POST['paidID'])) {
      $paidID = $_POST['paidID'];
      $conn->query("UPDATE Booking SET Fine = 0 WHERE BookingID = '$paidID'");
      echo "<div class='alert alert-success alert-dismissible fade show'>
              💸 Fine marked as paid successfully!
              <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
    }

    // ✅ แสดงรายการหนังสือที่คืนแล้ว
    $returned = $conn->query("
      SELECT b.BookingID, m.Name AS Member, bk.Title, b.BookingDate, b.DueDate, b.ReturnDate, b.Fine
      FROM Booking b
      JOIN Member m ON b.MemberID=m.MemberID
      JOIN Book bk ON b.BookID=bk.BookID
      WHERE b.Status='Returned'
      ORDER BY b.ReturnDate DESC
    ");

    if ($returned->num_rows > 0) {
      echo "<h4 class='mt-5 mb-3'>📚 Returned Books</h4>
            <div style='max-height:500px; overflow:auto;'>
            <table class='table table-hover table-bordered align-middle'>
              <thead class='table-success'>
                <tr>
                  <th>ID</th>
                  <th>Member</th>
                  <th>Book</th>
                  <th>Borrow Date</th>
                  <th>Due Date</th>
                  <th>Return Date</th>
                  <th>Status</th>
                  <th>Fine (฿)</th>
                  <th>Payment</th>
                </tr>
              </thead>
              <tbody>";

      while ($row = $returned->fetch_assoc()) {
        $isLate = strtotime($row['ReturnDate']) > strtotime($row['DueDate']);
        $statusBadge = $isLate
          ? "<span class='badge bg-danger'>Overdue</span>"
          : "<span class='badge bg-success'>On Time</span>";

        $fine = $row['Fine'] ?? 0;

        echo "<tr>
                <td>{$row['BookingID']}</td>
                <td>{$row['Member']}</td>
                <td>{$row['Title']}</td>
                <td>{$row['BookingDate']}</td>
                <td>{$row['DueDate']}</td>
                <td>{$row['ReturnDate']}</td>
                <td>$statusBadge</td>
                <td>" . ($fine > 0 ? "฿$fine" : "-") . "</td>
                <td>";

        if ($fine > 0) {
          echo "<form method='post'>
                  <input type='hidden' name='paidID' value='{$row['BookingID']}'>
                  <button class='btn btn-sm btn-success'>Mark as Paid</button>
                </form>";
        } else {
          echo "<span class='text-muted'>✔ Paid</span>";
        }

        echo "</td></tr>";
      }

      echo "</tbody></table></div>";
    } else {
      echo "<div class='alert alert-info mt-4'>ℹ️ No books have been returned yet.</div>";
    }
    ?>
  </div>

  <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js'></script>
</body>
</html>
