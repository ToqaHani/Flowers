<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ward - Product</title>
    <link rel="stylesheet" href="../components/navbar/navbar.css">

    <link rel="stylesheet" href="../Style/product_details.css">

    <script src="../JS/cart/cart-utils.js" defer></script>
    <script src="../JS/product-details/products.js" defer></script>
</head>

<body>
    <?php include "../components/navbar/navbar.php"; ?>

    <main>

        <section class="product-details">

            <div class="product-image">

                <img id="product-image" src="" alt="Product">

            </div>


            <div class="product-info">

                <p class="eyebrow" id="product-category">
                    THE FLOWER COLLECTION
                </p>


                <h1 id="product-name">
                    Product Name
                </h1>


                <p class="product-category" id="product-family">
                </p>


                <p class="product-description" id="product-description">
                    Product description
                </p>


                <p class="product-stock" id="product-stock" aria-live="polite">
                </p>


                <div class="product-price" id="product-price">
                    0 EGP
                </div>


                <div class="quantity-box">

                    <label for="quantity">Quantity</label>

                    <div class="quantity-control">

                        <button type="button" id="minus">
                            −
                        </button>

                        <span id="quantity">1</span>

                        <button type="button" id="plus">
                            +
                        </button>

                    </div>

                </div>


                <button class="add-cart-btn" type="button">
                    ♡ Add to Cart
                </button>


                <a href="shop.php" class="continue-shopping">← Continue Shopping</a>



                <div class="product-note">

                    <p>♡ Carefully selected fresh flowers</p>

                    <p>♡ Made with love, just for you</p>

                </div>

            </div>

        </section>

    </main>


    <footer>

        <a href="home.html" class="logo">
            Ward<span>.</span>
        </a>

        <p>
            Making ordinary days feel a little more beautiful.
        </p>

        <small>
            © 2026 Ward Flowers. Made with love ♡
        </small>

    </footer>

</body>

</html>