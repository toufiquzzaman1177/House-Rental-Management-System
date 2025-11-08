<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RentEase</title>
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <meta name="theme-color" content="#0f172a">
</head>
<body>

<!-- Intro overlay: animated house + brand tagline -->
<div id="intro-overlay" class="intro-overlay">
    <div class="intro-content" role="dialog" aria-hidden="false">
        <!-- Simple house SVG -->
        <svg class="house-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="120" height="120" aria-hidden="true">
            <path fill="#06b6d4" d="M32 6l22 18h-6v24h-12V38H28v10H16V24h-6z"/>
            <rect x="27" y="36" width="10" height="14" fill="#06283D"/>
        </svg>
        <h2 class="brand">RentEase</h2>
        <p class="tagline">Find your next home</p>
    </div>
    <button id="skip-intro" class="skip-intro" aria-label="Skip intro">Skip</button>
</div>

<header class="site-header">
    <div class="container header-inner">
        <div class="brand-wrap">
            <h1 class="logo">RentEase</h1>
            <p class="small">Smart Rental Management</p>
        </div>
        <nav class="site-nav">
            <a href="index.php">Home</a>
            
            <a href="users.php">Users</a>
            <a href="properties.php">Properties</a>
            <a href="rentals.php">Rentals</a>
            <a href="payments.php">Payments</a>
            <a href="maintenance.php">Maintenance</a>
            <a href="reviews.php">Reviews</a>
            
            <?php
            session_start();
            if(isset($_SESSION['user_id'])) {
                echo "<span class='greeting'>Hello, {$_SESSION['name']}</span>";
                echo "<a class='auth' href='logout.php'>Logout</a>";
            } else {
                echo "<a class='auth' href='login.php'>Login</a>";
                echo "<a class='auth' href='register.php'>Register</a>";
            }
            ?>
        </nav>
    </div>
</header>
<main class="container">

<!-- Intro control script -->
<script>
    (function(){
        var overlay = document.getElementById('intro-overlay');
        var skip = document.getElementById('skip-intro');
        function hideOverlay(){
            if(!overlay) return;
            overlay.classList.add('hide');
            // after animation remove from flow
            setTimeout(function(){ if(overlay && overlay.parentNode) overlay.parentNode.removeChild(overlay); }, 800);
        }
        // Wait for full load so images & fonts are ready
        window.addEventListener('load', function(){
            // let the intro play for 2.2s then hide
            setTimeout(hideOverlay, 2200);
        });
        if(skip){ skip.addEventListener('click', hideOverlay); }
    })();
</script>