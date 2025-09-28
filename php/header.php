<?php
session_start();
$isLoggedIn = isset($_SESSION['username']);
$initials = $isLoggedIn ? strtoupper(substr($_SESSION['username'], 0, 1)) : '';
$username = $isLoggedIn ? $_SESSION['username'] : '';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="http://localhost/projetly/css/header.css">
    <!--Linkiing font awsome for icons-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
     <!--//Linkiing swiper for css-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <title></title>
</head>
<body>
<header>
    <nav class="navbar section-content">
        <a href="index.php" class="nav-logo">
            <h2 class="logo-text"><img src="http://localhost/projetly/photo/logo8.jpg" alt="logo" class="logo">Coffe&Go</h2>
        </a>
        <ul class="nav-menu">
            <button id="menu-close-button" class="fas fa-times"></button>
            <li class="nav-item">
                <a href="index.php#home" class="nav-link">Home</a>
            </li>
            <li class="nav-item">
                <a href="index.php#about" class="nav-link">About Us</a>
            </li>
            <li class="nav-item">
                <a href="menu.php" class="nav-link">Menu</a>
            </li>
            <li class="nav-item">
                <a href="index.php#testimonials" class="nav-link">Testimonials</a>
            </li>
            <li class="nav-item">
                <a href="index.php#gallery" class="nav-link">Gallery</a>
            </li>
            <li class="nav-item">
                <a href="#contact" class="nav-link">Contact</a>
            </li>
            <!--drop down list for login log out -->
            <li class="nav-item">
              <div class="profile-container">
                <div class="profile-icon-circle" onclick="toggleDropdown()">
                  <?php if ($isLoggedIn): ?>
                    <span class="initials-text">
                      <a href="#" class="nav-link"><?= $initials ?></a>
                    </span>
                  <?php else: ?>
                    <a href="#" class="nav-link">
                      <i class="fa-regular fa-user"></i>
                    </a>
                  <?php endif; ?>
                </div>
                <!-- Dropdown -->
                <div class="dropdown" id="dropdownMenu">
                  <?php if ($isLoggedIn): ?>
                    <div class="user-name"><?= htmlspecialchars($username) ?></div>
                    <a href="edit_profile.php"><i class="fa fa-user"></i> Profile</a>
                    <a href="settings.php"><i class="fa fa-cog"></i> Settings</a>
                    <a href="support.php"><i class="fa-regular fa-circle-question"></i> Help & Support</a>
                    <hr class="dropdown-divider">
                    <a href="logout.php" onclick="document.getElementById('dropdownMenu').classList.remove('show')">
                      <i class="fa fa-sign-out"></i> Logout
                    </a>
                  <?php else: ?>
                    <a href="login_register.php#login"><i class="fa fa-sign-in"></i> Login</a>
                    <a href="login_register.php#register"><i class="fa fa-user-plus"></i> Register</a>
                  <?php endif; ?>
                </div>
              </div>
            </li>
            <li class="nav-item">
                <div class="cart">
                  <!-- Cart button to toggle cart display -->
                  <button id="orderButton" class="cart"><i class="fa-solid fa-cart-shopping"></i></button>
                </div>
            </li> 
        </ul>
  <button id="menu-open-button" class="fas fa-bars"></button>
    </nav>
</header>
<script src="http://localhost/projetly/js/dropdown.js"></script>
<script src="http://localhost/projetly/js/login_register.js"></script>
<script src="http://localhost/projetly/js/index.js"></script>
<script src="http://localhost/projetly/js/cart.js"></script>
<script src="http://localhost/projetly/js/popup.js"></script>
</body>
</html>