<?php
include('loginCheck.php');
include('include/head.php');
include('include/header.php');
include('include/menu.php');


$todayDate = date('Y-m-d');

// Referral, team & income data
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

// Income data
$queryIncome = mysqli_query($con, "SELECT
      (SELECT SUM(referralIncome) FROM meddolic_user_sponsor_income WHERE memberId='$memberId' AND releaseStatus=1) AS directIncome,
      (SELECT SUM(levelIncome) FROM meddolic_user_level_income WHERE memberId='$memberId') AS levelIncome");
$valDataGet = mysqli_fetch_assoc($queryIncome);
$directIncome = $valDataGet['directIncome'] ?? 0;
$levelIncome = $valDataGet['levelIncome'] ?? 0;
$magicalIncome = 24200; // Example value

$totalEarning = $directIncome + $levelIncome + $magicalIncome;

// Withdraw & investment
$queryWithdraw = mysqli_query($con, "SELECT SUM(amount) FROM meddolic_user_wallet_withdrawal_crypto WHERE member_id='$memberId'");
$totalWithdraw = mysqli_fetch_array($queryWithdraw)[0] ?? 0;

$queryInvest = mysqli_query($con, "SELECT SUM(investAmount) FROM meddolic_user_invest_history WHERE memberId='$memberId'");
$totalSelfInvest = mysqli_fetch_array($queryInvest)[0] ?? 0;

$queryTeam = mysqli_query($con, "SELECT SUM(investAmount) FROM meddolic_user_package_purchase_details WHERE memberId IN (SELECT child_id FROM meddolic_user_child_ids WHERE member_id='$memberId' AND topup_status=1)");
$teamBusiness = mysqli_fetch_array($queryTeam)[0] ?? 0;

$totalPercentageworking = ($totalSelfInvest != 0) ? ($totalEarning * 100 / $totalSelfInvest) : 0;

// News
$queryNews = mysqli_query($con, "SELECT news,newStatus FROM meddolic_config_news_list WHERE newStatus=1");
$valNews = mysqli_fetch_assoc($queryNews);

?>
<style>
    /* ===== Referral Card ===== */
    .referral-card {
        border-radius: 14px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        width: 100%;
        margin-bottom: 25px;
    }

    .referral-input {
        width: 100%;
        border-radius: 10px;
        font-size: 14px;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .referral-buttons button,
    .referral-buttons a {
        min-width: 0;
        font-size: 13px;
        border-radius: 8px;
    }

    @media (max-width: 575.98px) {
        .referral-buttons {
            display: grid !important;
            grid-template-columns: 1fr !important;
            gap: 10px !important;
        }

        .referral-buttons button,
        .referral-buttons a {
            width: 100% !important;
            font-size: 14px;
        }

        .referral-input {
            font-size: 13px;
        }
    }

    /* ===== User Profile Card ===== */
    .user-card-pro {
        border-radius: 22px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #fff;
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
        margin-bottom: 20px;
    }

    .user-card-pro .card-body {
        padding: 30px;
        display: flex;
        align-items: center;
        gap: 22px;
        position: relative;
        flex-wrap: wrap;
    }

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

    .user-card-bg-icon {
        position: absolute;
        right: 30px;
        bottom: 10px;
        font-size: 120px;
        opacity: 0.12;
        top: -2px;
    }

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

    /* Dashboard Title */
    .dashboard-title {
        padding: 20px 25px;
    }

    @media (max-width: 768px) {
        .dashboard-title {
            padding: 15px;
            text-align: center;
        }
    }

    /* Dashboard Cards */
    .card.gradient-1 {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #fff;
    }

    .card.gradient-2 {
        background: linear-gradient(135deg, #f6d365, #fda085);
        color: #fff;
    }

    .card.gradient-3 {
        background: linear-gradient(135deg, #42e695, #3bb2b8);
        color: #fff;
    }

    .card.gradient-4 {
        background: linear-gradient(135deg, #f093fb, #f5576c);
        color: #fff;
    }

    .card .card-body {
        position: relative;
        padding: 20px;
        border-radius: 12px;
    }

    .card .card-title {
        font-size: 14px;
        text-transform: uppercase;
    }

    .card .display-5 {
        font-size: 50px;
    }

    @media (max-width: 1204px) {
        .bx-user-check {
            display: none;
        }
    }
</style>

<div class="content-body">
    <div class="dashboard-title">
        <h3>Welcome to Your Dashboard</h3>
    </div>

    <!-- Referral Card -->
    <div class="container-fluid px-2">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-11 col-md-10 col-lg-8 col-xl-7">
                <div class="card referral-card shadow-sm border-0">
                    <div class="card-body text-center p-3 p-md-4">
                        <h6 class="fw-bold mb-3 text-uppercase text-white">Referral Link</h6>
                        <?php $referralLink = "http://zanthiumtechnosoft.com/authUserRegister?affiliateCode=" . $userId; ?>
                        <div class="mb-3">
                            <input type="text" id="referralLink" class="form-control referral-input"
                                value="<?= $referralLink ?>" readonly>
                        </div>
                        <div class="d-grid gap-2 d-sm-flex justify-content-center referral-buttons">
                            <button class="btn btn-light btn-sm" onclick="copyReferralLink()">
                                <i class="bi bi-clipboard-check me-1"></i> Copy
                            </button>
                            <a href="https://api.whatsapp.com/send?text=Join%20using%20this%20link:%20<?= urlencode($referralLink) ?>"
                                target="_blank" class="btn btn-primary btn-sm">
                                <i class="bi bi-whatsapp me-1"></i> WhatsApp
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($referralLink) ?>"
                                target="_blank" class="btn btn-primary btn-sm">
                                <i class="bi bi-facebook me-1"></i> Facebook
                            </a>
                            <a href="https://t.me/share/url?url=<?= urlencode($referralLink) ?>&text=Join%20me%20here!"
                                target="_blank" class="btn btn-info btn-sm">
                                <i class="bi bi-telegram me-1"></i> Telegram
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="newsSection" class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing mb-10">
        <div class="widget widget-chart-one">
            <div class="widget-content">

                <h4 id="newsText" style="
                color: #e85d04;
                font-size: 22px;
                font-weight: 600;
                background: #fff4ec;
                padding: 12px 15px;
                border-radius: 6px;
                border-left: 5px solid #ff670a;
                box-shadow: 0 4px 10px rgba(0,0,0,0.06);
            ">
                    <marquee behavior="scroll" direction="left" scrollamount="5">
                        <?= $valNews['news'] ?>
                    </marquee>
                </h4>

            </div>
        </div>
    </div>

    <script>
        const newsText = document.getElementById("newsText").innerText.trim();
        if (newsText === "") {
            document.getElementById("newsSection").style.display = "none";
        }
    </script>

    <!-- User Profile Card -->
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-6">
                <div class="card user-card-pro">
                    <div class="card-body">
                        <div class="user-avatar">
                            <i class='bx bx-user'></i>
                        </div>
                        <div class="user-info text-center text-md-start">
                            <span class="user-label">User Profile</span>
                            <h3 class="user-name text-white"><?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="user-id">ID: <?= htmlspecialchars($userId, ENT_QUOTES, 'UTF-8') ?></p>
                            <div class="d-flex justify-content-center justify-content-md-start gap-3 flex-wrap">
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
        </div>
    </div>

    <!-- Dashboard Cards -->
    <div class="container-fluid mt-3">
        <div class="row g-3">
            <div class="col-lg-3 col-sm-6">
                <div class="card gradient-1">
                    <div class="card-body">
                        <h3 class="card-title text-white">Income Wallet</h3>
                        <h2 class="text-white">$<?= number_format($fundWallet, 2) ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="card gradient-2">
                    <div class="card-body">
                        <h3 class="card-title text-white">Fund Wallet</h3>
                        <h2 class="text-white">$<?= number_format($fundWalletAmount, 2) ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="card gradient-3">
                    <div class="card-body">
                        <h3 class="card-title text-white">Total Earning</h3>
                        <h2 class="text-white">$<?= number_format($totalEarning, 2) ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="card gradient-4">
                    <div class="card-body">
                        <h3 class="card-title text-white">Referral Income</h3>
                        <h2 class="text-white">$<?= number_format($directIncome, 2) ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="card gradient-2">
                    <div class="card-body">
                        <h3 class="card-title text-white">Level Income</h3>
                        <h2 class="text-white">$<?= number_format($levelIncome, 2) ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="card gradient-3">
                    <div class="card-body">
                        <h3 class="card-title text-white">ROI Income</h3>
                        <h2 class="text-white">$<?= number_format($magicalIncome, 2) ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="card gradient-2">
                    <div class="card-body">
                        <h3 class="card-title text-white">Total Team</h3>
                        <h2 class="text-white"><?= $totalTeam ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="card gradient-1">
                    <div class="card-body">
                        <h3 class="card-title text-white">Total Direct</h3>
                        <h2 class="text-white"><?= $totalSponser ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $queryConfig = mysqli_query($con, "SELECT dashboardImage,imageStatus FROM meddolic_config_misc_setting ");
$valConfig = mysqli_fetch_assoc($queryConfig);

if ($valConfig['imageStatus'] == 1) { ?>
    <button type="button" id="modalShow" data-toggle="modal" data-target="#addWebsiteDetails"
        style="display:none;"></button>

    <div class="modal fade" id="addWebsiteDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #5d9cec; color: #ffffff;">
                    <h4 class="modal-title" id="myModalLabel">Important Notice</h4>
                    <button type="button" class="close" id="cancelButton" data-dismiss="modal" aria-hidden="true">X</button>
                </div>
                <div class="modal-body">
                    <center><img src="../<?= $valConfig['dashboardImage'] ?>" width="100%"></center>
                </div>
            </div>
        </div>
    </div>
    </div>
<?php }
include('include/footer.php'); ?>
<script>
    $(document).ready(function () {
        // Show the modal when the page loads
        $('#addWebsiteDetails').modal('show');

        // Hide modal when cancel button is clicked
        $('#cancelButton').click(function () {
            $('#addWebsiteDetails').modal('hide');
            $('#modalShow').css('display', 'none'); // Change display to none for the button with ID modalShow
        });
    });

    function popMsg() {
        <?php if ($valConfig['imageStatus'] == 1) { ?>
            $('#modalShow').click();
        <?php } ?>
    }
    window.load = popMsg();
    var d = document.getElementById("Dashboard");
    d.className += " active";
</script>

<script>
    function copyReferralLink() {
        const copyText = document.getElementById("referralLink");
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(copyText.value).then(() => { alert("Referral link copied!"); });
    }
</script>