<?php

session_start();

$success = $_SESSION["success"] ?? "";
$error = $_SESSION["error"] ?? "";

unset($_SESSION["success"]);
unset($_SESSION["error"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Bloomy</title>
    <link rel="stylesheet" href="../Style/contactus.css">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">

        <a href="#" class="logo">
            <span>✿</span> Ward
        </a>

        <div class="nav-links">
            <a href="#">Home</a>
            <a href="#">Shop</a>
            <a href="#">About</a>
            <a href="#">Contact</a>
        </div>

        <div class="nav-icons">
            <a href="#">⌕</a>
            <a href="#">♡</a>
            <a href="#">🛒</a>
            <a href="#" class="login-btn">Login/Register</a>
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

            <div class="info-box">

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
                        <p>info@bloomy.com</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="icon">⌖</div>
                    <div>
                        <h4>Location</h4>
                        <p>Kafr Shokr, Egypt</p>
                    </div>
                </div>

            </div>

            <div class="social-links">
                <h4>Follow Us</h4>

                <a href="#">Instagram</a>
                <a href="#">Facebook</a>
                <a href="#">Pinterest</a>
            </div>

        </div>


        <!-- Right Side -->
        <div class="contact-form-section">

            <div class="form-container">

                <h2>Send us a Message</h2>
                <div id="form-message"></div>
                <?php if ($success != ""): ?>
                <div class="success-message">
                    <?= htmlspecialchars($success) ?>
                </div>
                <?php endif; ?>

                <?php if ($error != ""): ?>
                <div class="error-message">
                    <?= htmlspecialchars($error) ?>
                </div>
                <?php endif; ?>


                <form class="contact-form">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" placeholder="Your Name" required>

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Your Email" required>

                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" placeholder="Subject" required>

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
                <svg viewBox="0 0 180 420" xmlns="http://www.w3.org/2000/svg">
                    <path d="M90 420 C80 320 115 260 90 180 C75 120 100 70 90 10" fill="none" stroke="#87977B"
                        stroke-width="3" />

                    <path d="M90 300 C45 280 25 250 20 220
                             C65 220 90 250 90 300Z" fill="#A8B99A" />

                    <path d="M95 245 C130 220 150 185 155 160
                             C115 165 95 200 95 245Z" fill="#A8B99A" />

                    <path d="M85 365 C50 345 35 320 35 295
                             C70 300 85 330 85 365Z" fill="#A8B99A" />

                    <g transform="translate(90 40)">
                        <ellipse cx="0" cy="-20" rx="13" ry="25" fill="#E9B9C1" />
                        <ellipse cx="0" cy="20" rx="13" ry="25" fill="#E9B9C1" />
                        <ellipse cx="-20" cy="0" rx="25" ry="13" fill="#E9B9C1" />
                        <ellipse cx="20" cy="0" rx="25" ry="13" fill="#E9B9C1" />
                        <circle cx="0" cy="0" r="10" fill="#D5AC75" />
                    </g>

                    <g transform="translate(20 220)">
                        <ellipse cx="0" cy="-13" rx="9" ry="18" fill="#E8B4BE" />
                        <ellipse cx="0" cy="13" rx="9" ry="18" fill="#E8B4BE" />
                        <ellipse cx="-13" cy="0" rx="18" ry="9" fill="#E8B4BE" />
                        <ellipse cx="13" cy="0" rx="18" ry="9" fill="#E8B4BE" />
                        <circle cx="0" cy="0" r="7" fill="#D5AC75" />
                    </g>

                    <g transform="translate(155 160)">
                        <ellipse cx="0" cy="-13" rx="9" ry="18" fill="#E8B4BE" />
                        <ellipse cx="0" cy="13" rx="9" ry="18" fill="#E8B4BE" />
                        <ellipse cx="-13" cy="0" rx="18" ry="9" fill="#E8B4BE" />
                        <ellipse cx="13" cy="0" rx="18" ry="9" fill="#E8B4BE" />
                        <circle cx="0" cy="0" r="7" fill="#D5AC75" />
                    </g>
                </svg>
            </div>

        </div>

    </section>

    <script src="../JS/contactus/contact.js"></script>

</body>

</html>