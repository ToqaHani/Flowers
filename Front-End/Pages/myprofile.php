<?php
session_start();

// Check if user is logged in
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

    <title>My Profile | Ward</title>

    <link rel="stylesheet" href="../bootstrap-5.3.9-dist/css/bootstrap.css">
    <link rel="stylesheet" href="../components/navbar/navbar.css">
    <link rel="stylesheet" href="../Style/myprofile_auth.css">
</head>

<body>

    <!-- Navbar -->
    <?php include "../components/navbar/navbar.php"; ?>


    <!-- Profile Container -->
    <div class="container-fluid profile-container">

        <div class="row">

            <!-- Sidebar -->
            <div class="col-md-3 sidebar">

                <div class="text-center mb-4">

                    <h5 id="sidebarName" class="mt-2">
                        Loading...
                    </h5>

                    <p id="sidebarEmail"></p>

                </div>


                <ul class="list-unstyled">

                    <li class="active">
                        <a href="myprofile.php">
                            👤 My Profile
                        </a>
                    </li>

                    <li>
                        <a href="myorders.php">
                            🛍️ My Orders
                        </a>
                    </li>

                    <li>
                        <a href="#" class="disabled-link" aria-disabled="true" onclick="return false;">
                            📍 Addresses
                        </a>
                    </li>

                    <li>
                        <a href="#" class="disabled-link" aria-disabled="true" onclick="return false;">
                            🔒 Change Password
                        </a>
                    </li>

                    <li>
                        <a href="#" onclick="logout(); return false;">
                            ↪ Logout
                        </a>
                    </li>

                </ul>

            </div>


            <!-- Profile Content -->
            <div class="col-md-9 profile-content">

                <h3 class="mb-4">
                    Edit Profile
                </h3>


                <form id="profileForm">

                    <!-- Full Name -->
                    <div class="mb-3">

                        <label for="fullName" class="form-label">
                            Full Name
                        </label>

                        <input required type="text" class="form-control" id="fullName" name="full_name"
                            placeholder="Enter your full name" maxlength="100" autocomplete="name">

                    </div>


                    <!-- Email -->
                    <div class="mb-3">

                        <label for="email" class="form-label">
                            Email Address
                        </label>

                        <input required type="email" class="form-control" id="email" name="email"
                            placeholder="Enter your email" maxlength="150" autocomplete="email">

                    </div>


                    <!-- Phone -->
                    <div class="mb-3">

                        <label for="phone" class="form-label">
                            Phone Number
                        </label>

                        <input required type="tel" class="form-control" id="phone" name="phone"
                            placeholder="01XXXXXXXXX" pattern="01[0125][0-9]{8}" maxlength="11" minlength="11"
                            inputmode="numeric" autocomplete="tel">

                    </div>


                    <!-- Address -->
                    <div class="mb-3">

                        <label for="address" class="form-label">
                            Address
                        </label>

                        <input required type="text" class="form-control" id="address" name="address"
                            placeholder="Enter your address" maxlength="255" autocomplete="street-address">

                    </div>


                    <!-- Save Button -->
                    <button type="submit" class="btn save-btn" id="saveProfileBtn">
                        Save Changes
                    </button>


                    <!-- Message -->
                    <p id="message" class="mt-3" role="status" aria-live="polite"></p>

                </form>

            </div>

        </div>

    </div>


    <!-- JavaScript -->
    <script src="../JS/myprofile-auth/my-profile.js" defer></script>

</body>

</html>