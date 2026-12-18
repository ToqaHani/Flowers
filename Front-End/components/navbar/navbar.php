<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = ($_SESSION['user_role'] ?? '') === 'admin';
$fullName = $_SESSION['full_name'] ?? '';

$currentPage = strtolower(basename($_SERVER['PHP_SELF']));

// Pages that use the simplified navbar
$simplifiedPages = [
    'product-details.php',
    'productdetails.php',
    'checkout.php',
    'myorders.php',
    'contactus.php',
    'cart.php'
];

$isSimplified = in_array($currentPage, $simplifiedPages);

// Hide Profile link only on My Profile page
$isProfilePage = ($currentPage === 'myprofile.php');

// Check if current page is Shop
$isShopPage = ($currentPage === 'shop.php');
$isHomePage=($currentPage === 'home.php')
?>

<header>

    <a href="home.php" class="logo">Ward <span>.</span></a>

    <nav>

        <?php if ($isAdmin): ?>
        <a href="admindashboard.php">Dashboard</a>
        <?php endif; ?>

        <a href="home.php">Home</a>

        <a href="shop.php">Shop</a>

        <?php if ($isShopPage || $isHomePage): ?>
        <a href="home.php#categories">Categories</a>
        <a href="home.php#cards">Cards</a>
        <?php endif; ?>

        <?php if ($currentPage !== 'contactus.php'): ?>
        <a href="contactus.php">Contact Us</a>
        <?php endif; ?>

        <?php if ($isLoggedIn && $currentPage !== 'myorders.php'): ?>
        <a href="myorders.php">My Orders</a>
        <?php endif; ?>

    </nav>

    <div class="header-actions">

        <?php if ($isLoggedIn): ?>

        <?php if (!$isProfilePage): ?>
        <a href="myprofile.php" class="profile-link">
            ♡ <?php echo htmlspecialchars($fullName); ?>
        </a>
        <?php endif; ?>

        <a href="#" class="logout-btn" onclick="logout(); return false;">
            Logout
        </a>

        <?php else: ?>

        <a href="auth.php?tab=login" class="auth-btn">Login</a>

        <a href="auth.php?tab=register" class="auth-btn signup-btn">
            Register
        </a>

        <?php endif; ?>

        <?php if ($currentPage !== 'cart.php'): ?>
        <a href="cart.php" class="cart">
            ♡ My Cart <span id="cart-count">0</span>
        </a>
        <?php endif; ?>

    </div>

</header>

<script src="../components/logout/logout.js"></script>