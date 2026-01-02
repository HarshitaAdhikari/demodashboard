<?php
include('loginCheck.php');
include('include/head.php');
include('include/menu.php');
include('include/header.php');
?>

<div class="content-body">

    <!-- ===== BREADCRUMB ===== -->
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="dashboard">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">
                    Start Investment
                </li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">

        <!-- ================= FORM CARD ================= -->
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card">
                    <div class="card-body">

                        <div class="mb-4 text-center">
                            <h5 class="fw-bold text-primary mb-1">
                                <i class="bx bxs-wallet me-1"></i>
                                Withdraw
                            </h5>
                            <small class="text-muted">
                                Submit your investment details
                            </small>
                            <hr>
                        </div>
                        <form class="form theme-form" action="my-profileupdate" method="POST">
                            <div class="row">
                                <div class="form-group col-md-6 col-sm-6">
                                    <label>Select Currency *</label>
                                    <select class="form-control" name="currencyId" required id="currencyId">
                                        <option value="">Select One</option>
                                        <?php
                                        $queryCoin = mysqli_query($con, "SELECT * FROM meddolic_config_currency_list WHERE status=1 ORDER BY currencyName ASC");
                                        while ($valCoin = mysqli_fetch_assoc($queryCoin)) { ?>
                                            <option value="<?= $valCoin['currency_id'] ?>"> <?= $valCoin['currencyName'] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <div class="form-group col-md-6 col-sm-6">
                                    <label>Wallet Address *</label>
                                    <input class="form-control" name="walletAddress" id="walletAddress" type="text"
                                        required placeholder="Enter Wallet Address">
                                    <input type="hidden" name="memberId" value="<?= $memberId ?>" />
                                </div>

                                <!-- <div class="form-group col-md-4 col-sm-6">
                                    <label>Email Verification *</label>
                                    <input placeholder="Verification Code" name="emailOtp" type="text"
                                        class="form-control" required>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-primary col-md-2 col-sm-3"
                                            style="margin-top:33px; padding:6px 20px 10px 20px; white-space:nowrap; margin-bottom:20px"
                                            id="emailBtn"
                                            onclick="addressVerifyOTP('<?= $userId ?>','<?= $emailId ?>')">
                                            Send OTP <span id="count" style="visibility:hidden;">00 S</span>
                                        </button>
                                    </div>
                                </div> -->

                                <div class="form-group col-12">
                                    <?php if ($valExist[0] < 2) { ?>
                                        <button type="submit" name="addWalletAddress"
                                            class="btn btn-primary col-12">Save</button>
                                    <?php } ?>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>

        <!-- ================= INVESTMENT HISTORY TABLE ================= -->
        <div class="row mt-4">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-3">Withdraw History</h4>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped zero-configuration" id="example">
                                <thead>
                                    <tr>
                                        <th>Sr No.</th>
                                        <th>USDT Network</th>
                                        <th>Wallet Address</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $count = 0;
                                    $queryWallet = mysqli_query($con, "SELECT a.payment_id,a.walletAddress,a.addDate,b.currencyName FROM meddolic_user_wallet_address_details a, meddolic_config_currency_list b WHERE a.member_id='$memberId' AND a.currency_id=b.currency_id AND a.status=1 ORDER BY a.addDate DESC");
                                    while ($valWallet = mysqli_fetch_assoc($queryWallet)) {
                                        $count++; ?>
                                        <tr>
                                            <td><?= $count ?></td>
                                            <td><?= $valWallet['currencyName'] ?></td>
                                            <td><?= $valWallet['walletAddress'] ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>


    </div>
    <!-- ===== END CONTAINER ===== -->

</div>

<?php include('include/footer.php'); ?>