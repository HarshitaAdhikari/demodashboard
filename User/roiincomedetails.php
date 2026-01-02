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
                                <th>Sr No.</th>
                                <th>User Id</th>
                                <th>Name</th>
                                <th>Amount</th>
                                <th>Income Day</th>
                                <th>Release Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $count = 0;
                            $queryDeal = mysqli_query($con, "SELECT a.incomeAmount,a.date_time,b.user_id,b.name FROM meddolic_user_cashback_income_details a, meddolic_user_details b WHERE a.summary_id='$_GET[summary_id]' AND a.member_id=b.member_id ORDER BY a.date_time ASC");
                            while ($valDeal = mysqli_fetch_assoc($queryDeal)) {
                                $count++; ?>
                                <tr>
                                    <td><?= $count ?></td>
                                    <td><?= $valDeal['user_id'] ?></td>
                                    <td><?= $valDeal['name'] ?></td>
                                    <td><span class="badge badge-success">$ <?= $valDeal['incomeAmount'] ?></span></td>
                                    <td><?= $count ?> Day</td>
                                    <td><i class="fa fa-clock-o"></i>
                                        <?= date("d-m-Y H:i:s", strtotime($valDeal['date_time'])); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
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