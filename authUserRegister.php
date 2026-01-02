<?php require('conection.php');
error_reporting(1);
unset($_SESSION['tokenSet']);
$randToken = rand(1111, 9999) . time() . date('s');
$newToken = md5($randToken);
$_SESSION['tokenSet'] = $newToken; ?>


<!DOCTYPE html>
<html class="h-100" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Registration</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="User/assets/images/favicon.png">
    <!-- <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous"> -->
    <link href="User/assets/css/style.css" rel="stylesheet">
    <style>
        body {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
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
                                <img src="User/assets/images/logo.png" alt="Rosella Logo" style="height: 60px;">
                            </div>

                            <h4 class="text-center mb-4">Create Your Account</h4>

                            <form class="theme-form" action="authRegisterProcess" enctype="multipart/form-data"
                                method="POST">

                                <?php
                                if (!empty($_GET['affiliateCode'])) {
                                    $query1 = "SELECT name,topupFlag FROM meddolic_user_details WHERE user_id='$_GET[affiliateCode]'";
                                    $result1 = mysqli_query($con, $query1);
                                    $val1 = mysqli_fetch_assoc($result1);
                                    $sponser_name = $val1['name']; ?>

                                    <!-- Sponsor Pre-filled -->
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Sponsor Id *</label>
                                        <div class="col-sm-4">
                                            <input class="form-control" name="sponser_id1" disabled
                                                value="<?= $_GET['affiliateCode'] ?>">
                                            <input type="hidden" name="sponser_id" value="<?= $_GET['affiliateCode'] ?>">
                                        </div>
                                        <div class="col-sm-5">
                                            <input class="form-control" disabled value="<?= $sponser_name ?>"
                                                placeholder="Sponsor Name">
                                        </div>
                                    </div>
                                <?php } else { ?>
                                    <!-- Sponsor Input -->
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Sponsor Id *</label>
                                        <div class="col-sm-4">
                                            <input class="form-control" name="sponser_id" required id="sponser_id"
                                                onblur="sponserNewValid(this.value)" placeholder="Sponsor ID">
                                        </div>
                                        <div class="col-sm-5">
                                            <input class="form-control" readonly disabled id="sponsorName"
                                                placeholder="Sponsor Name">
                                        </div>
                                    </div>
                                <?php } ?>

                                <!-- Name -->
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Name *</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="userName" name="name"
                                            placeholder="Full Name" required>
                                        <input type="hidden" name="goodFile" value="<?= $newToken ?>">
                                    </div>
                                </div>

                                <!-- Email + OTP -->
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Email *</label>
                                    <div class="col-sm-9">
                                        <div class="input-group">
                                            <input type="email" class="form-control" placeholder="Enter your email"
                                                name="emailId" id="emailId" required>
                                            <button class="btn btn-primary" type="button"
                                                onclick="registerSendEmailOTP('<?= $curTime ?>')">Send OTP</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- OTP -->
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Email OTP *</label>
                                    <div class="col-sm-9">
                                        <input type="number" class="form-control" placeholder="Enter OTP"
                                            name="emailOtp" id="emailOtp" required>
                                    </div>
                                </div>

                                <!-- Mobile -->
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Mobile No *</label>
                                    <div class="col-sm-9">
                                        <input type="number" class="form-control" id="MobPhone" name="phone"
                                            placeholder="Mobile No" onkeypress="return onlynum(event)" required>
                                    </div>
                                </div>

                                <!-- Country -->
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Country *</label>
                                    <div class="col-sm-9">
                                        <select class="form-control" required id="M_COUNTRY" name="countryId">
                                            <option value="">Select Country</option>
                                            <?php
                                            $queryCountry = "SELECT * FROM meddolic_config_country_list WHERE status=1 ORDER BY countryName ASC";
                                            $resultCountry = mysqli_query($con, $queryCountry);
                                            while ($valCountry = mysqli_fetch_assoc($resultCountry)) { ?>
                                                <option value="<?= $valCountry['country_id'] ?>">
                                                    <?= $valCountry['countryName'] ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Password *</label>
                                    <div class="col-sm-9">
                                        <input type="number" class="form-control" id="loginPassword"
                                            name="loginPassword" placeholder="Login Password"
                                            onkeypress="return onlynum(event)" maxlength="10" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Transaction Password *</label>
                                    <div class="col-sm-9">
                                        <input type="number" class="form-control" id="trnPassword" name="trnPassword"
                                            placeholder="Transaction Password" onkeypress="return onlynum(event)"
                                            maxlength="10" required>
                                    </div>
                                </div>
                                <!-- Terms + Submit -->
                                <div class="mb-3 row">
                                    <div class="col-sm-12">
                                        <div class="form-check">
                                            <input id="checkbox1" type="checkbox" class="form-check-input" required>
                                            <label class="form-check-label" for="checkbox1">
                                                Agree with <a href="#">Privacy Policy</a>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <div class="col-sm-12">
                                        <button class="btn btn-primary w-100" type="submit" name="submitRegister">Create
                                            Account</button>
                                    </div>
                                </div>
                                <div class="text-center mt-3">
                                    <p class="mb-0">Already have an account?
                                        <a href="User/LoginAuth.php" class="text-primary">Sign In</a>
                                    </p>
                                </div>
                            </form>
                            <!-- Form End -->

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!--plugins-->
    <script src="assets/js/jquery.min.js"></script>
    <script>
        function registerSendEmailOTP(currentTime) {
            const emailId = document.getElementById("emailId").value;

            if (!emailId || !emailId.includes("@")) {
                alert("Enter a valid email before sending OTP.");
                return;
            }

            // Disable button to avoid spamming
            const btn = event.target;
            btn.disabled = true;
            btn.innerText = "Sending...";

            $.ajax({
                url: "loginSendEmailOTPAjax.php",
                method: "POST",
                data: {
                    emailId: emailId,
                    currentTime: currentTime
                },
                success: function (response) {
                    alert(response.trim());
                    btn.disabled = false;
                    btn.innerText = "Send OTP";
                },
                error: function () {
                    alert("Error sending OTP. Please try again.");
                    btn.disabled = false;
                    btn.innerText = "Send OTP";
                }
            });
        }

    </script>
    <!--Password show & hide js -->
    <script>
        function onlynum(evt) {
            evt = (evt) ? evt : window.event;
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                return false;
            }
            return true;
        }

        function sponserNewValid(sponser_id) {
            document.getElementById("sponsorName").value = "";
            if (!sponser_id == "") {
                if (window.XMLHttpRequest) {
                    xmlhttp = new XMLHttpRequest();
                } else {
                    xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
                }
                xmlhttp.onreadystatechange = function () {
                    if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                        var v = xmlhttp.responseText;
                        if (v.trim() != "") {
                            document.getElementById("sponsorName").value = v.trim();
                        } else {
                            alert("Invalid Sponser ID");
                            document.getElementById("sponser_id").value = "";
                        }
                    }
                }
                xmlhttp.open("GET", "getSponserNameAjax?sponserId=" + sponser_id, true);
                xmlhttp.send();
            }
        }
    </script>

    <!--end switcher-->
    <!-- Bootstrap JS -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!--plugins-->
    <script src="assets/js/jquery.min.js"></script>
    <!--Password show & hide js -->

    <!--**********************************
        Scripts
    ***********************************-->
    <script src="plugins/common/common.min.js"></script>
    <script src="js/custom.min.js"></script>
    <script src="js/settings.js"></script>
    <script src="js/gleek.js"></script>
    <script src="js/styleSwitcher.js"></script>
</body>

</html>