<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = ($_SESSION['user_role'] ?? '') === 'admin';
$fullName = $_SESSION['full_name'] ?? '';

// Get current page name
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

?>

<header>

    <a href="home.php" class="logo">Ward <span>.</span></a>

    <nav>

        <?php if ($isAdmin): ?>
        <a href="../Admin/dashboard.php">Dashboard</a>
        <?php endif; ?>

        <a href="home.php">Home</a>
        <a href="shop.php">Shop</a>

        <?php if (!$isSimplified): ?>

        <?php if ($currentPage === 'shop.php'): ?>

        <a href="#flower-collection">Categories</a>
        <a href="#cards-collection">Cards</a>

        <?php else: ?>

        <a href="home.php#categories">Categories</a>
        <a href="home.php#cards">Cards</a>

        <?php endif; ?>

        <?php endif; ?>

        <a href="contactus.php">Contact Us</a>

    </nav>

    <div class="header-actions">

        <?php if ($isLoggedIn): ?>

        <a href="myprofile.php" class="profile-link">
            ♡ <?php echo htmlspecialchars($fullName); ?>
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