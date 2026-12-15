<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ward - Shop</title>
    <link rel="stylesheet" href="../components/navbar/navbar.css">
    <link rel="stylesheet" href="../Style/shop.css">
</head>

<body>
    <!-- Announcement -->
    <?php include "../components/navbar/navbar.php";?>
    <main>
        <!-- Page Hero -->
        <section class="page-hero">
            <p class="eyebrow">A WORLD IN BLOOM</p>
            <h1>Meet your <em>favorite flowers.</em></h1>
            <p>
                From timeless roses to delicate seasonal blooms,
                find the flowers that speak your language.
            </p>
            <!-- Search -->
            <form class="search-box" id="search-form">
                <span>⌕</span>
                <input type="search" id="search-input" placeholder="Search for a flower..." autocomplete="off">
                <button type="submit">Search</button>
                <div id="search-suggestions" class="search-suggestions">
                </div>
            </form>
        </section>

        <!-- Flowers Collection -->
        <section class="collection section" id="flower-collection">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">THE FLOWER LIBRARY</p>
                    <h2>
                        Find your kind of <em>beautiful.</em>
                    </h2>
                </div>
                <p class="collection-note">
                    Prices shown per stem
                </p>
            </div>
            <div class="flower-grid">
                <!-- Flowers will be loaded from database -->
            </div>
        </section>
        <!-- Bouquets Collection -->
        <section class="collection section" id="bouquet-collection">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">THE BOUQUETS LIBRARY</p>
                    <h2>
                        Find your kind of <em>beautiful.</em>
                    </h2>
                </div>
                <p class="collection-note">
                    Discover our beautiful bouquets
                </p>
            </div>
            <div class="bouquet">
                <!-- Bouquets will be loaded from database -->
            </div>
        </section>


        <!-- Birthday Collection -->
        <section class="collection section" id="birthday-collection">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">THE BIRTHDAY BOUQUETS LIBRARY</p>
                    <h2>
                        Find your beautiful
                        <em>birthday flowers, big smiles.</em>
                    </h2>
                </div>
                <p class="collection-note">
                    Celebrate special moments
                </p>
            </div>
            <div class="bouquet">
                <!-- Birthday products will be loaded from database -->
            </div>
        </section>
        <!-- Love Collection -->
        <section class="collection section" id="love-collection">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">THE LOVE ♡ BOUQUETS LIBRARY</p>
                    <h2>
                        Find your kind of <em>love ♡.</em>
                    </h2>
                </div>
                <p class="collection-note">
                    Flowers made with love
                </p>
            </div>

            <div class="bouquet">
                <!-- Love products will be loaded from database -->
            </div>

        </section>


        <!-- Graduation Collection -->
        <section class="collection section" id="graduation-collection">

            <div class="section-heading">

                <div>

                    <p class="eyebrow">THE GRADUATION BOUQUETS LIBRARY</p>

                    <h2>
                        Find your kind of <em>proud.</em>
                    </h2>

                </div>

                <p class="collection-note">
                    Celebrate every achievement
                </p>

            </div>

            <div class="bouquet">
                <!-- Graduation products will be loaded from database -->
            </div>

        </section>


        <!-- Just Because Collection -->
        <section class="collection section" id="just-because-collection">

            <div class="section-heading">

                <div>

                    <p class="eyebrow">
                        BOUQUETS FOR NO REASON, JUST BECAUSE
                    </p>

                    <h2>
                        Just because they are on your
                        <em>mind.</em>
                    </h2>

                </div>

                <p class="collection-note">
                    Make an ordinary day special
                </p>

            </div>

            <div class="bouquet">
                <!-- Just Because products will be loaded from database -->
            </div>

        </section>


        <!-- Cards Collection -->
        <section class="collection section" id="cards-collection">

            <div class="section-heading">

                <div>

                    <p class="eyebrow">THE CARDS LIBRARY</p>

                    <h2>
                        Write your beautiful <em>words.</em>
                    </h2>

                </div>

                <p class="collection-note">
                    A little message means a lot
                </p>

            </div>

            <div class="bouquet">
                <!-- Cards will be loaded from database -->
            </div>

        </section>


        <!-- Closing Section -->
        <section class="closing">

            <p class="eyebrow">YOUR FLOWERS, YOUR STORY</p>

            <h2>
                Every bloom means <em>something.</em>
            </h2>

            <p>
                Find the perfect flowers to make an ordinary day feel special.
            </p>

            <a href="#bouquet-collection" class="primary-btn">
                Explore ready-made bouquets ↗️
            </a>

        </section>

    </main>


    <!-- Footer -->
    <footer>

        <a href="#home" class="logo">ward<span>.</span></a>
        <p>Making ordinary days feel a little more beautiful.</p>
        <div class="footer-links">
            <a href="home.php">Home</a>
            <a href="shop.php">Shop</a>
            <a href="#categories">Categories</a>
            <a href="#cards">Cards</a>
            <a href="contactus.php">Contact us</a>
        </div>
        <small>© 2026 Ward Flowers. Made with love ♡</small>
    </footer>


    <!-- JavaScript Files -->
    <script src="../JS/cart/cart-utils.js"></script>
    <script src="../JS/shop/shop.js"></script>

</body>

</html>