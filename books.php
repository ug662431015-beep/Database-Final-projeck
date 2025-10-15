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
  <title>Books - Library System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-5 bg-light">
  <div class="container">

    <!-- แถบด้านบน -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>📗 Manage Books</h2>
      <div>
        <a href="index.php" class="btn btn-secondary me-2">🏠 Back to Home</a>
        <a href="logout.php" class="btn btn-outline-danger">Logout</a>
      </div>
    </div>

    <!-- ฟอร์มเพิ่มหนังสือ -->
    <form method="post" class="mb-4">
      <input type="text" name="title" placeholder="Book Title" required class="form-control mb-2">
      <input type="text" name="author" placeholder="Author" class="form-control mb-2">
      <input type="text" name="category" placeholder="Category" class="form-control mb-2">
      <button name="addBook" class="btn btn-primary">Add Book</button>
    </form>

    <?php
    // ✅ เพิ่มหนังสือใหม่
    if (isset($_POST['addBook'])) {
      $title = $_POST['title'];
      $author = $_POST['author'];
      $category = $_POST['category'];
      $sql = "INSERT INTO Book (Title, Author, Category) VALUES ('$title', '$author', '$category')";
      $conn->query($sql);
      echo "<div class='alert alert-success'>✅ Book added successfully!</div>";
    }

    // ✅ ลบหนังสือ (แบบลบ Booking ที่เกี่ยวข้องก่อน)
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];

  // ลบข้อมูลการยืมหนังสือทั้งหมดที่อ้างถึง BookID นี้ก่อน
  $conn->query("DELETE FROM Booking WHERE BookID='$id'");

  // แล้วค่อยลบหนังสือ
  $conn->query("DELETE FROM Book WHERE BookID='$id'");

  echo "<div class='alert alert-danger'>🗑️ Book deleted successfully!</div>";
}



    // ✅ แก้ไขหนังสือ
    if (isset($_POST['updateBook'])) {
      $id = $_POST['bookID'];
      $title = $_POST['title'];
      $author = $_POST['author'];
      $category = $_POST['category'];
      $status = $_POST['status'];
      $conn->query("UPDATE Book SET Title='$title', Author='$author', Category='$category', Status='$status' WHERE BookID='$id'");
      echo "<div class='alert alert-info'>✏️ Book updated successfully!</div>";
    }

    // ✅ ถ้ามีการกด Edit จะดึงข้อมูลมาแสดงในฟอร์ม
    if (isset($_GET['edit'])) {
      $id = $_GET['edit'];
      $result = $conn->query("SELECT * FROM Book WHERE BookID='$id'");
      $editBook = $result->fetch_assoc();
    }
    ?>

    <!-- ฟอร์มแก้ไขหนังสือ -->
    <?php if (isset($editBook)): ?>
      <div class="card p-4 mb-4">
        <h4>✏️ Edit Book</h4>
        <form method="post">
          <input type="hidden" name="bookID" value="<?= $editBook['BookID'] ?>">
          <input type="text" name="title" value="<?= $editBook['Title'] ?>" class="form-control mb-2" required>
          <input type="text" name="author" value="<?= $editBook['Author'] ?>" class="form-control mb-2">
          <input type="text" name="category" value="<?= $editBook['Category'] ?>" class="form-control mb-2">
          <select name="status" class="form-select mb-2">
            <option value="Available" <?= ($editBook['Status']=='Available'?'selected':'') ?>>Available</option>
            <option value="Borrowed" <?= ($editBook['Status']=='Borrowed'?'selected':'') ?>>Borrowed</option>
          </select>
          <button name="updateBook" class="btn btn-success">Save Changes</button>
          <a href="books.php" class="btn btn-secondary">Cancel</a>
        </form>
      </div>
    <?php endif; ?>

    <!-- ตารางหนังสือทั้งหมด -->
    <?php
    $result = $conn->query("SELECT * FROM Book");
    echo "<table class='table table-striped'>
            <tr class='table-secondary'>
              <th>ID</th>
              <th>Title</th>
              <th>Author</th>
              <th>Category</th>
              <th>Status</th>
              <th>Action</th>
            </tr>";
    while($row = $result->fetch_assoc()) {
      echo "<tr>
              <td>{$row['BookID']}</td>
              <td>{$row['Title']}</td>
              <td>{$row['Author']}</td>
              <td>{$row['Category']}</td>
              <td>{$row['Status']}</td>
              <td>
                <a href='books.php?edit={$row['BookID']}' class='btn btn-sm btn-warning'>✏️ Edit</a>
                <a href='books.php?delete={$row['BookID']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Delete this book?\")'>🗑️ Delete</a>
              </td>
            </tr>";
    }
    echo "</table>";
    ?>
  </div>
</body>
</html>
