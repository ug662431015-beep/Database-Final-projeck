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
  <title>My Borrowed Books</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5 bg-light">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>📖 My Borrowed Books</h2>
      <a href="index.php" class="btn btn-secondary">🏠 Back</a>
    </div>

    <?php
    // ✅ When user submits a return date
    if (isset($_POST['returnBook'])) {
      $bookingID = $_POST['bookingID'];
      $returnDate = $_POST['returnDate'];

      if (!empty($returnDate)) {
        // Update booking
        $conn->query("UPDATE Booking SET ReturnDate='$returnDate', Status='Returned' WHERE BookingID='$bookingID'");

        // Set book status back to Available
        $book = $conn->query("SELECT BookID FROM Booking WHERE BookingID='$bookingID'")->fetch_assoc();
        $bookID = $book['BookID'];
        $conn->query("UPDATE Book SET Status='Available' WHERE BookID='$bookID'");

        echo "<div class='alert alert-success'>✅ Book returned successfully!</div>";
      } else {
        echo "<div class='alert alert-warning'>⚠️ Please select a return date.</div>";
      }
    }

    // ✅ Fetch user bookings
    $result = $conn->query("SELECT b.BookingID, bk.Title, b.BookingDate, b.DueDate, b.ReturnDate, b.Status 
                            FROM Booking b 
                            JOIN Book bk ON b.BookID=bk.BookID
                            WHERE b.MemberID='{$user['MemberID']}'
                            ORDER BY b.BookingDate DESC");

    if ($result->num_rows > 0) {
      echo "<table class='table table-bordered align-middle'>
              <thead class='table-secondary'>
                <tr>
                  <th>Title</th>
                  <th>Borrow Date</th>
                  <th>Due Date</th>
                  <th>Return Date</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead><tbody>";

      while ($r = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$r['Title']}</td>
                <td>{$r['BookingDate']}</td>
                <td>{$r['DueDate']}</td>
                <td>" . ($r['ReturnDate'] ? $r['ReturnDate'] : '-') . "</td>
                <td>{$r['Status']}</td>
                <td>";

        // ✅ Only allow returning if still borrowed
        if ($r['Status'] === 'Borrowed') {
          echo "
            <form method='post' class='d-flex'>
              <input type='hidden' name='bookingID' value='{$r['BookingID']}'>
              <input type='date' name='returnDate' class='form-control me-2' required>
              <button name='returnBook' class='btn btn-sm btn-danger'>Return Book</button>
            </form>";
        } else {
          echo "<span class='text-success'>✔ Returned</span>";
        }

        echo "</td></tr>";
      }

      echo "</tbody></table>";
    } else {
      echo "<div class='alert alert-info'>You haven’t borrowed any books yet.</div>";
    }
    ?>
  </div>
</body>
</html>
