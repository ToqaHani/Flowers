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
    <link rel="stylesheet" href="../Style/myprofile.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

    <!-- Navbar -->
    <?php include "../components/navbar/navbar.php"; ?>

    <div class="container profile-container">

        <div class="row">

            <div class="col-12 profile-content">

                <h3 class="mb-4">My Profile</h3>

                <!-- Profile Form -->
                <form id="profileForm" novalidate>

                    <!-- Personal Information -->
                    <h5 class="section-title">
                        Personal Information
                    </h5>

                    <div class="mb-3">
                        <label for="fullName" class="form-label">
                            Full Name
                        </label>

                        <input type="text" class="form-control" id="fullName" name="full_name"
                            placeholder="Enter your full name" maxlength="100" autocomplete="name" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Email Address
                        </label>

                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email"
                            maxlength="150" autocomplete="email" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">
                            Phone Number
                        </label>

                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="01XXXXXXXXX"
                            pattern="01[0125][0-9]{8}" maxlength="11" minlength="11" inputmode="numeric"
                            autocomplete="tel" disabled>
                    </div>

                    <!-- Address Information -->
                    <h5 class="section-title mt-4">
                        Address Information
                    </h5>

                    <div class="mb-3">
                        <label for="city" class="form-label">
                            City
                        </label>

                        <input type="text" class="form-control" id="city" name="city" placeholder="Enter your city"
                            maxlength="100" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">
                            Address
                        </label>

                        <input type="text" class="form-control" id="address" name="address"
                            placeholder="Enter your address" maxlength="255" autocomplete="street-address" disabled>
                    </div>

                    <!-- Buttons -->
                    <div class="profile-buttons mt-4">

                        <button type="button" class="btn edit-btn" id="editProfileBtn">
                            Edit Profile
                        </button>

                        <button type="button" class="btn password-btn" id="openPasswordPopup">
                            Change Password
                        </button>

                        <button type="submit" class="btn save-btn" id="saveProfileBtn" hidden>
                            Save Changes
                        </button>

                        <button type="button" class="btn cancel-btn" id="cancelProfileBtn" hidden>
                            Cancel
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    <!-- Change Password Popup -->
    <div class="password-overlay" id="passwordPopup">

        <div class="password-popup">

            <button type="button" class="close-popup" id="closePasswordPopup">
                &times;
            </button>

            <h4>Change Password</h4>

            <p>Update your account password</p>

            <form id="passwordForm">

                <!-- Current Password -->
                <div class="mb-3">

                    <label for="currentPassword" class="form-label">
                        Current Password
                    </label>

                    <div class="password-input-wrapper">

                        <input type="password" class="form-control" id="currentPassword" name="current_password"
                            required autocomplete="current-password">

                        <button type="button" class="toggle-password" data-target="currentPassword"
                            aria-label="Show password">

                            <i class="fa-solid fa-eye"></i>

                        </button>

                    </div>

                </div>


                <!-- New Password -->
                <div class="mb-3">

                    <label for="newPassword" class="form-label">
                        New Password
                    </label>

                    <div class="password-input-wrapper">

                        <input type="password" class="form-control" id="newPassword" name="new_password" minlength="8"
                            required autocomplete="new-password">

                        <button type="button" class="toggle-password" data-target="newPassword"
                            aria-label="Show password">

                            <i class="fa-solid fa-eye"></i>

                        </button>

                    </div>

                </div>


                <!-- Confirm New Password -->
                <div class="mb-3">

                    <label for="confirmPassword" class="form-label">
                        Confirm New Password
                    </label>

                    <div class="password-input-wrapper">

                        <input type="password" class="form-control" id="confirmPassword" name="confirm_password"
                            minlength="8" required autocomplete="new-password">

                        <button type="button" class="toggle-password" data-target="confirmPassword"
                            aria-label="Show password">

                            <i class="fa-solid fa-eye"></i>

                        </button>

                    </div>

                </div>


                <button type="submit" class="btn save-btn w-100" id="changePasswordBtn">
                    Change Password
                </button>

            </form>

        </div>

    </div>


    <!-- Success / Error Result Popup -->
    <div class="result-overlay" id="resultPopup">

        <div class="result-popup">

            <div class="result-icon" id="resultIcon">
                ✓
            </div>

            <h4 id="resultTitle">
                Success!
            </h4>

            <p id="resultText"></p>

            <button type="button" id="closeResultPopup">
                OK
            </button>

        </div>

    </div>


    <!-- JavaScript -->
    <script src="../JS/myprofile-auth/my-profile.js" defer></script>

</body>

</html>