<?php
session_start();
include '../db_connect.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $stmt = $conn->prepare('SELECT admin_id, admin_pass FROM tbladmins WHERE admin_user = ?');
    $stmt->bind_param('s', $user);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $hash);
        $stmt->fetch();
        if (password_verify($pass, $hash)) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $id;
            header('Location: admin_dashboard.php');
            exit;
        } else $error = 'Invalid password.';
    } else $error = 'No admin account.';
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html>
<head><title>Admin Login</title>
<link rel="stylesheet" href="admin.css"></head>
<body>
<h2>Admin Login</h2>
<?php if ($error) echo '<p style="color:red">'.htmlspecialchars($error).'</p>'; ?>
<form method="POST">
  <input name="username" required placeholder="username"><br>
  <input name="password" type="password" required placeholder="password"><br>
  <button type="submit">Login</button>
</form>
</body>
</html>
