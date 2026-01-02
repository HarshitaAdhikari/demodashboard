<?php
include('loginCheck.php');
include('include/head.php');
include('include/menu.php');
include('include/header.php');

$queryDetails = mysqli_query(
    $con,
    "SELECT member_id, name, user_id 
     FROM meddolic_user_details 
     WHERE user_id='$userId'"
);
$valUser = mysqli_fetch_array($queryDetails);
$name1 = $valUser['name'];
$memberId1 = $valUser['member_id'];
$userId1 = $valUser['user_id'];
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
                                Start Investment
                            </h5>
                            <small class="text-muted">
                                Submit your investment details
                            </small>
                            <hr>
                        </div>

                        <form class="row g-3 needs-validation" action="startInvestmentAuth" method="post" novalidate>

                            <!-- User ID -->
                            <div class="col-12">
                                <label class="form-label">User ID</label>
                                <input type="text" name="sponser_id" class="form-control" value="<?= $userId1 ?>"
                                    readonly>
                                <input type="hidden" name="loginMemberId" value="<?= $memberId1 ?>">
                                <input type="hidden" name="memberId" value="<?= $memberId1 ?>">
                            </div>

                            <!-- Name -->
                            <div class="col-12">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" value="<?= $name1 ?>" readonly>
                            </div>

                            <!-- Wallet -->
                            <div class="col-12">
                                <label class="form-label">Purchase Wallet</label>
                                <input type="text" class="form-control" value="<?= $fundWallet ?>" readonly>
                            </div>

                            <!-- Package -->
                            <div class="col-12">
                                <label class="form-label">Next Package</label>
                                <select class="form-control" name="packageId" required>
                                    <option value="">Select Package</option>
                                    <?php
                                    $queryBaseAmount = mysqli_query(
                                        $con,
                                        "SELECT packageStart 
                                         FROM meddolic_config_package_type 
                                         WHERE packageStart >= 50 
                                         LIMIT 1"
                                    );
                                    $baseAmount = mysqli_fetch_assoc($queryBaseAmount)['packageStart'];

                                    for ($i = 1; $i <= 200; $i++) {
                                        $amount = $baseAmount * $i;
                                        ?>
                                        <option value="<?= $amount ?>">
                                            $ <?= $amount ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <!-- Transaction Password -->
                            <div class="col-12">
                                <label class="form-label">Transaction Password</label>
                                <input type="password" name="trnPassword" class="form-control"
                                    placeholder="Enter transaction password" required>
                            </div>

                            <!-- Buttons -->
                            <div class="col-12 text-center mt-3">
                                <button type="submit" name="startInvest" class="btn btn-primary px-4">
                                    Submit
                                </button>
                                <button type="reset" class="btn btn-light px-4">
                                    Reset
                                </button>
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

                        <h4 class="card-title mb-3">Investment History</h4>

                        <div class="table-responsive">
                            <table class="table table-bordered zero-configuration"id="example">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>User ID</th>
                                        <th>Name</th>
                                        <th>Investment Amount</th>
                                        <th>Purchase Date</th>
                                        <th>Purchase By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $count = 0;
                                    $queryBuy = mysqli_query($con, "SELECT a.dateTime,a.investAmount,b.user_id,b.name,c.user_id AS activerId,c.name AS activerName FROM meddolic_user_invest_history a, meddolic_user_details b, meddolic_user_details c WHERE (a.loginMemberId='$memberId' OR a.memberId='$memberId') AND a.memberId=b.member_id AND a.loginMemberId=c.member_id ORDER BY a.dateTime DESC");
                                    while ($valBuy = mysqli_fetch_assoc($queryBuy)) {
                                        $count++; ?>
                                        <tr>
                                            <td><?= $count ?></td>
                                            <td><?= $valBuy['user_id'] ?></td>
                                            <td><?= $valBuy['name'] ?></td>
                                            <td><span class="badge badge-success"><i
                                                        class="fa fa-usd"></i><?= $valBuy['investAmount'] ?></span>
                                            </td>
                                            <td><i class="fa fa-clock-o"></i>
                                                <?= date("d-m-Y H:i:s", strtotime($valBuy['dateTime'])); ?></td>
                                            <td><?= $valBuy['activerName'] . " (User ID:" . $valBuy['activerId'] . ")"; ?>
                                            </td>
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

