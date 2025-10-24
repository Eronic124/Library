<?php
session_start(); if (!isset($_SESSION['admin_logged_in'])) { header('Location: admin_login.php'); exit; }
include '../db_connect.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_book'])) {
    $t = trim($_POST['title']); $a = trim($_POST['author']); $y = trim($_POST['year']); $g = trim($_POST['genre']);
    $stmt = $conn->prepare('INSERT INTO tblbooks (book_title, book_author, book_year, book_genre) VALUES (?,?,?,?)');
    $stmt->bind_param('ssss', $t, $a, $y, $g);
    $stmt->execute(); $stmt->close();
    header('Location: manage_books.php'); exit;
}
if (isset($_GET['delete'])) { $id = intval($_GET['delete']); $conn->query('DELETE FROM tblbooks WHERE book_id='.$id); header('Location: manage_books.php'); exit; }
$res = $conn->query('SELECT * FROM tblbooks ORDER BY book_id DESC');
?>
<!DOCTYPE html>
<html>
<head><title>Manage Books</title></head>
<body>
<h2>Manage Books</h2>
<form method="POST">
  <input name="title" required placeholder="Title"> <input name="author" placeholder="Author"> <input name="year" placeholder="Year"> <input name="genre" placeholder="Genre"> <button name="add_book">Add</button>
</form>
<table border="1">
<tr><th>ID</th><th>Title</th><th>Author</th><th>Year</th><th>Genre</th><th>Action</th></tr>
<?php while($r = $res->fetch_assoc()): ?>
<tr>
  <td><?= $r['book_id'] ?></td>
  <td><?= htmlspecialchars($r['book_title']) ?></td>
  <td><?= htmlspecialchars($r['book_author']) ?></td>
  <td><?= htmlspecialchars($r['book_year']) ?></td>
  <td><?= htmlspecialchars($r['book_genre']) ?></td>
  <td><a href="?delete=<?= $r['book_id'] ?>" onclick="return confirm('Delete?')">Delete</a></td>
</tr>
<?php endwhile; ?>
</table>
<p><a href="admin_logout.php">Logout</a></p>
</body>
</html>
