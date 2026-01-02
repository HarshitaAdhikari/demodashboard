<?php require('../conection.php');
error_reporting(1);
unset($_SESSION['passTokenSet']);
$randToken = rand(1111, 9999) . time() . date('s');
$_SESSION['passTokenSet'] = md5($randToken); ?>


<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>

    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon.png">
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        body {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
        }

        .custom-login-btn {
            width: 150px;
            height: 40px;
            font-size: 14px;
        }
    </style>
</head>

<body class="h-100">

    <div class="login-form-bg h-100 d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">

                            <!-- Logo -->
                            <div class="text-center mb-3">
                                <img src="assets/images/logo.png" alt="Rosella Logo" style="height:60px;">
                            </div>

                            <h4 class="text-center mb-4">Reset Your Password</h4>

                            <!-- FORM START -->
                            <form class="row g-3">

                                <div class="col-12">
                                    <label for="inputUserId" class="form-label">User ID</label>
                                    <input type="text" id="inputUserId" class="form-control"
                                        placeholder="Enter your User ID" required
                                        value="<?= isset($_COOKIE['memberUserId']) ? $_COOKIE['memberUserId'] : '' ?>">
                                </div>

                                <div class="col-12">
                                    <label for="inputEmailId" class="form-label">Email Address</label>
                                    <input type="email" id="inputEmailId" class="form-control"
                                        placeholder="Enter your email address" required
                                        value="<?= isset($_COOKIE['email_id']) ? $_COOKIE['email_id'] : '' ?>">
                                </div>

                                <div class="col-12 mt-3">
                                    <div class="d-grid gap-2 text-center">
                                        <button type="button" class="btn btn-primary" id="passSubmit"
                                            onclick="forgotPassValidate('<?= $_SESSION['passTokenSet'] ?>')">
                                            Reset Password
                                        </button>

                                        <button disabled style="display:none;" class="btn btn-primary loadingMore">
                                            Validating Data...
                                        </button>
                                        <div id="success" class="mt-3 text-center"></div>

                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="text-center mt-3">
                                        <p class="mb-0">
                                            Don't have an account yet?
                                            <a href="LoginAuth.php">Sign in here</a>
                                        </p>
                                    </div>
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

    <!-- custom.js -->
    <script src="custom.js"></script>

</body>

</html>