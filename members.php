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
  <title>Members - Library System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-5 bg-light">
  <div class="container">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>👩‍🎓 Manage Members</h2>
      <div>
        <a href="index.php" class="btn btn-secondary me-2">🏠 Back to Home</a>
        <a href="logout.php" class="btn btn-outline-danger">Logout</a>
      </div>
    </div>

    <?php
    // ✅ ถ้ามีการกดปุ่ม Edit — ดึงข้อมูลสมาชิกมาแสดงในฟอร์ม
    $editMode = false;
    $editMember = null;
    if (isset($_POST['editMember'])) {
      $memberID = $_POST['memberID'];
      $editMode = true;

      $stmt = $conn->prepare("SELECT * FROM Member WHERE MemberID=?");
      $stmt->bind_param("i", $memberID);
      $stmt->execute();
      $editMember = $stmt->get_result()->fetch_assoc();
    }

    // ✅ Add Member
    if (isset($_POST['addMember'])) {
      $name = $_POST['name'];
      $email = $_POST['email'];
      $phone = $_POST['phone'];
      $address = $_POST['address'];

      $stmt = $conn->prepare("INSERT INTO Member (Name, Email, Phone, Address) VALUES (?, ?, ?, ?)");
      $stmt->bind_param("ssss", $name, $email, $phone, $address);
      $stmt->execute();

      echo "<div class='alert alert-success'>✅ Member added successfully!</div>";
    }

    // 🟡 Update Member
    if (isset($_POST['updateMember'])) {
      $id = $_POST['memberID'];
      $name = $_POST['name'];
      $email = $_POST['email'];
      $phone = $_POST['phone'];
      $address = $_POST['address'];

      $stmt = $conn->prepare("UPDATE Member SET Name=?, Email=?, Phone=?, Address=? WHERE MemberID=?");
      $stmt->bind_param("ssssi", $name, $email, $phone, $address, $id);
      $stmt->execute();

      echo "<div class='alert alert-info'>✏️ Member updated successfully!</div>";
      $editMode = false;
    }

    // 🔴 Delete Member
    if (isset($_POST['deleteMember'])) {
      $memberID = $_POST['memberID'];

      $checkBorrow = $conn->prepare("SELECT * FROM Booking WHERE MemberID=? AND Status='Borrowed'");
      $checkBorrow->bind_param("i", $memberID);
      $checkBorrow->execute();
      $result = $checkBorrow->get_result();

      if ($result->num_rows > 0) {
        echo "<div class='alert alert-warning'>⚠️ Cannot delete this member — they still have borrowed books.</div>";
      } else {
        $stmt = $conn->prepare("DELETE FROM Member WHERE MemberID=?");
        $stmt->bind_param("i", $memberID);
        $stmt->execute();
        echo "<div class='alert alert-danger'>🗑️ Member deleted successfully!</div>";
      }
    }
    ?>

    <!-- Add/Edit Member Form -->
    <div class="card p-4 mb-4">
      <h5><?= $editMode ? "✏️ Edit Member" : "➕ Add New Member" ?></h5>
      <form method="post">
        <?php if ($editMode): ?>
          <input type="hidden" name="memberID" value="<?= $editMember['MemberID'] ?>">
        <?php endif; ?>

        <input type="text" name="name" placeholder="Name" required class="form-control mb-2"
               value="<?= $editMode ? htmlspecialchars($editMember['Name']) : '' ?>">
        <input type="email" name="email" placeholder="Email" required class="form-control mb-2"
               value="<?= $editMode ? htmlspecialchars($editMember['Email']) : '' ?>">
        <input type="text" name="phone" placeholder="Phone" class="form-control mb-2"
               value="<?= $editMode ? htmlspecialchars($editMember['Phone']) : '' ?>">
        <input type="text" name="address" placeholder="Address" class="form-control mb-2"
               value="<?= $editMode ? htmlspecialchars($editMember['Address']) : '' ?>">

        <button name="<?= $editMode ? 'updateMember' : 'addMember' ?>" 
                class="btn <?= $editMode ? 'btn-warning' : 'btn-success' ?>">
          <?= $editMode ? 'Update Member' : 'Add Member' ?>
        </button>

        <?php if ($editMode): ?>
          <a href="members.php" class="btn btn-secondary ms-2">Cancel</a>
        <?php endif; ?>
      </form>
    </div>

    <?php
    // ✅ Show Member List
    $result = $conn->query("SELECT * FROM Member ORDER BY MemberID ASC");
    echo "<table class='table table-striped align-middle'>
            <thead class='table-secondary'>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>";

    while($row = $result->fetch_assoc()) {
      echo "<tr>
              <td>{$row['MemberID']}</td>
              <td>{$row['Name']}</td>
              <td>{$row['Email']}</td>
              <td>{$row['Phone']}</td>
              <td>{$row['Address']}</td>
              <td>
                <form method='post' style='display:inline-block;'>
                  <input type='hidden' name='memberID' value='{$row['MemberID']}'>
                  <button name='editMember' class='btn btn-sm btn-warning me-1'>Edit</button>
                </form>
                <form method='post' onsubmit=\"return confirm('Are you sure you want to delete this member?');\" style='display:inline-block;'>
                  <input type='hidden' name='memberID' value='{$row['MemberID']}'>
                  <button name='deleteMember' class='btn btn-sm btn-danger'>Delete</button>
                </form>
              </td>
            </tr>";
    }

    echo "</tbody></table>";
    ?>
  </div>
</body>
</html>
