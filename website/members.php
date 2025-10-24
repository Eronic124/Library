<?php
include 'db_connect.php';
session_start();
if (!isset($_SESSION['member_id'])) {
    header('Location: login.php');
    exit;
}

// Fetch members from the database
$result = $conn->query("SELECT member_id, member_name, member_email FROM tblmembers ORDER BY member_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Members | Library Management System</title>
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
  min-height: 100vh;
  background: #f5f7fa;
}

/* Header */
.page-header {
  background: #1c2d5a;
  color: white;
  padding: 18px 25px;
  border-radius: 10px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.page-header h2 {
  margin: 0;
  font-size: 20px;
  font-weight: 500;
}

/* Table */
.table-container {
  background: #fff;
  border-radius: 10px;
  margin-top: 25px;
  padding: 20px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.styled-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
}
.styled-table th, .styled-table td {
  padding: 12px 15px;
  border-bottom: 1px solid #e3e6eb;
  text-align: left;
}
.styled-table th {
  background: #f9fafc;
  color: #1c2d5a;
  font-weight: 600;
}
.styled-table tr:hover {
  background: #f0f4ff;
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
    <li><a href="books.php"><i class="fa fa-book"></i> Books</a></li>
    <li><a href="members.php" class="active"><i class="fa fa-users"></i> Members</a></li>
    <li><a href="borrow.php"><i class="fa fa-exchange-alt"></i> Borrowings</a></li>
    <li><a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
  </ul>
</div>

<!-- Content -->
<div class="content">
  <div class="page-header">
    <h2>Members Management</h2>
    <span><?= date("l, F j, Y"); ?></span>
  </div>

  <div class="table-container">
    <table class="styled-table">
      <thead>
        <tr>
          <th>Member ID</th>
          <th>Full Name</th>
          <th>Email</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['member_id']) ?></td>
              <td><?= htmlspecialchars($row['member_name']) ?></td>
              <td><?= htmlspecialchars($row['member_email']) ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="3" style="text-align:center;">No members found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
