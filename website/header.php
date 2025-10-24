<?php
 if (session_status() == PHP_SESSION_NONE) session_start();
 ?>
 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="stylesheet" href="styles.css">
    <title>Library Management System</title>
 </head>
 <body>
 <!-- HEADER -->
<header class="site-header">
    <div class="container">
        <h1>Library Management System</h1>
        <p class="subtitle">Manage books, members, and borrow records</p>
    </div>
</header>

<!-- NAVIGATION -->
<nav class="main-nav">
    <div class="nav-inner">
        <a href="/website/index.php">Home</a>
        <a href="/website/books.php">Books</a>
        <a href="/website/borrow.php">Borrow Records</a>

        <?php if (isset($_SESSION['member_id'])): ?>
            <a href="/website/dashboard.php">Dashboard</a>
            <a href="/website/logout.php">Logout</a>
        <?php else: ?>
            <a href="/website/login.php">Login</a>
            <a href="/website/signup.php">Register</a>
        <?php endif; ?>

        <a href="/website/admin/admin_login.php">Admin</a>
    </div>
</nav>
 <main class="container">