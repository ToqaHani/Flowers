<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ward - Contact Us</title>

    <link rel="stylesheet" href="../components/navbar/navbar.css">
    <link rel="stylesheet" href="../Style/contactus.css">

</head>

<body>

    <!-- Navbar -->
    <?php include "../components/navbar/navbar.php"; ?>


    <!-- Contact Section -->
    <main class="contact-section">

        <div class="contact-form-container">

            <div class="contact-heading">

                <span class="section-label">WE'RE HERE TO HELP</span>

                <h1>Send us a Message</h1>

                <p>
                    Have a question or need assistance?
                    We'd love to hear from you.
                </p>

            </div>


            <form class="contact-form">

                <div class="form-row">

                    <div class="form-group">

                        <label for="name">Name</label>

                        <input type="text" id="name" name="name" placeholder="Your Name" maxlength="100" required>

                    </div>


                    <div class="form-group">

                        <label for="email">Email</label>

                        <input type="email" id="email" name="email" placeholder="Your Email" maxlength="150" required>

                    </div>

                </div>


                <div class="form-group">

                    <label for="subject">Subject</label>

                    <input type="text" id="subject" name="subject" placeholder="What is your message about?"
                        maxlength="200" required>

                </div>


                <div class="form-group">

                    <label for="message">Message</label>

                    <textarea id="message" name="message" rows="6" placeholder="Write your message here..."
                        required></textarea>

                </div>


                <button type="submit" class="send-btn">
                    Send Message
                    <span>→</span>
                </button>

            </form>

        </div>

    </main>


    <!-- Notification Popup -->
    <div class="popup-overlay" id="notificationPopup">

        <div class="popup-box">

            <div class="popup-icon" id="popupIcon">
                ✓
            </div>

            <h2 id="popupTitle">Message Sent!</h2>

            <p id="popupText">
                Your message has been sent successfully.
            </p>

            <button type="button" id="popupButton">
                OK
            </button>

        </div>

    </div>


    <!-- JavaScript -->
    <script src="../JS/contactus/contact.js"></script>

</body>

</html>