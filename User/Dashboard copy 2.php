<?php
include('loginCheck.php');
include('include/head.php');
include('include/header.php');
include('include/menu.php');
?>
<?php // Get current date
$todayDate = date('Y-m-d');
$d = date('Y-m-d H:i:s');

// Get user data from database
// $queryFo = mysqli_query($con, "SELECT member_id,wallet,fundWallet,topup_flag,activation_date FROM meddolic_user_details WHERE user_id='$userId'");
// $valFo = mysqli_fetch_assoc($queryFo);
// $wallet = $valFo['wallet'];
// $fundWallet = $valFo['fundWallet'];
// $topup_flag = $valFo['topup_flag'];
// $activation_date = $valFo['activation_date'];
// $memberId = $valFo['member_id'];

// Get referral and team data
$querySponsor = mysqli_query($con, "SELECT
    (SELECT COUNT(1) FROM meddolic_user_details WHERE sponser_id='$memberId') AS totalSponser,
    (SELECT COUNT(1) FROM meddolic_user_details where sponser_id='$memberId' AND topup_flag=1) AS activeSponser,
    (SELECT COUNT(1) FROM meddolic_user_details where sponser_id='$memberId' AND topup_flag=0) AS inActiveSponser,
    (SELECT COUNT(1) FROM meddolic_user_child_ids WHERE member_id='$memberId') AS totalTeam,
    (SELECT COUNT(1) FROM meddolic_user_child_ids WHERE member_id='$memberId' AND topup_status=1) AS activeTeam,
    (SELECT COUNT(1) FROM meddolic_user_child_ids WHERE member_id='$memberId' AND topup_status=0) AS inActiveTeam");
$valIncome = mysqli_fetch_assoc($querySponsor);
$totalSponser = $valIncome['totalSponser'];
$activeSponser = $valIncome['activeSponser'];
$inActiveSponser = $valIncome['inActiveSponser'];
$totalTeam = $valIncome['totalTeam'];
$activeTeam = $valIncome['activeTeam'];
$inActiveTeam = $valIncome['inActiveTeam'];

// Get income data
$queryIncome = mysqli_query($con, "SELECT
      (SELECT SUM(referralIncome) FROM meddolic_user_sponsor_income WHERE memberId='$memberId' AND releaseStatus=1) AS directIncome,
      (SELECT SUM(levelIncome) FROM meddolic_user_level_income WHERE memberId='$memberId') AS levelIncome");
$valDataGet = mysqli_fetch_assoc($queryIncome);
$directIncome = $valDataGet['directIncome'] ?? 0;
$levelIncome = $valDataGet['levelIncome'] ?? 0;
$magicalIncome = 24200; // This would come from your database in a real implementation

// Calculate total earning
$totalEarning = $directIncome + $levelIncome + $magicalIncome;

// Additional data from second dashboard
$queryWithdraw = mysqli_query($con, "SELECT SUM(amount) FROM meddolic_user_wallet_withdrawal_crypto WHERE member_id='$memberId' AND (released=1 OR released=0)");
$valWithdraw = mysqli_fetch_array($queryWithdraw);
$totalWithdraw = $valWithdraw[0];

$queryInvest = mysqli_query($con, "SELECT SUM(investAmount) FROM meddolic_user_invest_history WHERE memberId='$memberId'");
$valInvest = mysqli_fetch_array($queryInvest);
$totalSelfInvest = $valInvest[0];

$queryInvest = mysqli_query($con, "SELECT SUM(investAmount) FROM meddolic_user_invest_history WHERE memberId='$memberId' AND CAST(date AS DATE)='$todayDate'");
$valInvest = mysqli_fetch_array($queryInvest);
$todaySelfInvest = $valInvest[0];

$queryConvert = mysqli_query($con, "SELECT SUM(transferAmount) FROM meddolic_user_income_wallet_transfer WHERE memberId='$memberId'");
$valConvert = mysqli_fetch_array($queryConvert);
$totalConvert = $valConvert[0];
$newWithdraw = $totalWithdraw + $totalConvert;

$queryTeam = mysqli_query($con, "SELECT SUM(investAmount) FROM meddolic_user_package_purchase_details WHERE memberId IN ( SELECT child_id FROM meddolic_user_child_ids WHERE member_id='$memberId' AND topup_status=1)");
$valTeam = mysqli_fetch_array($queryTeam);
$teamBusiness = $valTeam[0];

if ($totalSelfInvest != 0) {
    $totalPercentageworking = $totalEarning * 100 / $totalSelfInvest;
} else {
    $totalPercentageworking = 0;
}

// Get news
$queryNews = mysqli_query($con, "SELECT news,newStatus FROM meddolic_config_news_list WHERE newStatus=1");
$valNews = mysqli_fetch_assoc($queryNews);

// Get dashboard image config
$queryConfig = mysqli_query($con, "SELECT dashboardImage,imageStatus FROM meddolic_config_misc_setting");
$valConfig = mysqli_fetch_assoc($queryConfig);

$queryNews = mysqli_query($con, "SELECT news,newStatus FROM meddolic_config_news_list WHERE newStatus=1");
$valNews = mysqli_fetch_assoc($queryNews);

?>
<style>
    /* ===== USER PROFILE CARD ===== */
    .user-card-pro {
        border-radius: 22px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #fff;
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
    }

    .user-card-pro .card-body {
        padding: 30px;
        display: flex;
        align-items: center;
        gap: 22px;
        position: relative;
    }

    /* Avatar */
    .user-avatar {
        width: 85px;
        height: 85px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(6px);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        box-shadow: 0 0 25px rgba(255, 255, 255, 0.35);
    }

    /* User Info */
    .user-info .user-label {
        font-size: 12px;
        letter-spacing: 1px;
        text-transform: uppercase;
        opacity: 0.85;
    }

    .user-name {
        font-size: 26px;
        font-weight: 800;
        margin: 4px 0;
    }

    .user-id {
        font-size: 14px;
        opacity: 0.9;
    }

    /* Badges */
    .rank-badge {
        background: rgba(255, 255, 255, 0.25);
        padding: 6px 16px;
        border-radius: 25px;
        font-size: 13px;
        font-weight: 600;
    }

    .status-pill {
        padding: 6px 18px;
        border-radius: 25px;
        font-size: 13px;
        font-weight: 700;
    }

    .status-pill.active {
        background: #00ff9c;
        color: #000;
    }

    .status-pill.inactive {
        background: #ff4d4f;
    }

    /* Big Background Icon */
    .user-card-bg-icon {
        position: absolute;
        right: 30px;
        bottom: 10px;
        font-size: 120px;
        opacity: 0.12;
        top: -2px;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 767px) {
        .user-card-pro .card-body {
            flex-direction: column;
            text-align: center;
        }

        .user-avatar {
            margin-bottom: 12px;
        }

        .user-card-bg-icon {
            font-size: 90px;
            right: 50%;
            transform: translateX(50%);
            bottom: -10px;
        }
    }

    @media (max-width: 576px) {
        .user-card-bg-icon {
            display: none !important;
        }
    }

    /* Dashboard Title Padding */
    .dashboard-title {
        padding: 20px 25px;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .dashboard-title {
            padding: 15px 15px;
            text-align: center;
        }
    }
</style>
<div class="content-body">
    <div class="dashboard-title">
        <h3>Welcome to Your Dashboard</h3>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-12">
            <div class="card referral-card shadow-sm border-0">
                <div class="card-body text-center px-4 py-4">

                    <h6 class="fw-bold mb-3 text-uppercase text-white">Referral Link</h6>

                    <?php
                    $baseURL = "http://zanthiumtechnosoft.com/authUserRegister?affiliateCode=";
                    $referralLink = $baseURL . urlencode($userId);
                    ?>

                    <!-- Input -->
                    <div class="mb-3">
                        <input type="text" id="referralLink" class="form-control text-center mx-auto"
                            value="<?= $referralLink ?>" readonly>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex flex-wrap justify-content-center gap-2 referral-buttons">
                        <button class="btn btn-light btn-sm d-flex align-items-center justify-content-center"
                            onclick="copyReferralLink()">
                            <i class="bi bi-clipboard-check me-1"></i> Copy
                        </button>

                        <a href="https://api.whatsapp.com/send?text=Join%20using%20this%20link:%20<?= urlencode($referralLink) ?>"
                            target="_blank"
                            class="btn btn-primary btn-sm d-flex align-items-center justify-content-center">
                            <i class="bi bi-whatsapp me-1"></i> WhatsApp
                        </a>

                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($referralLink) ?>"
                            target="_blank"
                            class="btn btn-primary btn-sm d-flex align-items-center justify-content-center">
                            <i class="bi bi-facebook me-1"></i> Facebook
                        </a>

                        <a href="https://t.me/share/url?url=<?= urlencode($referralLink) ?>&text=Join%20me%20here!"
                            target="_blank"
                            class="btn btn-info btn-sm d-flex align-items-center justify-content-center">
                            <i class="bi bi-telegram me-1"></i> Telegram
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function copyReferralLink() {
            const copyText = document.getElementById("referralLink");
            copyText.select();
            copyText.setSelectionRange(0, 99999); // For mobile devices
            navigator.clipboard.writeText(copyText.value).then(() => {
                alert("Referral link copied!");
            });
        }
    </script>

    <style>
        /* Card styling */
        .referral-card {
            margin: 20px auto;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            max-width: 100%;
            width: 100%;
            box-sizing: border-box;
            margin-left: 4px;
        }

        /* Input styling */
        .referral-card input {
            border-radius: 10px;
            max-width: 600px;
            width: 100%;
        }

        /* Buttons container */
        .referral-buttons {
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
        }

        /* Responsive: stack buttons vertically on small screens */
        @media (max-width: 452px) {
            .referral-buttons {
                flex-direction: column;
                gap: 8px;
                width: 100%;
            }

            .referral-buttons a,
            .referral-buttons button {
                width: 100%;
            }
        }
    </style>




    <div class="container-fluid mt-3">
        <div class="row">

            <!-- Card 1 -->
            <div class="col-lg-12">
                <div class="card user-card-pro gradient-1">
                    <div class="card-body">

                        <div class="user-avatar">
                            <i class='bx bx-user'></i>
                        </div>

                        <div class="user-info">
                            <span class="user-label">User Profile</span>

                            <h3 class="user-name">
                                <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <p class="user-id">
                                ID: <?= htmlspecialchars($userId, ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <div class="d-flex align-items-center gap-3 flex-wrap">

                                <?php if ($topup_flag == 1): ?>
                                    <span class="status-pill active">● Active</span>
                                <?php else: ?>
                                    <span class="status-pill inactive">● Inactive</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="user-card-bg-icon">
                            <i class='bx bx-user-check'></i>
                        </div>

                    </div>
                </div>
            </div>




            <!-- Card 2 -->
            <div class="col-lg-3 col-sm-6">
                <div class="card gradient-2">
                    <div class="card-body">
                        <h3 class="card-title text-white">income wallet</h3>
                        <div class="d-inline-block">
                            <h2 class="text-white">$<?= htmlspecialchars(number_format($fundWallet, 2)) ?></h2>

                        </div>
                        <span class="float-right display-5 opacity-5">
                            <i class="fa fa-money"></i>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-lg-3 col-sm-6">
                <div class="card gradient-3">
                    <div class="card-body">
                        <h3 class="card-title text-white">Fund Wallet</h3>

                        <div class="d-inline-block">
                            <h2 class="text-white">
                                $<?= htmlspecialchars (number_format($fundWalletAmount, 2)); ?>
                            </h2>

                            <p class="text-white mb-0">
                                <?= $dateRange; ?>
                            </p>
                        </div>

                        <span class="float-right display-5 opacity-5">
                            <i class="fa fa-users"></i>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="col-lg-3 col-sm-6">
                <div class="card gradient-4">
                    <div class="card-body">
                        <h3 class="card-title text-white">Total earning</h3>
                        <div class="d-inline-block">
                            <h2 class="text-white">
                                $<?= htmlspecialchars (number_format($fundWalletAmount, 2)); ?>
                            </h2>
                        </div>
                        <span class="float-right display-5 opacity-5">
                            <i class="fa fa-heart"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="card gradient-1">
                    <div class="card-body">
                        <h3 class="card-title text-white">Referral Income</h3>
                        <div class="d-inline-block">
                            <h2 class="text-white">
                                $<?= htmlspecialchars (number_format($fundWalletAmount, 2)); ?>
                            </h2>
                        </div>
                        <span class="float-right display-5 opacity-5">
                            <i class="fa fa-shopping-cart"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">

            <!-- Card 1 -->


            <!-- Card 2 -->
            <div class="col-lg-3 col-sm-6">
                <div class="card gradient-2">
                    <div class="card-body">
                        <h3 class="card-title text-white">Level Income</h3>
                        <div class="d-inline-block">
                            <h2 class="text-white">
                                $<?= htmlspecialchars (number_format($fundWalletAmount, 2)); ?>
                            </h2>
                        </div>
                        <span class="float-right display-5 opacity-5">
                            <i class="fa fa-money"></i>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-lg-3 col-sm-6">
                <div class="card gradient-3">
                    <div class="card-body">
                        <h3 class="card-title text-white">ROi Income</h3>
                        <div class="d-inline-block">
                            <h2 class="text-white">
                                $<?= htmlspecialchars (number_format($fundWalletAmount, 2)); ?>
                            </h2>
                        </div>
                        <span class="float-right display-5 opacity-5">
                            <i class="fa fa-users"></i>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="col-lg-3 col-sm-6">
                <div class="card gradient-2">
                    <div class="card-body">
                        <h3 class="card-title text-white">TOTAL TEAM</h3>
                        <div class="d-inline-block">
                            <h2 class="text-white">
                                $<?= htmlspecialchars( number_format($fundWalletAmount, 2)); ?>
                            </h2>
                        </div>
                        <span class="float-right display-5 opacity-5">
                            <i class="fa fa-money"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="card gradient-1">
                    <div class="card-body">
                        <h3 class="card-title text-white">TOTAL DIRECT</h3>
                        <div class="d-inline-block">
                            <h2 class="text-white">
                                $<?=htmlspecialchars( number_format($fundWalletAmount, 2)); ?>
                            </h2>
                        </div>
                        <span class="float-right display-5 opacity-5">
                            <i class="fa fa-shopping-cart"></i>
                        </span>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<?php include('include/footer.php'); ?>