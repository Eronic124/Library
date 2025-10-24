<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['member_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!-- Sidebar -->
<div class="sidebar">
  <div class="sidebar-header">
    <img src="libraaron.jpg" alt="Logo">
    <h2>LIBRAARON</h2>
    <p>Library Management System</p>
  </div>
  <ul class="sidebar-menu">
    <li><a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a></li>
    <li><a href="books.php"><i class="fa fa-book"></i> Books</a></li>
    <li><a href="members.php"><i class="fa fa-users"></i> Members</a></li>
    <li><a href="borrow.php" class="active"><i class="fa fa-exchange-alt"></i> Borrowings</a></li>
    <li><a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
  </ul>
</div>

<?php
// Handle return request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['return']) && isset($_POST['borrow_id'])) {
    $borrow_id = intval($_POST['borrow_id']);
    $stmt = $conn->prepare('SELECT book_id FROM borrow_records WHERE borrow_id = ? AND member_id = ? AND returned = 0');
    $stmt->bind_param('ii', $borrow_id, $_SESSION['member_id']);
    $stmt->execute();
    $stmt->bind_result($book_id);
    
    if ($stmt->fetch()) {
        $stmt->close();
        $update = $conn->prepare('UPDATE borrow_records SET returned = 1, return_date = NOW() WHERE borrow_id = ?');
        $update->bind_param('i', $borrow_id);
        $update->execute();
        $update->close();

        $conn->query("UPDATE tblbooks SET available = 1 WHERE book_id = $book_id");
        echo "<script>alert('Book returned successfully!'); window.location.href='borrow.php';</script>";
        exit;
    }
    $stmt->close();
}

// Handle borrow request (1 month return date)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['borrow']) && isset($_SESSION['member_id'])) {
    $book_id = intval($_POST['book_id']);
    $r = $conn->prepare('SELECT available FROM tblbooks WHERE book_id = ?');
    $r->bind_param('i', $book_id);
    $r->execute();
    $r->bind_result($available);

    if ($r->fetch() && $available) {
        $r->close();
        $ins = $conn->prepare('
            INSERT INTO borrow_records (member_id, book_id, borrow_date, return_date)
            VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 1 MONTH))
        ');
        $ins->bind_param('ii', $_SESSION['member_id'], $book_id);
        if ($ins->execute()) {
            $conn->query('UPDATE tblbooks SET available = 0 WHERE book_id = ' . $book_id);
            echo "<script>alert('Book borrowed successfully! Return date is one month from now.'); window.location.href='borrow.php';</script>";
        }
        $ins->close();
    } else {
        echo '<p class="small error">Book not available.</p>';
    }
}

// Fetch borrow records
$stmt = $conn->prepare('
    SELECT b.borrow_id, bk.book_title, b.borrow_date, b.return_date, b.returned
    FROM borrow_records b
    JOIN tblbooks bk ON b.book_id = bk.book_id
    WHERE b.member_id = ?
    ORDER BY b.borrow_date DESC
');
$stmt->bind_param('i', $_SESSION['member_id']);
$stmt->execute();
$res = $stmt->get_result();
?>

<div class="content">
  <div class="page-header">
    <h2>Borrowings Management</h2>
  </div>

  <!-- Summary Cards -->
  <div class="stats-grid">
    <div class="card blue">
      <h3>Total Borrowings</h3>
      <p><?php echo $conn->query("SELECT COUNT(*) FROM borrow_records WHERE member_id={$_SESSION['member_id']}")->fetch_row()[0]; ?></p>
    </div>
    <div class="card yellow">
      <h3>Borrowed Today</h3>
      <p><?php echo $conn->query("SELECT COUNT(*) FROM borrow_records WHERE member_id={$_SESSION['member_id']} AND DATE(borrow_date)=CURDATE()")->fetch_row()[0]; ?></p>
    </div>
    <div class="card red">
      <h3>Overdue</h3>
      <p><?php echo $conn->query("SELECT COUNT(*) FROM borrow_records WHERE member_id={$_SESSION['member_id']} AND return_date < CURDATE() AND returned=0")->fetch_row()[0]; ?></p>
    </div>
    <div class="card green">
      <h3>Returned Today</h3>
      <p><?php echo $conn->query("SELECT COUNT(*) FROM borrow_records WHERE member_id={$_SESSION['member_id']} AND DATE(return_date)=CURDATE() AND returned=1")->fetch_row()[0]; ?></p>
    </div>
  </div>

  <!-- Borrow Table -->
  <div class="table-container">
    <table class="styled-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Book</th>
          <th>Borrow Date</th>
          <th>Return Date</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while($r = $res->fetch_assoc()): ?>
          <tr>
            <td><?= $r['borrow_id'] ?></td>
            <td><?= htmlspecialchars($r['book_title']) ?></td>
            <td><?= htmlspecialchars($r['borrow_date']) ?></td>
            <td><?= htmlspecialchars($r['return_date']) ?></td>
            <td>
              <?php if ($r['returned']): ?>
                <span class="status returned">Returned</span>
              <?php elseif (strtotime($r['return_date']) < time()): ?>
                <span class="status overdue">Overdue</span>
              <?php else: ?>
                <span class="status borrowed">Borrowed</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if (!$r['returned']): ?>
                <form method="POST" style="display:inline;">
                  <input type="hidden" name="borrow_id" value="<?= $r['borrow_id'] ?>">
                  <button class="btn return-btn" name="return">Return</button>
                </form>
              <?php else: ?>
                <span class="small success">✔ Returned</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<style>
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
  font-family: 'Segoe UI', sans-serif;
}

.page-header h2 {
  color: #1c2d5a;
  font-weight: 600;
  margin-bottom: 20px;
}

/* Summary Cards */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 15px;
  margin-bottom: 25px;
}

.card {
  color: white;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  text-align: center;
}

.card h3 { font-size: 15px; font-weight: 500; }
.card p { font-size: 24px; font-weight: bold; margin-top: 5px; }

.card.blue { background: #007bff; }
.card.yellow { background: #ffc107; color: #222; }
.card.red { background: #dc3545; }
.card.green { background: #28a745; }

/* Table */
.table-container {
  background: #fff;
  padding: 20px;
  border-radius: 10px;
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
  font-weight: 600;
}

.status {
  padding: 4px 10px;
  border-radius: 20px;
  color: #fff;
  font-size: 12px;
}
.status.borrowed { background: #007bff; }
.status.returned { background: #28a745; }
.status.overdue { background: #dc3545; }

.btn.return-btn {
  background: #007bff;
  color: #fff;
  border: none;
  padding: 6px 10px;
  border-radius: 6px;
  cursor: pointer;
}
.btn.return-btn:hover {
  background: #0056b3;
}
</style>
<?php
 include("footer.php");
?>