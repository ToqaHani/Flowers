<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php?tab=login");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ward - Checkout</title>

    <link rel="stylesheet" href="../components/navbar/navbar.css">
    <link rel="stylesheet" href="../Style/checkout.css">
</head>

<body>

    <?php include "../components/navbar/navbar.php"; ?>

    <main class="checkout-container">

        <h1>Checkout</h1>

        <div class="checkout-layout">

            <section class="checkout-details">

                <h2>Delivery Information</h2>

                <form id="checkout-form">

                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
                    </div>

                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" id="address" name="address" placeholder="Enter your address" required>
                    </div>

                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" placeholder="Enter your city" required>
                    </div>

                    <div class="form-group">
                        <label for="notes">Additional Notes</label>
                        <textarea id="notes" name="notes" placeholder="Any additional instructions..."></textarea>
                    </div>


                    <h2>Payment Method</h2>

                    <div class="paymentMethod">

                        <input type="radio" name="payment" id="credit" value="credit"
                            onchange="paymentMethod(this.value)" required>

                        <label for="credit">Credit Card</label>

                        <div id="creditDetails"></div>

                    </div>


                    <div class="paymentMethod">

                        <input type="radio" name="payment" id="cash" value="cash" onchange="paymentMethod(this.value)">

                        <label for="cash">Cash on Delivery</label>

                    </div>


                    <div class="paymentMethod">

                        <input type="radio" name="payment" id="insta" value="insta"
                            onchange="paymentMethod(this.value)">

                        <label for="insta">InstaPay</label>

                        <div id="instaDetails"></div>

                    </div>


                    <div id="checkout-message" class="checkout-message"></div>


                    <button type="submit" id="place-order-btn">
                        Place Order
                    </button>

                    <a href="cart.php" class="back-to-cart">
                        Back to Cart
                    </a>

                </form>

            </section>


            <section class="order-summary">

                <h2>Order Summary</h2>

                <div id="checkout-items"></div>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="checkout-subtotal">0.00 EGP</span>
                </div>

                <div class="summary-row">
                    <span>Shipping</span>
                    <span id="checkout-shipping">0.00 EGP</span>
                </div>

                <hr>

                <div class="summary-row total">
                    <span>Total</span>
                    <span id="checkout-total">0.00 EGP</span>
                </div>

            </section>

        </div>

    </main>


    <script src="../JS/cart/cart-utils.js"></script>
    <script src="../JS/checkout/copyText.js"></script>
    <script src="../JS/checkout/paymentMethod.js"></script>
    <script src="../JS/checkout/checkout.js"></script>

</body>

</html>