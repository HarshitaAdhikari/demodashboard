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
              <table id="example" class="table table-striped table-bordered" style="width:100%">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Join Date</th>
                    <th>Status</th>
                    <th>Active Date</th>
                    <th>Level Income</th>
                    <th>Total Invest</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  function totalInvest($con, $memberId)
                  {
                    $queryInvest = mysqli_query($con, "SELECT SUM(investAmount) FROM meddolic_user_invest_history WHERE memberId='$memberId'");
                    $valInvest = mysqli_fetch_array($queryInvest);
                    return isset($valInvest[0]) ? $valInvest[0] : 0;
                  }

                  function levelIncome($con, $memberId, $level)
                  {
                    $queryLevel = mysqli_query($con, "SELECT SUM(levelIncome) FROM meddolic_user_level_income WHERE childId='$memberId' AND level='$level'");
                    $valLevelInvest = mysqli_fetch_array($queryLevel);
                    return isset($valLevelInvest[0]) ? $valLevelInvest[0] : 0;
                  }

                  $count = 0;
                  $level = $_GET['LevelId'];
                  $queryTeam = mysqli_query($con, "SELECT a.member_id,a.user_id,a.name,a.date_time,a.activation_date,a.topup_flag FROM meddolic_user_details a, meddolic_user_child_ids b WHERE a.member_id=b.child_id AND b.member_id='$memberId' AND b.level='$level' ORDER BY b.date_time DESC");

                  while ($valTeam = mysqli_fetch_assoc($queryTeam)) {
                    $count++;
                    $memberId = $valTeam['user_id'];

                    $memberIdQuery = mysqli_query($con, "SELECT member_id FROM meddolic_user_details WHERE user_id = '" . mysqli_real_escape_string($con, $memberId) . "'");
                    $memberIdResult = mysqli_fetch_assoc($memberIdQuery);

                    $levelTotalIncome = levelIncome($con, $memberIdResult['member_id'], $level);
                    ?>
                    <tr>
                      <td><?= $count ?></td>
                      <td><?= $valTeam['user_id'] ?></td>
                      <td><?= $valTeam['name'] ?></td>
                      <td><i class="bi bi-clock"></i> <?= date("d-m-Y H:i:s", strtotime($valTeam['date_time'])); ?></td>
                      <td>
                        <?php if ($valTeam['topup_flag'] == 1): ?>
                          <span class="status-badge status-active">Active</span>
                        <?php else: ?>
                          <span class="status-badge status-rejected">Inactive</span>
                        <?php endif; ?>
                      </td>
                      <td><?= $valTeam['activation_date'] ?></td>
                      <td>$<?= number_format($levelTotalIncome, 2) ?></td>
                      <td>$<?= number_format(totalInvest($con, $memberIdResult['member_id']), 2) ?></td>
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