<?php
include('loginCheck.php');
include('include/head.php');
include('include/menu.php');
include('include/header.php');

// Get total direct referrals
$queryDirect = mysqli_query($con, "SELECT COUNT(1) FROM meddolic_user_details WHERE sponser_id='$memberId' AND topup_flag=1");
$valDirect = mysqli_fetch_array($queryDirect);
$totalDirect = $valDirect[0];

// Get withdraw config
$queryAmount = mysqli_query($con, "SELECT withdrawCharge, minimumWithdraw FROM meddolic_config_misc_setting LIMIT 1");
$valAmount = mysqli_fetch_assoc($queryAmount);
$withdrawCharge = $valAmount['withdrawCharge'];
$minimumWithdraw = $valAmount['minimumWithdraw'];

// Generate session token for withdraw form
unset($_SESSION['withdrawTokenSet']);
$randToken = rand(1111, 9999) . time() . date('s');
$newToken = md5($randToken);
$_SESSION['withdrawTokenSet'] = $newToken;

?>

<style>
.content-body {
    min-height: calc(100vh - 70px);
    padding-bottom: 30px;
}
.table-responsive {
    overflow-x: auto;
}
.card {
    margin-bottom: 20px;
}
</style>

<div class="content-body">
    <!-- Breadcrumb -->
    <div class="row page-titles mx-0">
        <div class="col">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Withdraw</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">

        <!-- Withdraw Form -->
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-9 col-md-10 col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="text-center text-primary mb-4">
                            <i class="bx bx-wallet me-1"></i> Withdraw Request
                        </h4>
                        <hr>
                        <form action="walletWithdrawProcess.php" method="post">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>User ID</label>
                                    <input type="text" name="user_id" class="form-control" readonly value="<?= htmlspecialchars($userId) ?>">
                                    <input type="hidden" name="member_id" value="<?= $memberId ?>">
                                    <input type="hidden" name="goodFile" value="<?= $newToken ?>">
                                    <input type="hidden" name="withdrawCharge" value="<?= $withdrawCharge ?>">
                                    <input type="hidden" name="minimumWithdraw" value="<?= $minimumWithdraw ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Name</label>
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($userName) ?>" readonly>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Income Wallet Balance</label>
                                    <input type="text" class="form-control" value="<?= $incomeWallet ?>" readonly>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Select Wallet</label>
                                    <select class="form-control" name="paymentId" required>
                                        <option value="">Select Wallet</option>
                                        <?php
                                        $walletQuery = mysqli_query($con, "SELECT a.payment_id, a.walletAddress, b.currencyName
                                            FROM meddolic_user_wallet_address_details a
                                            JOIN meddolic_config_currency_list b 
                                            ON a.currency_id=b.currency_id
                                            WHERE a.member_id='$memberId' AND a.status=1");
                                        while ($wallet = mysqli_fetch_assoc($walletQuery)) {
                                            $walletOption = htmlspecialchars($wallet['currencyName'] . ' - ' . $wallet['walletAddress']);
                                            echo "<option value='{$wallet['payment_id']}'>{$walletOption}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Withdraw Amount</label>
                                    <input type="number" name="withdrawAmount" class="form-control" required min="1" step="0.01">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Transaction Password</label>
                                    <input type="password" name="trnPassword" class="form-control" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mt-3" name="walletWithdraw" value="Withdraw">
                                <i class="fa fa-paper-plane"></i> Submit Withdraw
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Withdraw History -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title mb-3">Withdraw History</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped zero-configuration w-100">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>User ID</th>
                                        <th>Amount</th>
                                        <th>Net Amount</th>
                                        <th>Order ID</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Payment Date</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 0;
                                    $withdrawQuery = mysqli_query($con, "SELECT a.*, b.user_id
                                        FROM meddolic_user_wallet_withdrawal_crypto a
                                        JOIN meddolic_user_details b 
                                        ON a.member_id=b.member_id
                                        WHERE a.member_id='$memberId'
                                        ORDER BY a.id DESC");
                                    while ($row = mysqli_fetch_assoc($withdrawQuery)) {
                                        $i++;
                                        $status = '';
                                        if ($row['released'] == 0) $status = "<span class='badge badge-primary'>PENDING</span>";
                                        elseif ($row['released'] == 1) $status = "<span class='badge badge-success'>RELEASED</span>";
                                        elseif ($row['released'] == 2) $status = "<span class='badge badge-warning'>PROCESSING</span>";
                                        else $status = "<span class='badge badge-danger'>REJECTED</span>";

                                        echo "<tr>
                                            <td>{$i}</td>
                                            <td>{$row['user_id']}</td>
                                            <td class='text-danger'>{$row['amount']}</td>
                                            <td class='text-success'>{$row['netAmount']}</td>
                                            <td>{$row['orderid']}</td>
                                            <td>" . date("d-m-Y H:i", strtotime($row['date_time'])) . "</td>
                                            <td>{$status}</td>
                                            <td>" . ($row['payment_date'] ?: '-') . "</td>
                                            <td>" . ($row['remarks'] ?: '-') . "</td>
                                        </tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include('include/footer.php'); ?>

<script>
$(document).ready(function () {
    $('.zero-configuration').DataTable({
        pageLength: 10,
        scrollX: true
    });
});
</script>
