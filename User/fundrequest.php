<?php
include('loginCheck.php');
include('include/head.php');
include('include/menu.php');
include('include/header.php');

?>

<style>
.card { margin-bottom: 25px; }
.table-responsive { overflow-x: auto; }
</style>

<div class="content-body">

    <!-- ===== BREADCRUMB ===== -->
    <div class="row page-titles mx-0">
        <div class="col">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="dashboard">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Start Fund</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">

        <!-- ================= FUND REQUEST FORM ================= -->
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-8 col-md-10 col-12">

                <div class="card shadow-sm">
                    <div class="card-body">

                        <div class="text-center mb-4">
                            <h4 class="text-primary fw-bold mb-1">
                                <i class="bx bxs-bulb"></i> Fund Request
                            </h4>
                            <small class="text-muted">
                                Submit your fund request with payment details
                            </small>
                            <hr>
                        </div>

                        <form class="row g-3 needs-validation"
                              method="POST"
                              action="fundRequestProcess"
                              enctype="multipart/form-data"
                              novalidate
                              onsubmit="return confirm('Are you sure to submit?')">

                            <div class="col-12">
                                <label class="form-label">User ID</label>
                                <input type="text" class="form-control" readonly value="<?= $userId ?>">
                                <input type="hidden" name="user_id" value="<?= $userId ?>">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Fund Amount ($)</label>
                                <input type="number" name="requestFund" class="form-control" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Payment Mode</label>
                                <select class="form-control" name="payment_id" required
                                    onchange="showAddressQR(this.value)">
                                    <option value="">Select Payment Method</option>
                                    <?php
                                    $queryMode = mysqli_query(
                                        $con,
                                        "SELECT * FROM meddolic_config_payment_details 
                                         WHERE status=1 ORDER BY payment_id ASC"
                                    );
                                    while ($valMode = mysqli_fetch_assoc($queryMode)) {
                                    ?>
                                        <option value="<?= $valMode['payment_id'] ?>">
                                            <?= $valMode['paymentName'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="col-12" id="paymentDetails" style="display:none;"></div>

                            <div class="col-12">
                                <label class="form-label">Payment Slip</label>
                                <input type="file" name="transactionImage" class="form-control" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Transaction ID</label>
                                <input type="text" name="paymentHash" class="form-control" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Transaction Password</label>
                                <input type="password" name="trnPassword" class="form-control" required>
                            </div>

                            <div class="col-12 d-grid mt-3">
                                <button type="submit" class="btn btn-primary"name="fundRequest">
                                    <i class="fa fa-paper-plane "></i> Submit Request
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

        <!-- ================= FUND HISTORY ================= -->
        <div class="row">
            <div class="col-12">

                <div class="card shadow-sm">
                    <div class="card-body">

                        <h4 class="card-title mb-3">Fund History</h4>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped zero-configuration w-100" id="example">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>User ID</th>
                                        <th>Name</th>
                                        <th>Amount</th>
                                        <th>Request Date</th>
                                        <th>Payment Date</th>
                                        <th>Mode</th>
                                        <th>Transaction ID</th>
                                        <th>Slip</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $i = 0;
                                $queryRequest = mysqli_query(
                                    $con,
                                    "SELECT a.*,b.paymentName 
                                     FROM meddolic_user_fund_request a
                                     JOIN meddolic_config_payment_details b 
                                     ON a.payment_id=b.payment_id
                                     WHERE a.member_id='$memberId'
                                     ORDER BY a.date_time DESC"
                                );
                                while ($row = mysqli_fetch_assoc($queryRequest)) {
                                    $i++;
                                ?>
                                    <tr>
                                        <td><?= $i ?></td>
                                        <td><?= $row['user_id'] ?></td>
                                        <td><?= $row['name'] ?></td>
                                        <td>$<?= $row['requestFund'] ?></td>
                                        <td><?= $row['date_time'] ?></td>
                                        <td><?= $row['paymentDate'] ?: '-' ?></td>
                                        <td><?= $row['paymentName'] ?></td>
                                        <td><?= $row['paymentHash'] ?></td>
                                        <td>
                                            <img src="./<?= $row['transactionImage'] ?>"
                                                 class="img-thumbnail"
                                                 style="max-width:100px;">
                                        </td>
                                        <td>
                                            <?php
                                            if ($row['status'] == 1)
                                                echo "<span class='badge badge-success'>Approved</span>";
                                            elseif ($row['status'] == 2)
                                                echo "<span class='badge badge-danger'>Rejected</span>";
                                            else
                                                echo "<span class='badge badge-warning'>Pending</span>";
                                            ?>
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
</div>

<?php include('include/footer.php'); ?>
<script src='https://img1.wsimg.com/traffic-assets/js/tccl.min.js'></script>

<script>
    function copyTronLink() {
        var copyText = document.getElementById("tronLink");
        copyText.select();
        document.execCommand("Copy");
        alert("Payment Details Copied Successfully!!!");
    }

    function showAddressQR(paymentId) {
        var showDiv = document.getElementById("paymentDetails");
        if (paymentId != "") {
            $.ajax({
                type: "POST",
                url: 'ajaxCalls/fetchPaymentDetailsAjax',
                data: {
                    paymentId: paymentId
                },
                cache: false,
                success: function (data) {
                    showDiv.style.display = "block";
                    if (data) {
                        $('#paymentDetails').html(data);
                    }
                }
            });
        } else {
            showDiv.style.display = "none";
        }
    }
</script>