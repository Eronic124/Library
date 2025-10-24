<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header('Location: admin_login.php'); exit; }
include '../db_connect.php';
?>
<!DOCTYPE html>
<html>
<head><title>Admin Dashboard</title>
<style>
    
</style>
</head>

<body>
<h2>Admin Dashboard</h2>
<p><a href="manage_books.php">Manage Books</a> | <a href="admin_logout.php">Logout</a></p>
<div class="sidebar">
  <h2>Admin Panel</h2>
  <a href="admin_dashboard.php" class="active">Dashboard</a>
  <a href="manage_books.php">Manage Books</a>
  <a href="manage_members.php">Manage Members</a>
  <a href="borrow_records.php">Borrow Records</a>
  <a href="logout.php">Logout</a>
</div>

<div class="main-content">
  <div class="admin-header">
    <h1>Dashboard</h1>
    <button class="logout-btn">Logout</button>
  </div>

  <div class="dashboard-cards">
    <div class="card">
      <h3>Total Books</h3>
      <p>124</p>
    </div>
    <div class="card">
      <h3>Active Members</h3>
      <p>56</p>
    </div>
    <div class="card">
      <h3>Borrowed Today</h3>
      <p>9</p>
    </div>
  </div>

  <table class="table">
    <thead>
      <tr>
        <th>Book Title</th>
        <th>Member</th>
        <th>Borrow Date</th>
        <th>Return Date</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Harry Potter</td>
        <td>John Doe</td>
        <td>2025-10-10</td>
        <td>2025-10-17</td>
      </tr>
    </tbody>
  </table>
</div>
</body>
</html>
