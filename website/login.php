<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

include("db_connect.php");

if (isset($_SESSION['member_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT member_id, member_name, member_password FROM tblmembers WHERE member_email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $name, $hashed);
        $stmt->fetch();
        if (password_verify($password, $hashed)) {
            $_SESSION['member_id'] = $id;
            $_SESSION['member_name'] = $name;
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "No account found with that email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CODEEEE Library System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #0a3573;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .login-box {
            background: white;
            width: 380px;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0px 5px 20px rgba(0,0,0,0.2);
        }
        .login-box img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        .login-box h2 {
            margin: 5px 0;
            color: #0a3573;
            font-size: 22px;
            font-weight: bold;
        }
        .login-box p {
            margin: 0 0 25px;
            color: #555;
            font-size: 14px;
        }
        .login-box input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .login-box button {
            width: 100%;
            padding: 10px;
            background: #0a3573;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .login-box button:hover {
            background: #06285a;
        }
        .login-box .error {
            background: #ffe5e5;
            color: #b30000;
            padding: 8px;
            border-radius: 6px;
            margin-bottom: 10px;
        }
        .login-box a {
            color: #0a3573;
            text-decoration: none;
        }
        .login-box a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-box">
    <img src="libraaron.jpg" alt="School Logo"> 
    <h2>LIBRAARON</h2>
    <p>Library Management System</p>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <p style="margin-top:15px;">Don't have an account? <a href="signup.php">Register here</a>.</p>
</div>

</body>
</html>
