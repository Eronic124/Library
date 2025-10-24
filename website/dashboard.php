<?php
require 'db_connect.php';
session_start();
if (!isset($_SESSION['member_id'])) {
    header('Location: login.php');
    exit;
}

// Fetch quick stats for the dashboard
$totalBooks = $conn->query("SELECT COUNT(*) AS total FROM tblbooks")->fetch_assoc()['total'];
$borrowedBooks = $conn->query("SELECT COUNT(*) AS total FROM borrow_records WHERE member_id = " . $_SESSION['member_id'] . " AND returned = 0")->fetch_assoc()['total'];
$returnedBooks = $conn->query("SELECT COUNT(*) AS total FROM borrow_records WHERE member_id = " . $_SESSION['member_id'] . " AND returned = 1")->fetch_assoc()['total'];
$overdueBooks = $conn->query("SELECT COUNT(*) AS total FROM borrow_records WHERE member_id = " . $_SESSION['member_id'] . " AND returned = 0 AND return_date < CURDATE()")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | Library Management System</title>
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

/* Cards Layout */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 20px;
  margin-top: 25px;
}
.card {
  color: white;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  text-align: center;
}
.card h3 {
  font-size: 15px;
  font-weight: 500;
}
.card p {
  font-size: 28px;
  font-weight: bold;
  margin-top: 8px;
}
.card.blue { background: #007bff; }
.card.yellow { background: #ffc107; color: #222; }
.card.red { background: #dc3545; }
.card.green { background: #28a745; }

/* Info Box */
.info-box {
  background: #fff;
  border-radius: 10px;
  padding: 20px;
  margin-top: 30px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.info-box h3 {
  margin-top: 0;
  color: #1c2d5a;
}
.info-box p {
  color: #333;
  font-size: 14px;
  margin-top: 10px;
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
    <li><a href="dashboard.php" class="active"><i class="fa fa-home"></i> Dashboard</a></li>
    <li><a href="books.php"><i class="fa fa-book"></i> Books</a></li>
    <li><a href="members.php"><i class="fa fa-users"></i> Members</a></li>
    <li><a href="borrow.php"><i class="fa fa-exchange-alt"></i> Borrowings</a></li>
    <li><a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
  </ul>
</div>

<!-- Main Content -->
<div class="content">
  <div class="header">
    <h2>Welcome back, <?= htmlspecialchars($_SESSION['member_name']); ?>!</h2>
    <span><?= date("l, F j, Y"); ?></span>
  </div>

  <!-- Stats -->
  <div class="stats-grid">
    <div class="card blue">
      <h3>Total Books</h3>
      <p><?= $totalBooks ?></p>
    </div>
    <div class="card yellow">
      <h3>Borrowed Books</h3>
      <p><?= $borrowedBooks ?></p>
    </div>
    <div class="card green">
      <h3>Returned Books</h3>
      <p><?= $returnedBooks ?></p>
    </div>
    <div class="card red">
      <h3>Overdue Books</h3>
      <p><?= $overdueBooks ?></p>
    </div>
  </div>

  <!-- Info Box -->
  <div class="info-box">
    <h3>📚 Quick Info</h3>
    <p>Browse available books, manage your borrowed ones, and track due dates conveniently here on your dashboard.</p>
  </div>
</div>

</body>
</html>
