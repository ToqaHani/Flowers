<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Ward</title>

    <link rel="stylesheet" href="../Style/contactus.css">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">

        <a href="home.html" class="logo">
            <span>✿</span> Ward
        </a>

        <div class="nav-links">
            <a href="home.html">Home</a>
            <a href="shop.html">Shop</a>
            <a href="home.html#about">About</a>
            <a href="contactus.php">Contact</a>
        </div>

        <div class="nav-icons">
            <a href="shop.html">⌕</a>
            <a href="cart.html">♡</a>
            <a href="cart.html">🛒</a>
            <a href="auth.html" class="login-btn">Login/Register</a>
        </div>

    </nav>


    <!-- Contact Section -->
    <section class="contact-section">

        <!-- Left Side -->
        <div class="contact-info">

            <h2>Get in Touch</h2>

            <p class="info-text">
                We'd love to hear from you.
                Feel free to contact us anytime!
            </p>

            <div class="info-item">
                <div class="icon">☎</div>

                <div>
                    <h4>Phone</h4>
                    <p>+20 123 456 789</p>
                </div>
            </div>

            <div class="info-item">
                <div class="icon">✉</div>

                <div>
                    <h4>Email</h4>
                    <p>info@ward.com</p>
                </div>
            </div>

            <div class="info-item">
                <div class="icon">⌖</div>

                <div>
                    <h4>Location</h4>
                    <p>Kafr Shokr, Egypt</p>
                </div>
            </div>

            <div class="social-links">

                <h4>Follow Us</h4>

                <a href="#" target="_blank">Instagram</a>
                <a href="#" target="_blank">Facebook</a>
                <a href="#" target="_blank">Pinterest</a>

            </div>

        </div>


        <!-- Right Side -->
        <div class="contact-form-section">

            <div class="form-container">

                <h2>Send us a Message</h2>

                <div id="form-message" aria-live="polite"></div>

                <form class="contact-form">

                    <label for="name">Name</label>

                    <input type="text" id="name" name="name" placeholder="Your Name" maxlength="100" required>


                    <label for="email">Email</label>

                    <input type="email" id="email" name="email" placeholder="Your Email" maxlength="150" required>


                    <label for="subject">Subject</label>

                    <input type="text" id="subject" name="subject" placeholder="Subject" maxlength="200" required>


                    <label for="message">Message</label>

                    <textarea id="message" name="message" rows="4" placeholder="Write your message..."
                        required></textarea>


                    <button type="submit">
                        Send Message
                    </button>

                </form>

            </div>


            <!-- Flower Decoration -->
            <div class="flower-decoration">

                <!-- احتفظي هنا بنفس SVG الموجود في ملفك القديم -->

            </div>

        </div>

    </section>


    <!-- JavaScript -->
    <script src="../JS/contactus/contact.js"></script>

</body>

</html>