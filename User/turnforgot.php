<?php 
require('../conection.php');
error_reporting(1);
session_start();
unset($_SESSION['passTokenSet']);

// Generate a secure session token
$randToken = rand(1111, 9999) . time() . date('s');
$_SESSION['passTokenSet'] = md5($randToken);

// Get cookies safely
$memberUserId = isset($_COOKIE['memberUserId']) ? htmlspecialchars($_COOKIE['memberUserId'], ENT_QUOTES, 'UTF-8') : '';
$emailId = isset($_COOKIE['email_id']) ? htmlspecialchars($_COOKIE['email_id'], ENT_QUOTES, 'UTF-8') : '';
?>
<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password</title>

    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon.png">
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        body {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
            background-color: #f2f2f2;
        }

        .login-card {
            border-radius: 10px;
            overflow: hidden;
        }

        .loadingMore {
            display: none;
        }

        .form-control {
            background-color: #fff0;
            color: #000000ff;
        }

        .remember-me {
            display: flex;
            align-items: center;
        }

        .remember-me input {
            margin-right: 10px;
        }
    </style>
</head>

<body class="h-100">

    <div class="login-form-bg h-100 d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card shadow-sm login-card">
                        <div class="card-body p-4">

                            <!-- Logo -->
                            <div class="text-center mb-3">
                                <img src="assets/images/logo.png" alt="Rosella Logo" style="height:60px;">
                            </div>

                            <h4 class="text-center mb-4">Reset Your Password</h4>

                            <!-- FORM START -->
                            <form class="row g-3" id="forgotPassForm" onsubmit="return false;">

                                <!-- User ID -->
                                <div class="col-12">
                                    <label for="inputUserId" class="form-label">User ID</label>
                                    <input type="text" class="form-control" id="inputUserId" name="inputUserId"
                                        placeholder="Enter your username" required
                                        value="<?= $memberUserId ?>">
                                </div>

                                <!-- Email -->
                                <div class="col-12">
                                    <label for="inputEmailId" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="inputEmailId" name="inputEmailId"
                                        placeholder="Enter your email address" required
                                        value="<?= $emailId ?>">
                                </div>

                         
                               

                                <!-- Buttons -->
                                <div class="col-12 d-grid gap-2 text-center">
                                    <button type="button" class="btn btn-primary" id="passSubmit"
                                        onclick="forgotTrnPassValidate('<?= $_SESSION['passTokenSet'] ?>')">
                                        Reset Password
                                    </button>
                                    <button type="button" disabled class="btn btn-primary loadingMore">
                                        Validating Data...
                                    </button>
                                </div>

                                <!-- Message / Success -->
                                <div class="col-12 mt-3 text-center">
                                    <div id="success"></div>
                                </div>

                                <!-- Sign-in Link -->
                                <div class="col-12 text-center mt-3">
                                    <p class="mb-0">
                                        Don't have an account yet?
                                        <a href="LoginAuth.php">Sign in here</a>
                                    </p>
                                </div>

                            </form>
                            <!-- FORM END -->

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Custom JS -->
    <script src="custom.js"></script>

</body>

</html>
