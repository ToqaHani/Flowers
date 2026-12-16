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
    <title>Shopping Cart | Ward</title>

    <link rel="stylesheet" href="../components/navbar/navbar.css">
    <link rel="stylesheet" href="../Style/cart.css">
</head>

<body>

    <!-- Navbar -->
    <?php include "../components/navbar/navbar.php"; ?>

    <!-- Cart Page -->
    <main class="cart-container">

        <h1>Your Cart</h1>

        <div class="cart-layout">

            <!-- Products -->
            <section class="cart-products">

                <div class="cart-header">
                    <span>Product</span>
                    <span>Price</span>
                    <span>Quantity</span>
                    <span>Total</span>
                    <span></span>
                </div>

                <div id="cart-items">
                    <!-- Products will be added using JavaScript -->
                </div>

                <div id="empty-cart" class="empty-cart" hidden>

                    <h2>Your Cart Is Empty</h2>

                    <p>You haven't added any flowers yet.</p>

                    <a href="shop.php">
                        Continue Shopping
                    </a>

                </div>

                <a href="shop.php" class="continue-shopping">
                    ← Continue Shopping
                </a>

            </section>

            <!-- Order Summary -->
            <aside class="order-summary">

                <h2>Order Summary</h2>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <strong id="subtotal">0 EGP</strong>
                </div>

                <div class="summary-row">
                    <span>Shipping</span>
                    <strong id="shipping">0 EGP</strong>
                </div>

                <div class="divider"></div>

                <div class="summary-row total-row">
                    <span>Total</span>
                    <strong id="total">0 EGP</strong>
                </div>

                <p class="shipping-note">
                    Shipping fees are calculated for this demo.
                </p>

                <button id="checkout" class="checkout-btn" type="button">
                    Proceed to Checkout →
                </button>

                <p class="secure">
                    ♡ Secure Checkout
                </p>

            </aside>

        </div>

    </main>

    <!-- JavaScript -->
    <script src="../JS/cart/cart-utils.js"></script>
    <script src="../JS/cart/cart.js"></script>

</body>

</html>