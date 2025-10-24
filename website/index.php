<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT member_id, member_name, member_password FROM tblmembers WHERE member_email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $name, $hash);
        $stmt->fetch();

        if (password_verify($password, $hash)) {
            $_SESSION['member_id'] = $id;
            $_SESSION['member_name'] = $name;
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Incorrect password. Please try again.";
        }
    } else {
        $error = "No account found with that email.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LIBRAARON | Library Management System</title>
<style>
body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background: #f5f7fa;
  color: #222;
  box-sizing: border-box;
}
*, *::before, *::after {
  box-sizing: inherit;
}

/* Navbar */
img {
  width: 90px;
  height: 90px;
  border-radius: 50%;
}
.navbar {
  background: #1c2d5a;
  color: white;
  padding: 15px 50px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.navbar h1 {
  font-size: 35px;
  margin: 0;
}
.navbar a {
  color: #ffc107;
  text-decoration: none;
  font-weight: bold;
}

/* Hero Section */
.hero {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 80px 100px;
  background: linear-gradient(135deg, #1c2d5a 60%, #0d1b3a);
  color: white;
}
.hero-text {
  max-width: 50%;
}
.hero-text h2 {
  font-size: 36px;
  margin-bottom: 20px;
}
.hero-text p {
  font-size: 16px;
  line-height: 1.6;
  color: #ddd;
}
.hero-img {
  width: 40%;
}
.hero-img img {
  width: 100%;
  height: 50%;
  border-radius: 20px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}

/* Login Box */
.login-box {
  background: white;
  width: 380px;
  margin: -50px auto 60px;
  padding: 35px;
  border-radius: 15px;
  text-align: center;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.login-box img {
  width: 90px;
  height: 90px;
  border-radius: 50%;
  margin-bottom: 10px;
}
.login-box h2 {
  margin: 5px 0;
  color: #1c2d5a;
  font-size: 22px;
  font-weight: bold;
}
.login-box p {
  margin: 0 0 25px;
  color: #555;
  font-size: 14px;
}

/* Inputs */
.login-box input {
  display: block;
  width: calc(100% - 2px); /* Ensures full width inside box */
  padding: 12px;
  margin: 10px 0;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 14px;
  outline: none;
}
.login-box input:focus {
  border-color: #1c2d5a;
  box-shadow: 0 0 4px rgba(28,45,90,0.3);
}

/* Placeholder Styling */
.login-box input::placeholder {
  color: #999;
  font-size: 14px;
}

/* Button */
.login-box button {
  width: 100%;
  padding: 12px;
  background: #1c2d5a;
  color: white;
  border: none;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
}
.login-box button:hover {
  background: #0d1b3a;
}

/* Error */
.login-box .error {
  background: #ffe5e5;
  color: #b30000;
  padding: 8px;
  border-radius: 6px;
  margin-bottom: 10px;
}

/* Links */
.login-box a {
  color: #1c2d5a;
  text-decoration: none;
}
.login-box a:hover {
  text-decoration: underline;
}
</style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
 <h1>LIBRAARON</h1>
  <a href="#login">Log In</a>
</div>

<!-- Hero -->
<div class="hero">
  <div class="hero-text">
    <h2>Welcome!</h2>
    <p>This is the Library Management System of LibraAaron.</p>
    <p>Access your dashboard to browse, borrow, and manage your library records easily.</p>
  </div>
  <div class="hero-img">
    <img src="library.webp" alt="Library Image">
  </div>
</div>

<!-- Login Section -->
<div id="login" class="login-box">
  <img src="libraaron.jpg" alt="School Logo">
  <h2>LIBRAARON</h2>
  <p>Library Management System</p>

  <?php if (!empty($error)): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>

  <p style="margin-top:15px;">Don't have an account? <a href="signup.php">Register here</a>.</p>
</div>

</body>
</html>

<?php
 include("footer.php");
?>