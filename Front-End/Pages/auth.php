<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="stylesheet" href="../bootstrap-5.3.9-dist/css/bootstrap.css" />
    <link rel="stylesheet" href="../Style/auth.css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <title>Ward - Login</title>
</head>

<body>

    <div class="row">

        <!-- Left Side: Image -->
        <div class="col-md-5" style="padding: 0;">

            <div class="welcome-section">
            </div>

        </div>


        <!-- Right Side: Login Form -->
        <div class="col-md-7" style="padding: 0;">

            <div class="login-section">

                <!-- Tabs -->
                <div class="tabs">

                    <button id="login-tab" class="active">Login</button>

                    <button id="signup-tab">Register</button>

                </div>


                <!-- Login Form -->
                <form id="login-form" class="form-section" action="" method="post">

                    <h2>Welcome Back!</h2>

                    <p>Login to your account</p>


                    <div class="mb-3">

                        <label for="login-email" class="form-label">
                            Email Address
                        </label>

                        <input type="email" id="login-email" name="email" class="form-control"
                            placeholder="Enter your email" required />

                        <div class="field-error" id="login-email-error"></div>

                    </div>


                    <div class="mb-3">

                        <label for="login-password" class="form-label">
                            Password
                        </label>

                        <div class="password-wrapper">

                            <input type="password" id="login-password" name="password" class="form-control"
                                placeholder="Enter your password" required />

                            <button type="button" class="toggle-password" data-target="login-password"
                                aria-label="Show password">

                                <i class="fa-solid fa-eye"></i>

                            </button>

                        </div>

                        <div class="field-error" id="login-password-error"></div>

                    </div>


                    <button type="submit" class="btn btn-primary w-100">
                        Login
                    </button>

                </form>



                <!-- Sign Up Form -->
                <form id="signup-form" class="form-section" action="" method="post">

                    <h2>Create Account</h2>

                    <p>Join Ward</p>


                    <div class="mb-3">

                        <label for="signup-name" class="form-label">
                            Full Name
                        </label>

                        <input type="text" id="signup-name" name="full_name" class="form-control"
                            placeholder="Enter your full name" required />

                        <div class="field-error" id="signup-name-error"></div>

                    </div>


                    <div class="mb-3">

                        <label for="signup-email" class="form-label">
                            Email Address
                        </label>

                        <input type="email" id="signup-email" name="email" class="form-control"
                            placeholder="Enter your email" required />

                        <div class="field-error" id="signup-email-error"></div>

                    </div>


                    <div class="mb-3">

                        <label for="signup-password" class="form-label">
                            Password
                        </label>

                        <div class="password-wrapper">

                            <input type="password" id="signup-password" name="password" class="form-control"
                                placeholder="Create a password" minlength="8" required />

                            <button type="button" class="toggle-password" data-target="signup-password"
                                aria-label="Show password">

                                <i class="fa-solid fa-eye"></i>

                            </button>

                        </div>

                        <div class="field-error" id="signup-password-error"></div>

                    </div>


                    <div class="mb-3">

                        <label for="confirm-password" class="form-label">
                            Confirm Password
                        </label>

                        <div class="password-wrapper">

                            <input type="password" id="confirm-password" name="confirm_password" class="form-control"
                                placeholder="Confirm your password" minlength="8" required />

                            <button type="button" class="toggle-password" data-target="confirm-password"
                                aria-label="Show password">

                                <i class="fa-solid fa-eye"></i>

                            </button>

                        </div>

                        <div class="field-error" id="confirm-password-error"></div>

                    </div>


                    <button type="submit" class="btn btn-primary w-100">
                        Register
                    </button>

                </form>

            </div>

        </div>

    </div>


    <script src="../bootstrap-5.3.9-dist/js/bootstrap.bundle.js"></script>

    <script src="../JS/myprofile-auth/auth.js"></script>

</body>

</html>