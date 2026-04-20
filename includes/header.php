<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PawsHome — Your Trusted Pet Adoption & Sitting Platform</title>
    <!-- Add Google Fonts for the Editorial Aesthetic -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700;1,9..40,400&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar" id="navbar">
        <a href="index.php" class="logo">Paws<span>Home</span></a>
        <ul id="nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="adopt.php">Adopt</a></li>
            <li><a href="sitters.php">Pet Sitters</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>
        </ul>
        <div style="display: flex; gap: 12px; align-items: center;">
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="register.php" class="nav-btn">Get Started</a>
            <?php else: ?>
                <a href="dashboard.php" class="nav-btn">Dashboard</a>
            <?php endif; ?>
            <div class="nav-hamburger" id="nav-toggle" style="cursor: pointer; font-size: 1.5rem; display: none;">☰</div>
        </div>
    </nav>
    <main class="container">