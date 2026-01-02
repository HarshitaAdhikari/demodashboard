<!DOCTYPE html>
<html lang="en" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>

    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon.png">
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- FontAwesome (for eye icon) -->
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
                        <div class="text-center mb-4">
                            <img src="assets/images/logo.png" alt="Rosella Logo" style="height:60px;">
                        </div>

                        <h4 class="text-center mb-4">Login to Your Account</h4>

                        <form class="row g-3" onsubmit="return false;">

                            <!-- User ID -->
                            <div class="col-12">
                                <label class="form-label">User ID</label>
                                <input type="text" class="form-control" id="inputUserId" value="ZT22744"
                                       placeholder="Enter User ID" required
                                       value="<?php echo isset($_COOKIE['memberUserId']) ? htmlspecialchars($_COOKIE['memberUserId']) : ''; ?>">
                            </div>

                            <!-- Password -->
                            <div class="col-12">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="inputPassword" value="123456"
                                           placeholder="Enter Password">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i id="eyeIcon" class="fa fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Captcha -->
                            <div class="col-12">
                                <label class="form-label fw-bold">Captcha</label>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <canvas id="captchaCanvas" width="140" height="40"
                                            class="rounded shadow-sm bg-light"></canvas>
                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                            onclick="generateCaptcha()">↻</button>
                                </div>
                                <input type="text" class="form-control" id="captchaInput"
                                       placeholder="Enter Captcha" required>
                            </div>

                            <!-- Links -->
                            <div class="col-6">
                                <a href="authPassRecovery.php">Forgot Password?</a>
                            </div>
                            <div class="col-6 text-end">
                                <a href="turnforgot.php">Transaction Password?</a>
                            </div>

                            <!-- Login Button -->
                            <div class="col-12 text-center mt-3">
                                <button type="button"
                                        class="btn btn-primary custom-login-btn"
                                        id="loginSubmit"
                                        onclick="if(validateCaptcha()){LoginValidate();}">
                                    Login
                                </button>

                                <button disabled style="display:none"
                                        class="btn btn-warning w-100 loadingMore mt-2">
                                    Validating Data...
                                </button>

                                <div id="success" class="mt-3 text-center"></div>
                            </div>

                            <!-- Signup -->
                            <div class="col-12 text-center mt-3">
                                <p class="mb-0">
                                    Don't have an account?
                                    <a href="../authUserRegister" class="text-primary">Sign up here</a>
                                </p>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- jQuery (MANDATORY) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- custom.js -->
<script src="custom.js"></script>

<script>
/* Password toggle */
document.getElementById('togglePassword').addEventListener('click', function () {
    const pass = document.getElementById('inputPassword');
    const icon = document.getElementById('eyeIcon');
    if (pass.type === 'password') {
        pass.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        pass.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
});
</script>

<script>
/* Captcha */
let captchaCode = "";

function generateCaptcha() {
    const c = document.getElementById("captchaCanvas");
    const ctx = c.getContext("2d");
    ctx.clearRect(0, 0, c.width, c.height);

    captchaCode = Math.random().toString(36).substring(2, 7).toUpperCase();

    ctx.fillStyle = "#eae6f9";
    ctx.fillRect(0, 0, c.width, c.height);

    ctx.font = "bold 24px Arial";
    ctx.fillStyle = "#4b0082";
    ctx.textAlign = "center";
    ctx.textBaseline = "middle";
    ctx.fillText(captchaCode, c.width / 2, c.height / 2);
}
generateCaptcha();

function validateCaptcha() {
    const val = document.getElementById("captchaInput").value.toUpperCase().trim();
    if (val !== captchaCode) {
        alert("Invalid Captcha");
        generateCaptcha();
        return false;
    }
    return true;
}
</script>

</body>
</html>
