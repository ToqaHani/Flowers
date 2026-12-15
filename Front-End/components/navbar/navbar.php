<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
$fullName = $_SESSION['full_name'] ?? '';

// Get current page name
$currentPage = strtolower(basename($_SERVER['PHP_SELF']));

// Pages that use the simplified navbar
$simplifiedPages = [
    'productdetails.php',
    'checkout.php',
    'myorders.php'
];

$isSimplified = in_array($currentPage, $simplifiedPages);

?>

<header>

    <a href="home.php" class="logo">Ward <span>.</span></a>

    <?php if ($isSimplified): ?>

    <!-- Navbar for Product Details, Checkout and My Orders -->
    <nav>
        <a href="home.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="cart.php">My Cart</a>
        <a href="contactus.php">Contact Us</a>
    </nav>

    <?php else: ?>

    <!-- Default Navbar -->
    <nav>
        <a href="home.php">Home</a>
        <a href="shop.php">Shop</a>

        <?php if ($currentPage === 'shop.php'): ?>

        <a href="#flower-collection">Categories</a>
        <a href="#cards-collection">Cards</a>

        <?php else: ?>

        <a href="home.php#categories">Categories</a>
        <a href="home.php#cards">Cards</a>

        <?php endif; ?>

        <a href="contactus.php">Contact Us</a>
    </nav>

    <?php endif; ?>

    <div class="header-actions">

        <?php if ($isLoggedIn): ?>

        <a href="myprofile.html" class="profile-link">
            ♡ <?php echo htmlspecialchars($fullName); ?>
        </a>

        <?php else: ?>

        <a href="auth.html" class="auth-btn">Login</a>

        <a href="auth.html?tab=register" class="auth-btn signup-btn">
            Register
        </a>

        <?php endif; ?>

        <a href="cart.php" class="cart">
            ♡ My Cart <span id="cart-count">0</span>
        </a>

    </div>

</header>