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


<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--favicon-->
    <link rel="icon" href="User/assets/images/logo-white.png.png" type="image/png" />
    <!--plugins-->
    <link href="User/assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
    <link href="User/assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
    <link href="User/assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
    <!-- loader-->
    <link href="User/assets/css/pace.min.css" rel="stylesheet" />
    <script src="User/assets/js/pace.min.js"></script>
    <!-- Bootstrap CSS -->
    <link href="User/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="User/assets/css/bootstrap-extended.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="User/assets/css/app.css" rel="stylesheet">
    <link href="User/assets/css/icons.css" rel="stylesheet">
    <title>Dashboard</title>
</head>

<body class="bg-theme bg-theme1">
    <!--wrapper-->
    <div class="wrapper">
        <div class="d-flex align-items-center justify-content-center my-5">
            <div class="container-fluid">
                <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-3">
                    <div class="col mx-auto">
                        <div class="card mb-0">
                            <div class="card-body">
                                <div class="p-4">
                                    <div class="mb-3 text-center">
                                        <img src="assets/images/logo-icon.png" width="60" alt="" />
                                    </div>
                                    <div class="text-center mb-4">
                                        <h2>Create your account</h2>
                                        <p>Enter your personal details to create account</p>
                                    </div>
                                    <div class="form-body">
                                        <form class="text-center">
                                            <p>Welcome toZanthium Technosoft</p>
                                            <div class="form-floating mb-3">
                                                <input type="userId" class="form-control" id="userId"
                                                    value="<?= $newUserId ?>" disabled>
                                                <label for="userId">User Id</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input type="name" class="form-control" id="name" value="<?= $newName ?>"
                                                    disabled>
                                                <label for="name">Name</label>
                                            </div>
                                            <div class="form-floating mb-2">
                                                <input class="form-control" id="Password" value="<?= $password ?>"
                                                    disabled>
                                                <label for="Password">Password</label>
                                            </div>
                                            <div class="form-floating mb-2">
                                                <input type="trnPassword" class="form-control" id="trnPassword"
                                                    value="<?= $trnPassword ?>" disabled>
                                                <label for="trnPassword">Transaction Password</label>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="login-separater text-center mb-5"> <span>OR SIGN UP WITH EMAIL</span>
                                        <hr />
                                    </div>
                                    <div class="new-account mt-3 text-center">
                                        <a class="User" href="User">Sign In</a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end row-->
            </div>
        </div>
    </div>
    <!--end wrapper-->
    <!--start switcher-->
    <div class="switcher-wrapper">
        <div class="switcher-btn"> <i class='bx bx-cog bx-spin'></i>
        </div>
        <div class="switcher-body">
            <div class="d-flex align-items-center">
                <h5 class="mb-0 text-uppercase">Theme Customizer</h5>
                <button type="button" class="btn-close ms-auto close-switcher" aria-label="Close"></button>
            </div>
            <hr />
            <p class="mb-0">Gaussian Texture</p>
            <hr>

            <ul class="switcher">
                <li id="theme1"></li>
                <li id="theme2"></li>
                <li id="theme3"></li>
                <li id="theme4"></li>
                <li id="theme5"></li>
                <li id="theme6"></li>
            </ul>
            <hr>
            <p class="mb-0">Gradient Background</p>
            <hr>

            <ul class="switcher">
                <li id="theme7"></li>
                <li id="theme8"></li>
                <li id="theme9"></li>
                <li id="theme10"></li>
                <li id="theme11"></li>
                <li id="theme12"></li>
                <li id="theme13"></li>
                <li id="theme14"></li>
                <li id="theme15"></li>
            </ul>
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
    <script>
        $(document).ready(function () {
            $("#show_hide_password a").on('click', function (event) {
                event.preventDefault();
                if ($('#show_hide_password input').attr("type") == "text") {
                    $('#show_hide_password input').attr('type', 'password');
                    $('#show_hide_password i').addClass("bx-hide");
                    $('#show_hide_password i').removeClass("bx-show");
                } else if ($('#show_hide_password input').attr("type") == "password") {
                    $('#show_hide_password input').attr('type', 'text');
                    $('#show_hide_password i').removeClass("bx-hide");
                    $('#show_hide_password i').addClass("bx-show");
                }
            });
        });
    </script>
    <script>
        $(".switcher-btn").on("click", function () {
            $(".switcher-wrapper").toggleClass("switcher-toggled")
        }), $(".close-switcher").on("click", function () {
            $(".switcher-wrapper").removeClass("switcher-toggled")
        }),


            $('#theme1').click(theme1);
        $('#theme2').click(theme2);
        $('#theme3').click(theme3);
        $('#theme4').click(theme4);
        $('#theme5').click(theme5);
        $('#theme6').click(theme6);
        $('#theme7').click(theme7);
        $('#theme8').click(theme8);
        $('#theme9').click(theme9);
        $('#theme10').click(theme10);
        $('#theme11').click(theme11);
        $('#theme12').click(theme12);
        $('#theme13').click(theme13);
        $('#theme14').click(theme14);
        $('#theme15').click(theme15);

        function theme1() {
            $('body').attr('class', 'bg-theme bg-theme1');
        }

        function theme2() {
            $('body').attr('class', 'bg-theme bg-theme2');
        }

        function theme3() {
            $('body').attr('class', 'bg-theme bg-theme3');
        }

        function theme4() {
            $('body').attr('class', 'bg-theme bg-theme4');
        }

        function theme5() {
            $('body').attr('class', 'bg-theme bg-theme5');
        }

        function theme6() {
            $('body').attr('class', 'bg-theme bg-theme6');
        }

        function theme7() {
            $('body').attr('class', 'bg-theme bg-theme7');
        }

        function theme8() {
            $('body').attr('class', 'bg-theme bg-theme8');
        }

        function theme9() {
            $('body').attr('class', 'bg-theme bg-theme9');
        }

        function theme10() {
            $('body').attr('class', 'bg-theme bg-theme10');
        }

        function theme11() {
            $('body').attr('class', 'bg-theme bg-theme11');
        }

        function theme12() {
            $('body').attr('class', 'bg-theme bg-theme12');
        }

        function theme13() {
            $('body').attr('class', 'bg-theme bg-theme13');
        }

        function theme14() {
            $('body').attr('class', 'bg-theme bg-theme14');
        }

        function theme15() {
            $('body').attr('class', 'bg-theme bg-theme15');
        }
    </script>
</body>

<script>
    'undefined' === typeof _trfq || (window._trfq = []);
    'undefined' === typeof _trfd && (window._trfd = []), _trfd.push({
        'tccl.baseHost': 'secureserver.net'
    }, {
        'ap': 'cpsh-oh'
    }, {
        'server': 'p3plzcpnl509132'
    }, {
        'dcenter': 'p3'
    }, {
        'cp_id': '10399385'
    }, {
        'cp_cl': '8'
    }) // Monitoring performance to make your website faster. If you want to opt-out, please contact web hosting support.
</script>
<script src='https://img1.wsimg.com/traffic-assets/js/tccl.min.js'></script>

</html>