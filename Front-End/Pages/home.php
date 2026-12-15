<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ward Shop</title>

    <link rel="stylesheet" href="../components/navbar/navbar.css">
    <link rel="stylesheet" href="../Style/home.css">
</head>

<body>

    <?php include "../components/navbar/navbar.php"; ?>

    <main>

        <!-- Hero Section -->
        <section class="hero" id="home">

            <div class="hero-text">

                <p class="eyebrow">FLOWERS FOR EVERY FEELING</p>

                <h1>
                    Say it with<br>
                    <em>flowers.</em>
                </h1>

                <p class="description">
                    Some feelings are too beautiful for words.
                    Let our flowers speak for you.
                </p>

                <a href="shop.php" class="primary-btn">
                    Explore our flowers ↗️
                </a>

                <p class="small-note">
                    Fresh blooms, thoughtfully wrapped ♡
                </p>

            </div>

            <div class="image-note">
                Made with love
                <span>♡</span>
            </div>

        </section>


        <!-- Occasions Section -->
        <section class="occasion-feature section" id="categories">

            <div class="section-heading">

                <p class="eyebrow">FOR EVERY SPECIAL MOMENT</p>

                <h2>Made for your moments</h2>

                <p class="subtitle">
                    A little something for every reason to celebrate.
                </p>

            </div>


            <div class="occasion-grid">

                <!-- Birthday -->
                <a href="shop.php#birthday-collection" class="occasion-card">

                    <img src="../assets/Birthday.jpeg" alt="Birthday celebration">

                    <div class="occasion-caption">
                        <h3>Birthdays</h3>
                        <p>Make their day bloom ↗️</p>
                    </div>

                </a>


                <!-- Love & Romance -->
                <a href="shop.php#love-collection" class="occasion-card">

                    <img src="../assets/Love&Ramance.jpeg" alt="Romantic red roses">

                    <div class="occasion-caption">
                        <h3>Love & Romance</h3>
                        <p>For your special someone ↗️</p>
                    </div>

                </a>


                <!-- Graduation -->
                <a href="shop.php#graduation-collection" class="occasion-card">

                    <img src="../assets/Graduation.jpeg" alt="Graduation celebration">

                    <div class="occasion-caption">
                        <h3>Graduation</h3>
                        <p>Celebrate their success ↗️</p>
                    </div>

                </a>


                <!-- Just Because -->
                <a href="shop.php#just-because-collection" class="occasion-card">

                    <img src="../assets/JustBecause.jpeg" alt="Flowers for no special reason">

                    <div class="occasion-caption">
                        <h3>Just Because</h3>
                        <p>Because they deserve it ↗️</p>
                    </div>

                </a>


                <!-- Bouquets -->
                <a href="shop.php#bouquet-collection" class="occasion-card">

                    <img src="../assets/Bouquets.jpeg" alt="Beautiful bouquets">

                    <div class="occasion-caption">
                        <h3>Bouquets</h3>
                        <p>Find your kind of beautiful ↗️</p>
                    </div>

                </a>


                <!-- Flowers -->
                <a href="shop.php#flower-collection" class="occasion-card">

                    <img src="../assets/Flowers.jpeg" alt="Fresh flowers">

                    <div class="occasion-caption">
                        <h3>Flowers</h3>
                        <p>Find flowers that show you care ↗️</p>
                    </div>

                </a>

            </div>

        </section>


        <!-- Greeting Cards Section -->
        <section class="extras section">

            <div class="extra-card" id="cards">

                <div class="extra-image">

                    <img src="../assets/card.jpeg" alt="A handwritten greeting card">

                </div>


                <div class="extra-content">

                    <p class="eyebrow">WORDS FROM THE HEART</p>

                    <h2>
                        A message<br>
                        <em>just for them.</em>
                    </h2>

                    <p>
                        Add a personal note and make your gift unforgettable.
                    </p>

                    <a href="shop.php#cards-collection" class="secondary-btn">
                        Explore cards ↗️
                    </a>

                </div>

            </div>

        </section>


        <!-- Love Banner -->
        <section class="love-banner" id="about">

            <p class="eyebrow">A LITTLE NOTE FROM WARD</p>

            <h2>
                Flowers fade.<br>
                <em>Feelings stay.</em>
            </h2>

            <p>
                Every bouquet tells a story. Let yours be beautiful.
            </p>

            <a href="shop.php#flower-collection" class="primary-btn">
                Find your flowers ♡
            </a>

        </section>


        <!-- Features Section -->
        <section class="features">

            <div>
                <span>🌺</span>
                <strong>Fresh blooms</strong>
                <p>Picked with care</p>
            </div>

            <div>
                <span>🎀</span>
                <strong>Pretty packaging</strong>
                <p>Every detail matters</p>
            </div>

            <div>
                <span>♥️</span>
                <strong>Made with love</strong>
                <p>For the people you love</p>
            </div>

        </section>

    </main>


    <!-- Footer -->
    <footer>

        <a href="#home" class="logo">
            ward<span>.</span>
        </a>

        <p>
            Making ordinary days feel a little more beautiful.
        </p>

        <div class="footer-links">

            <a href="home.php">Home</a>

            <a href="shop.php">Shop</a>

            <a href="#categories">Categories</a>

            <a href="#cards">Cards</a>

            <a href="contactus.php">Contact us</a>

        </div>

        <small>
            © 2026 Ward Flowers. Made with love ♡
        </small>

    </footer>


    <!-- JavaScript -->
    <script src="../JS/cart/cart-utils.js"></script>

</body>

</html>