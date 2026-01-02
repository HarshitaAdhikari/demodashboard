<?php include('conection.php');
$newMember = $_GET['glowCoco'];
$glowCoco = base64_decode($newMember);
$queryNew = mysqli_query($con, "SELECT name,phone,sponser_id,password,trnPassword,user_id,password,trnPassword FROM meddolic_user_details WHERE member_id='$_SESSION[newDevineToken]' AND user_type=2");
$valNew = mysqli_fetch_assoc($queryNew);
$newName = $valNew['name'];
$phone = $valNew['phone'];
$newUserId = $valNew['user_id'];
$password = $valNew['password'];
$trnPassword = $valNew['trnPassword'];
$sponser_id = $valNew['sponser_id']; ?>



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
    <!-- Bootstrap CSS link (for icons) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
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
                       <form class="p-3">
                                <!-- Congratulations Message with Icon -->
                                <p class="text-center mb-4 fs-5">
                                    <i class="bi bi-check-circle-fill text-success me-2" style="font-size: 1.5rem;"></i>
                                    <strong>Congratulations! Your account has been created.</strong>
                                </p>

                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="userId" value="<?= $newUserId ?>"
                                        disabled>
                                    <label for="userId">User Id</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="name" value="<?= $newName ?>" disabled>
                                    <label for="name">Name</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="Password" value="<?= $password ?>"
                                        disabled>
                                    <label for="Password">Password</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="trnPassword" value="<?= $trnPassword ?>"
                                        disabled>
                                    <label for="trnPassword">Transaction Password</label>
                                </div>

                                <!-- Sign In Link -->
                                <div class="text-center mt-4">
                                    <p class="mb-0">You can now <a href="User/LoginAuth.php" class="text-primary">Sign In</a></p>
                                </div>
                            </form>

                            <!-- Form End -->

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end switcher-->
    <!-- Bootstrap JS -->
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
</body>

</html>