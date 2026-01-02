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



        <div class="row mt-4">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-3">Direct Income</h4>

                        <div class="table-responsive">
                         <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>UserId</th>
                                <th>Name</th>
                                <th>Invest Amount</th>
                                <th>Cashback Received</th>
                                <th>Invest Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            function roiReceived($con, $memberId, $summaryId)
                            {
                                $query = mysqli_query($con, "SELECT sum(incomeAmount) from meddolic_user_cashback_income_details WHERE summary_id='$summaryId' AND member_id='$memberId' AND status=1");
                                $val1 = mysqli_fetch_array($query);
                                $total = $val1[0];
                                if ($total != "") {
                                    echo "<span class='badge badge-success'>$ " . $total . "</span>";
                                } else {
                                    echo "<span class='badge badge-danger'>$ 0.00</span>";
                                }
                            }
                            $count = 0;
                            $queryInvest = mysqli_query($con, "SELECT a.summary_id,a.member_id,a.packagePrice,a.date_Time,a.status,b.user_id,b.name FROM meddolic_user_cashback_income_summary a, meddolic_user_details b WHERE a.member_id='$memberId' AND a.member_id=b.member_id ORDER BY a.date_Time DESC");
                            while ($valInvest = mysqli_fetch_assoc($queryInvest)) {
                                $count++; ?>
                                <tr>
                                    <td><?= $count ?></td>
                                    <td><?= $valInvest['user_id'] ?></td>
                                    <td><?= $valInvest['name'] ?></td>
                                    <td><span class="badge badge-success">$ <?= $valInvest['packagePrice'] ?></span></td>
                                    <td><?= roiReceived($con, $memberId, $valInvest['summary_id']) ?></td>
                                    <td><i class="fa fa-clock-o"></i>
                                        <?= date("d-m-Y H:i:s", strtotime($valInvest['date_Time'])); ?></td>
                                    <td><?php if ($valInvest['status'] == 1)
                                        echo "<span class='badge badge-primary'>RUNNING</span>";
                                    else if ($valInvest['status'] == 0)
                                        echo "<span class='badge badge-success'>COMPLETED</span>";
                                    else if ($valInvest['status'] == 2)
                                        echo "<span class='badge badge-success'>COMPLETED</span>"; ?>
                                    </td>
                                    <td><a href="roiincomedetails?summary_id=<?= $valInvest['summary_id'] ?>"
                                            class="btn btn-light btn-xs"><i class="fa fa-eye"></i> More </a></td>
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