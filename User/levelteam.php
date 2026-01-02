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

                        <h4 class="card-title mb-3">Level Team</h4>

                        <div class="table-responsive">
                            <table id="example" class="table table-striped table-bordered zero-configuration" style="width:100%">
                           <thead>
                            <tr>
                                <th>#</th>
                                <th>Level Number</th>
                                <th>Total member</th>
                                <th>Total Business</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            function totalLevelIncome($con, $memberId, $level)
                            {
                                $queryLevel = "SELECT SUM(levelIncome) FROM meddolic_user_level_income WHERE memberId='$memberId' AND level='$level'";
                                $result = mysqli_query($con, $queryLevel);
                                $valLevel = mysqli_fetch_array($result);
                                return isset($valLevel[0]) ? $valLevel[0] : 0;
                            }

                            for ($level = 1; $level <= 10; $level++) {
                                $queryMember = mysqli_query($con, "SELECT COUNT(1) FROM meddolic_user_child_ids WHERE member_id='$memberId' AND level='$level'");
                                $valMember = mysqli_fetch_array($queryMember);

                                $totalIncome = totalLevelIncome($con, $memberId, $level);
                                ?>
                                <tr>
                                    <td><?= $level ?></td>
                                    <td>Level <?= $level ?></td>
                                    <td class="text-success"><i class="bi bi-person"></i>
                                        <?= isset($valMember[0]) ? $valMember[0] : '0'; ?></td>
                                    <td><span class="badge bg-success"><i class="bi bi-currency-dollar"></i>
                                            <?= $totalIncome ?></span></td>
                                    <td><a href="levelTeamDetails?MemberId=<?= $memberId ?>&LevelId=<?= $level ?>"
                                            class="btn btn-primary btn-sm">View</a></td>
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

