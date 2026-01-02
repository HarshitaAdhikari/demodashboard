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

                        <h4 class="card-title mb-3">Level Income</h4>

                        <div class="table-responsive">
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>UserId</th>
                                        <th>Name</th>
                                        <th>Level</th>
                                        <th>Level Income</th>
                                        <th>Date</th>
                                        <th>Income From</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $count = 0;
                                    $queryLevel = mysqli_query($con, "SELECT a.dateTime,a.levelIncome,a.level,b.name,b.user_id,c.user_id AS childID,c.name AS childName FROM meddolic_user_level_income a, meddolic_user_details b, meddolic_user_details c WHERE a.memberId=b.member_id AND a.childId=c.member_id AND  a.memberId='$memberId' ORDER BY a.dateTime DESC");
                                    while ($valLevel = mysqli_fetch_assoc($queryLevel)) {
                                        $count++; ?>
                                        <tr>
                                            <td><?= $count ?></td>
                                            <td><?= $valLevel['user_id'] ?></td>
                                            <td><?= $valLevel['name'] ?></td>
                                            <td>Level <?= $valLevel['level'] ?></td>
                                            <td><span class="badge badge-success"><i class="fa-solid fa fa-usd"></i>
                                                    <?= $valLevel['levelIncome'] ?></span></td>
                                            <td><i class="fa-regular fa-clock"></i>
                                                <?= date("d-m-Y H:i:s", strtotime($valLevel['dateTime'])) ?></td>
                                            <td><?= $valLevel['childID'] ?></td>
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