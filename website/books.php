<?php
include 'db_connect.php';
session_start();
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit;
}
//handles request for borrow
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['borrow'])) {
    $book_id = intval($_POST['book_id']);
    $r = $conn->prepare('SELECT available FROM tblbooks WHERE book_id = ?');
    $r->bind_param('i', $book_id);
    $r->execute();
    $r->bind_result($available);
    if ($r->fetch() && $available) {
        $r->close();
        $ins = $conn->prepare('INSERT INTO borrow_records (member_id, book_id, borrow_date, return_date) VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 1 MONTH))');
        $ins->bind_param('ii', $_SESSION['member_id'], $book_id);
        if ($ins->execute()) {
            $conn->query('UPDATE tblbooks SET available = 0 WHERE book_id = ' . $book_id);
            echo '<div class="alert success">Book borrowed successfully! Due in one month.</div>';
        }
        $ins->close();
    } else {
        echo '<div class="alert error">Book not available.</div>';
    }
}

// Fetch books
$result = $conn->query('SELECT * FROM tblbooks ORDER BY created_at DESC');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Books | Library Management System</title>
<style>
/* Global */
body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background: #f5f7fa;
  color: #222;
}

/* Sidebar */
.sidebar {
  width: 240px;
  background: #1c2d5a;
  color: white;
  position: fixed;
  height: 100%;
  top: 0;
  left: 0;
  padding: 20px 0;
}
.sidebar-header {
  text-align: center;
  margin-bottom: 25px;
}
.sidebar-header img {
  width: 70px;
  height: 70px;
  border-radius: 50%;
}
.sidebar-header h2 {
  margin: 10px 0 0;
  font-size: 18px;
}
.sidebar-header p {
  font-size: 12px;
  color: #ccc;
}
.sidebar-menu {
  list-style: none;
  padding: 0;
}
.sidebar-menu li {
  margin: 10px 0;
}
.sidebar-menu a {
  color: white;
  text-decoration: none;
  padding: 10px 20px;
  display: block;
  transition: background 0.3s;
}
.sidebar-menu a:hover,
.sidebar-menu a.active {
  background: #0d1b3a;
  border-left: 4px solid #ffc107;
}

/* Content */
.content {
  margin-left: 240px;
  padding: 30px;
  background: #f5f7fa;
  min-height: 100vh;
}

/* Header */
.header {
  background: #1c2d5a;
  color: white;
  padding: 18px 25px;
  border-radius: 10px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.header h2 {
  margin: 0;
  font-size: 20px;
  font-weight: 500;
}

/* Table Box */
.table-container {
  background: #fff;
  border-radius: 10px;
  margin-top: 25px;
  padding: 20px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.table {
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
}
.table th, .table td {
  padding: 12px 15px;
  border-bottom: 1px solid #e3e6eb;
  text-align: left;
}
.table th {
  background: #f9fafc;
  color: #1c2d5a;
  font-weight: 600;
}
.table tr:hover {
  background: #f0f4ff;
}

/* Buttons and Status */
.status {
  padding: 6px 10px;
  border-radius: 6px;
  color: white;
  font-size: 13px;
  display: inline-block;
}
.available {
  background: #28a745;
}
.not-available {
  background: #dc3545;
}
.btn {
  background: #1c2d5a;
  color: white;
  border: none;
  border-radius: 6px;
  padding: 7px 14px;
  cursor: pointer;
  transition: 0.3s;
}
.btn:hover {
  background: #0d1b3a;
}

/* Alerts */
.alert {
  margin: 15px 0;
  padding: 10px 12px;
  border-radius: 8px;
  font-weight: bold;
}
.success {
  background: #e6ffea;
  color: #28a745;
}
.error {
  background: #ffe5e5;
  color: #dc3545;
}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <div class="sidebar-header">
    <img src="libraaron.jpg" alt="Library Logo">
    <h2>LIBRAARON</h2>
    <p>Library Management System</p>
  </div>
  <ul class="sidebar-menu">
    <li><a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a></li>
    <li><a href="books.php" class="active"><i class="fa fa-book"></i> Books</a></li>
    <li><a href="members.php"><i class="fa fa-users"></i> Members</a></li>
    <li><a href="borrow.php"><i class="fa fa-exchange-alt"></i> Borrowings</a></li>
    <li><a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
  </ul>
</div>

<!-- Content -->
<div class="content">
  <div class="header">
    <h2>Books</h2>
    <span><?= date("l, F j, Y"); ?></span>
  </div>

  <div class="table-container">
    <table class="table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Title</th>
          <th>Author</th>
          <th>Year</th>
          <th>Genre</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['book_id'] ?></td>
          <td><?= htmlspecialchars($row['book_title']) ?></td>
          <td><?= htmlspecialchars($row['book_author']) ?></td>
          <td><?= htmlspecialchars($row['book_year']) ?></td>
          <td><?= htmlspecialchars($row['book_genre']) ?></td>
          <td>
            <span class="status <?= $row['available'] ? 'available' : 'not-available' ?>">
              <?= $row['available'] ? 'Available' : 'Borrowed' ?>
            </span>
          </td>
          <td>
            <?php if ($row['available']): ?>
              <form method="POST" style="display:inline">
                <input type="hidden" name="book_id" value="<?= $row['book_id'] ?>">
                <button class="btn" name="borrow">Borrow</button>
              </form>
            <?php else: ?>
              <span style="color:#888;">Not available</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
<?php
 include("footer.php");
?>