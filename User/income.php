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
                <li class="breadcrumb-item"><a href="dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Start Fund</li>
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
                                <i class="bx bxs-bulb me-1"></i>
                                Income Wallet to Purchase Wallet!
                            </h5>
                            <small class="text-muted">
                                Share your fund goals or a fun fact about yourself
                            </small>
                            <hr>
                        </div>

                        <form class="row g-3 needs-validation" novalidate action="mainToFundProcess" method="post">

                            <!-- User Id -->
                            <div class="col-md-12">
                                <label class="form-label">User Id</label>
                                <input type="text" name="sponser_id" id="sponser_id" class="form-control" 
                                    value="<?= $userId ?>" readonly>
                            </div>

                            <!-- Name -->
                            <div class="col-md-12">
                                <label class="form-label">Name</label>
                                <input type="text" id="sponser_name" class="form-control" 
                                    value="<?= $userName ?>" disabled>
                            </div>

                            <!-- Income Wallet Balance -->
                            <div class="col-md-12">
                                <label class="form-label">Income Wallet Balance</label>
                                <input type="text" name="incomeWallet" class="form-control" 
                                    value="<?= $incomeWallet ?>" readonly>
                            </div>

                            <!-- Fund Wallet Balance -->
                            <div class="col-md-12">
                                <label class="form-label">Purchase Wallet Balance</label>
                                <input type="text" name="fundWallet" class="form-control" 
                                    value="<?= $fundWallet ?>" readonly>
                            </div>

                            <!-- Amount to Transfer -->
                            <div class="col-md-12">
                                <label class="form-label">Amount To Transfer</label>
                                <input type="number" id="amount" name="amount" class="form-control" 
                                    placeholder="e.g. Transfer Amount" required min="100" max="8000" onkeypress="return onlynum(event)">
                            </div>

                            <!-- Transaction Password -->
                            <div class="col-md-12">
                                <label class="form-label">Transaction Password</label>
                                <input type="password" name="trnPassword" id="trnPassword" class="form-control"
                                    placeholder="Enter your transaction password" required>
                                <div class="invalid-feedback">Please enter your transaction password.</div>
                            </div>

                            <!-- Submit -->
                            <div class="col-md-12">
                                <div class="d-md-flex d-grid align-items-center gap-3">
                                    <input type="hidden" name="loginMemberId" value="<?= $memberId ?>">
                                    <button type="submit" class="btn btn-white px-4" name="fundTransfer" value="Transfer">Submit</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>

        <!-- ================= FUND HISTORY TABLE ================= -->
        <div class="row mt-4">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-3">Income Wallet to Purchase Wallet History</h4>

                        <div class="table-responsive">
                            <table id="example" class="table table-striped table-bordered zero-configuration" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>User ID</th>
                                        <th>Name</th>
                                        <th>Transfer Amount</th>
                                        <th>Transfer Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $count = 0;
                                    $queryTransfer = mysqli_query($con, "SELECT a.transferAmount, a.transferDate, a.incomeWallet, a.fundWallet, b.user_id, b.name FROM meddolic_user_income_wallet_transfer a, meddolic_user_details b WHERE a.memberId='$memberId' AND a.memberId=b.member_id ORDER BY a.transferDate DESC");
                                    while($valTransfer = mysqli_fetch_assoc($queryTransfer)) {
                                        $count++; 
                                    ?>
                                    <tr>
                                        <td><?= $count ?></td>
                                        <td><?= $valTransfer['user_id'] ?></td>
                                        <td><?= $valTransfer['name'] ?></td>
                                        <td><span class="badge badge-danger"><i class="fa fa-usd"></i> <?= $valTransfer['transferAmount'] ?></span></td>
                                        <td><i class="fa fa-clock-o"></i> <?= date("d-m-Y H:i:s", strtotime($valTransfer['transferDate'])) ?></td>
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

