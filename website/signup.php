<?php
include 'db_connect.php';
session_start();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($name === '' || $email === '' || $password === '') {
        $message = 'All fields are required.';
    } else {
        $stmt = $conn->prepare('SELECT member_id FROM tblmembers WHERE member_email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = 'Email already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare('INSERT INTO tblmembers (member_name, member_email, member_password) VALUES (?, ?, ?)');
            $ins->bind_param('sss', $name, $email, $hash);

            if ($ins->execute()) {
                header('Location: login.php');
                exit;
            } else {
                $message = 'Error: ' . $ins->error;
            }
            $ins->close();
        }
        $stmt->close();
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | LIBRAARON Library System</title>
<style>
/* Global */
body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background: #1c2d5a;
  color: #222;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

/* Card Container */
.form-card {
  background: #fff;
  width: 380px;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.08);
  text-align: center;
}

/* Logo */
.form-card img {
  width: 80px;
  height: 80px;
  margin-bottom: 10px;
  border-radius: 50%;
}

/* Title */
.form-card h2 {
  color: #1c2d5a;
  font-size: 22px;
  margin-bottom: 8px;
  font-weight: 600;
}
.form-card p {
  font-size: 13px;
  color: #555;
  margin-bottom: 20px;
}

/* Form Inputs */
form {
  display: flex;
  flex-direction: column;
  gap: 12px;
  text-align: left;
}

label {
  font-size: 13px;
  color: #333;
  font-weight: 500;
}

input {
  padding: 10px 12px;
  border: 1px solid #ccd1d9;
  border-radius: 8px;
  font-size: 14px;
  transition: border 0.3s;
}

input:focus {
  border-color: #1c2d5a;
  outline: none;
}

/* Button */
.btn {
  background: #1c2d5a;
  color: white;
  border: none;
  padding: 10px 0;
  border-radius: 8px;
  font-size: 15px;
  cursor: pointer;
  margin-top: 10px;
  transition: background 0.3s;
}

.btn:hover {
  background: #0d1b3a;
}

/* Error Message */
.error {
  background: #ffe0e0;
  color: #d00000;
  padding: 10px;
  border-radius: 6px;
  margin-bottom: 10px;
  font-size: 13px;
}

/* Footer link */
.footer-text {
  margin-top: 15px;
  font-size: 13px;
  color: #333;
}
.footer-text a {
  color: #1c2d5a;
  text-decoration: none;
  font-weight: 600;
}
.footer-text a:hover {
  text-decoration: underline;
}
</style>
</head>
<body>

<div class="form-card">
  <img src="libraaron.jpg" alt="LIBRAARON Logo">
  <h2>Register to LIBRAARON</h2>
  <p>Create your account to access the library system.</p>

  <?php if ($message): ?>
    <p class="error"><?= htmlspecialchars($message) ?></p>
  <?php endif; ?>

  <form method="POST" action="signup.php">
    <label>Full Name</label>
    <input type="text" name="name" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button class="btn" type="submit">Register</button>
  </form>

  <p class="footer-text">Already have an account? <a href="index.php">Login here</a></p>
</div>

</body>
</html>
