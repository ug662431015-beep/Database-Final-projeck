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
  <title>Borrow Books</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-5 bg-light">
  <div class="container">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>📘 Book Borrowing</h2>
      <div>
        <a href="index.php" class="btn btn-secondary me-2">🏠 Back to Home</a>
        <a href="logout.php" class="btn btn-outline-danger">Logout</a>
      </div>
    </div>

    <!-- Borrow Form -->
    <form method="post" class="mb-4">
      <select name="memberID" class="form-select mb-2" required>
        <option value="">Select Member</option>
        <?php
          $members = $conn->query("SELECT * FROM Member");
          while($m = $members->fetch_assoc()) {
            echo "<option value='{$m['MemberID']}'>{$m['Name']}</option>";
          }
        ?>
      </select>

      <select name="bookID" class="form-select mb-2" required>
        <option value="">Select Book</option>
        <?php
          $books = $conn->query("SELECT * FROM Book WHERE Status='Available'");
          while($b = $books->fetch_assoc()) {
            echo "<option value='{$b['BookID']}'>{$b['Title']}</option>";
          }
        ?>
      </select>

      <div class="row">
        <div class="col-md-6 mb-2">
          <label>Booking Date:</label>
          <input type="date" name="bookingDate" class="form-control" required>
        </div>
        <div class="col-md-6 mb-2">
          <label>Due Date:</label>
          <input type="date" name="dueDate" class="form-control" required>
        </div>
      </div>

      <button name="borrowBook" class="btn btn-warning mt-2">Borrow Book</button>
    </form>

    <?php
    // 🟢 Handle Borrow
    if (isset($_POST['borrowBook'])) {
      $member = $_POST['memberID'];
      $book = $_POST['bookID'];
      $date = $_POST['bookingDate'];
      $due = $_POST['dueDate'];

      if (!empty($member) && !empty($book) && !empty($date) && !empty($due)) {
        $conn->query("INSERT INTO Booking (MemberID, BookID, BookingDate, DueDate, Status) 
                      VALUES ('$member','$book','$date','$due','Borrowed')");
        $conn->query("UPDATE Book SET Status='Borrowed' WHERE BookID='$book'");
        echo "<div class='alert alert-success'>✅ Book borrowed successfully!</div>";
      } else {
        echo "<div class='alert alert-warning'>⚠️ Please fill in all fields before borrowing.</div>";
      }
    }

    // 🔴 Handle Cancel Booking
    if (isset($_POST['cancelBooking'])) {
      $bookingID = $_POST['bookingID'];

      // Get the BookID to update its status
      $bookID = $conn->query("SELECT BookID FROM Booking WHERE BookingID='$bookingID'")->fetch_assoc()['BookID'];

      // Delete booking and update book status
      $conn->query("DELETE FROM Booking WHERE BookingID='$bookingID'");
      $conn->query("UPDATE Book SET Status='Available' WHERE BookID='$bookID'");

      echo "<div class='alert alert-danger'>❌ Booking has been canceled successfully!</div>";
    }

    // 🧾 Borrowed Book List
    $result = $conn->query("SELECT b.BookingID, m.Name, bk.Title, b.BookingDate, b.DueDate, b.Status
                            FROM Booking b
                            JOIN Member m ON b.MemberID=m.MemberID
                            JOIN Book bk ON b.BookID=bk.BookID
                            ORDER BY b.BookingDate DESC");

    echo "<table class='table table-bordered mt-4 align-middle'>
            <thead class='table-secondary'>
              <tr>
                <th>ID</th>
                <th>Member</th>
                <th>Book</th>
                <th>Booking Date</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead><tbody>";

    while($r = $result->fetch_assoc()) {
      echo "<tr>
              <td>{$r['BookingID']}</td>
              <td>{$r['Name']}</td>
              <td>{$r['Title']}</td>
              <td>{$r['BookingDate']}</td>
              <td>{$r['DueDate']}</td>
              <td>{$r['Status']}</td>
              <td>";

      // Show Cancel button only if not yet returned
      if ($r['Status'] == 'Borrowed') {
        echo "<form method='post' onsubmit=\"return confirm('Are you sure you want to cancel this booking?');\">
                <input type='hidden' name='bookingID' value='{$r['BookingID']}'>
                <button name='cancelBooking' class='btn btn-sm btn-danger'>Cancel</button>
              </form>";
      } else {
        echo "<span class='text-muted'>N/A</span>";
      }

      echo "</td></tr>";
    }

    echo "</tbody></table>";
    ?>
  </div>
</body>
</html>
