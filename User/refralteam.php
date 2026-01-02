<?php
include('loginCheck.php');
include('include/head.php');
include('include/menu.php');
include('include/header.php');

function totalInvest($con, $memberId)
{
    $queryInvest = mysqli_query($con, "SELECT SUM(investAmount) FROM meddolic_user_invest_history WHERE memberId='$memberId'");
    $valInvest = mysqli_fetch_array($queryInvest);
    if ($valInvest[0] != "") {
        return $valInvest[0];
    } else {
        return "0.00";
    }
}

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


       
        <div class="row mt-4">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-3">Refral Team</h4>

                        <div class="table-responsive">
                            <table id="example" class="table table-striped table-bordered zero-configuration" style="width:100%">
                                <thead>
                            <tr>
                                <th>#</th>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Register Date</th>
                                <th>Status</th>
                                <th>Active Date</th>
                                <th>Total Invest</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $count = 0;
                            $queryDirect = mysqli_query($con, "SELECT member_id,user_id,name,email_id,phone,date_time,topup_flag,activation_date FROM meddolic_user_details WHERE sponser_id='$memberId' ORDER BY date_time DESC");
                            while ($valDirect = mysqli_fetch_assoc($queryDirect)) {
                                $count++; ?>
                                <tr>
                                    <td><?= $count ?></td>
                                    <td><?= $valDirect['user_id'] ?></td>
                                    <td><?= $valDirect['name'] ?></td>
                                    <td><?= $valDirect['email_id'] ?></td>
                                    <td><?= $valDirect['phone'] ?></td>
                                    <td><i class="bi bi-clock"></i>
                                        <?= date("d-m-Y H:i:s", strtotime($valDirect['date_time'])); ?></td>
                                    <td>
                                        <?php if ($valDirect['topup_flag'] == 1): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $valDirect['activation_date'] ?></td>
                                    <td><span class="badge bg-success"><i class="bi bi-currency-rupee"></i>
                                            <?= totalInvest($con, $valDirect['member_id']) ?></span></td>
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

