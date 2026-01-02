<?php
//Wallet Add & Statement Add Code Starts//
function incomeEntry($con, $memberId, $trnId, $incomeAmount, $statementId, $d)
{
  mysqli_query($con, "INSERT INTO meddolic_user_wallet_statement (member_id,wallet_statement_id,deb_cr,amount,date_time,trn_id) VALUES ('$memberId','$statementId',2,'$incomeAmount','$d','$trnId')");
  mysqli_query($con, "UPDATE meddolic_user_details SET workingWallet=workingWallet+'$incomeAmount' WHERE member_id='$memberId'");
  // mysqli_query($con, "UPDATE meddolic_user_details SET wallet=wallet+'$incomeAmount' WHERE member_id='$memberId'");
}
function nonWorkingIncomeEntry($con, $memberId, $trnId, $incomeAmount, $statementId, $d)
{
  mysqli_query($con, "INSERT INTO meddolic_user_wallet_statement (member_id,wallet_statement_id,deb_cr,amount,date_time,trn_id) VALUES ('$memberId','$statementId',2,'$incomeAmount','$d','$trnId')");
  mysqli_query($con, "UPDATE meddolic_user_details SET nonWorkingWallet=nonWorkingWallet+'$incomeAmount' WHERE member_id='$memberId'");
  // mysqli_query($con, "UPDATE meddolic_user_details SET wallet=wallet+'$incomeAmount' WHERE member_id='$memberId'");
}
//Wallet Add & Statement Add Code Ends//

//User capping Income Get Function Code Start//

function userAllIncomeGet($con, $memberId)
{
  $queryCurrent = mysqli_query($con, "SELECT SUM(investAmount) FROM meddolic_user_invest_history WHERE memberId='$memberId'");
  $valCurrent = mysqli_fetch_array($queryCurrent);
  $investmentAmount = $valCurrent[0];
  $cappingLimit = $investmentAmount * 2;

  $queryAll = mysqli_query($con, "SELECT
      (SELECT SUM(incomeAmount) FROM meddolic_user_cashback_income_details WHERE member_id='$memberId' AND status=1 ) AS roiIncome,
      (SELECT SUM(levelIncome) FROM meddolic_user_roi_level_income WHERE memberId='$memberId' AND releaseStatus=1) AS dailyLevelIncome");
  $valAll = mysqli_fetch_assoc($queryAll);
  $roiIncome = $valAll['roiIncome'];
  $dailyLevelIncome = $valAll['dailyLevelIncome'];
  $totalGet = $roiIncome + $dailyLevelIncome;
  $newObj = new stdClass;
  $newObj->totalGet = $totalGet;
  $newObj->cappingLimit = $cappingLimit;
  return $newObj;
}


// Roi Level income start
function releaseRoiLevelIncome($con, $memberId, $investAmount, $dailyIncome, $d)
{
  $queryMain = mysqli_query($con, "SELECT a.sponser_id,b.topup_flag FROM meddolic_user_details a, meddolic_user_details b WHERE a.member_id='$memberId' AND a.sponser_id=b.member_id");
  $valMain = mysqli_fetch_assoc($queryMain);
  $parentId = $valMain['sponser_id'];
  $topupFlag = $valMain['topup_flag'];
  $level = 1;
  while ($parentId && $level <= 10) {
    if ($topupFlag == 1) {
      $queryConfig = mysqli_query($con, "SELECT levelPercent,directNeed FROM meddolic_config_roi_level_income WHERE level='$level'");
      $valConfig = mysqli_fetch_assoc($queryConfig);
      $levelPercent = $valConfig['levelPercent'];
      $directNeed = $valConfig['directNeed'];
      $levelIncome = $dailyIncome * $levelPercent / 100;

      $userIncomeGet = userAllIncomeGet($con, $parentId);
      $totalGet = $userIncomeGet->totalGet;
      $cappingLimit = $userIncomeGet->cappingLimit;
      $totalFinal = $totalGet + $levelIncome;
      if ($totalFinal >= $cappingLimit) {
        $finalDailyLevelIn = $cappingLimit - $totalGet;
        $newRestBal = $cappingLimit - ($totalGet + $finalDailyLevelIn);
      } else {
        $finalDailyLevelIn = $levelIncome;
        $newRestBal = $cappingLimit - ($totalGet + $finalDailyLevelIn);
      }

      if ($finalDailyLevelIn != 0 && $finalDailyLevelIn != "" && $finalDailyLevelIn > 0) {
        $queryDirect = mysqli_query($con, "SELECT COUNT(1) FROM meddolic_user_details WHERE sponser_id='$parentId' AND topup_flag=1");
        $valDirect = mysqli_fetch_array($queryDirect);
        if ($valDirect[0] >= $directNeed) {
          $queryIn = mysqli_query($con, "INSERT INTO meddolic_user_roi_level_income (memberId,childId,levelIncome,level,levelPercent,packagePrice,dateTime) VALUES ('$parentId','$memberId','$finalDailyLevelIn','$level','$levelPercent','$investAmount','$d')");
          $investInId = $con->insert_id;
          nonWorkingIncomeEntry($con, $parentId, $investInId, $finalDailyLevelIn, 1, $d);
        }
      }
    }
    $querylevel = mysqli_query($con, "SELECT a.sponser_id,b.topup_flag FROM meddolic_user_details a, meddolic_user_details b WHERE a.member_id='$parentId' AND a.sponser_id=b.member_id");
    $valLevel = mysqli_fetch_assoc($querylevel);
    $parentId = $valLevel['sponser_id'];
    $topupFlag = $valLevel['topup_flag'];
    $level++;
  }
}
// Roi Level Income End 

//  Level income start
function releaseLevelIncome($con, $memberId, $topupFlagChild, $investAmount, $d)
{
  $queryMain = mysqli_query($con, "SELECT a.sponser_id,b.topup_flag FROM meddolic_user_details a, meddolic_user_details b WHERE a.member_id='$memberId' AND a.sponser_id=b.member_id");
  $valMain = mysqli_fetch_assoc($queryMain);
  $parentId = $valMain['sponser_id'];
  $topupFlag = $valMain['topup_flag'];
  $level = 1;
  while ($parentId && $level <= 10) {
    if ($topupFlag == 1) {
      $queryConfig = mysqli_query($con, "SELECT levelPercent,directNeed FROM meddolic_config_level_income WHERE level='$level'");
      $valConfig = mysqli_fetch_assoc($queryConfig);
      $levelPercent = $valConfig['levelPercent'];
      $directNeed = $valConfig['directNeed'];
      $levelIncome = $investAmount * $levelPercent / 100;
      $finalDailyLevelIn = $levelIncome;

      if ($finalDailyLevelIn != 0 && $finalDailyLevelIn != "" && $finalDailyLevelIn > 0) {
        $queryDirecttt = mysqli_query($con, "SELECT COUNT(1) FROM meddolic_user_level_income WHERE memberId='$parentId' AND childId='$memberId'");
        $valDirecttt = mysqli_fetch_array($queryDirecttt);
        $queryDirect = mysqli_query($con, "SELECT COUNT(1) FROM meddolic_user_details WHERE sponser_id='$parentId' AND topup_flag=1");
        $valDirect = mysqli_fetch_array($queryDirect);
        if ($valDirect[0] >= $directNeed && $valDirecttt[0] == 0) {
          $queryIn = mysqli_query($con, "INSERT INTO meddolic_user_level_income (memberId,childId,levelIncome,level,levelPercent,packageAmount,dateTime) VALUES ('$parentId','$memberId','$finalDailyLevelIn','$level','$levelPercent','$investAmount','$d')");
          $investInId = $con->insert_id;
          incomeEntry($con, $parentId, $investInId, $finalDailyLevelIn, 1, $d);
        }
      }
    }
    $querylevel = mysqli_query($con, "SELECT a.sponser_id,b.topup_flag FROM meddolic_user_details a, meddolic_user_details b WHERE a.member_id='$parentId' AND a.sponser_id=b.member_id");
    $valLevel = mysqli_fetch_assoc($querylevel);
    $parentId = $valLevel['sponser_id'];
    $topupFlag = $valLevel['topup_flag'];
    $level++;
  }
}
//  Level Income End

//Reward Income Code Starts
function releaseRewardIncome($con, $parentId, $rewardId, $totalBusiness, $rewardName, $rewardIncome, $d)
{
  $items = array();
  $totalBus = 0;
  $queryBusss = mysqli_query($con, "SELECT member_id FROM meddolic_user_details WHERE sponser_id='$parentId' ORDER BY activation_date ASC");
  while ($valDirect = mysqli_fetch_assoc($queryBusss)) {
    $directId = $valDirect['member_id'];

    $queryOwn = mysqli_query($con, "SELECT SUM(investAmount) FROM meddolic_user_invest_history WHERE memberId='$directId'");
    $valOwn = mysqli_fetch_array($queryOwn);

    $queryBus = mysqli_query($con, "SELECT SUM(investAmount) FROM meddolic_user_invest_history WHERE memberId IN ( SELECT child_id FROM meddolic_user_child_ids WHERE member_id='$directId' AND topup_status=1)");
    $valBus = mysqli_fetch_array($queryBus);
    $netBus = $valBus[0] + $valOwn[0];
    $totalBus += $netBus;
    $items[] = $netBus;
  }

  $queryOwn11 = mysqli_query($con, "SELECT COUNT(1) FROM meddolic_user_child_ids WHERE member_id='$parentId' AND topup_status=1");
  $valOwn11 = mysqli_fetch_array($queryOwn11);
  $directCount = $valOwn11[0];

  $queryCo = mysqli_query($con, "SELECT salaryId,teamBusiness,directNeed,rewardPercent FROM meddolic_config_salary_income WHERE salaryId='$rewardId'");
  $valCo = mysqli_fetch_assoc($queryCo);
  $salaryId = $valCo['salaryId'];
  $teamBusiness = $valCo['teamBusiness'];
  $directNeed = $valCo['directNeed'];
  $salaryPercent = $valCo['rewardPercent'];

  $teambuss = $salaryPercent * $totalBusiness;
  $salaryIncome = $totalBus * $salaryPercent / 100;

  // $dueDate = date('Y-m-d H:i:s', strtotime($d . ' +1 month'));
  $dueDate = date('Y-m-d H:i:s', strtotime($d . ' +10 minutes'));

  if ($totalBus >= $totalBusiness) {
    $queryMain1 = mysqli_query($con, "SELECT rewardRank FROM meddolic_user_details  WHERE member_id='$parentId' ");
    $valMain1 = mysqli_fetch_assoc($queryMain1);
    $rewardRankcheck = $valMain1['rewardRank'];
    if ($rewardRankcheck < $rewardId) {

      $queryLd = mysqli_query($con, "INSERT INTO meddolic_user_reward_income (`memberId`,`rewardIncome`,`rewardName`,`dateTime`) VALUES ('$parentId','$rewardIncome','$rewardName','$d')");
      $investInIds = $con->insert_id;
      incomeEntry($con, $parentId, $investInIds, $rewardIncome, 14, $d);
      mysqli_query($con, "UPDATE meddolic_user_details SET rewardRank=rewardRank+1 WHERE member_id='$parentId'");
    }
    $nextRank = $rewardId + 1;
    if ($nextRank <= 5) {
      $queryCo = mysqli_query($con, "SELECT rewardId,totalBusiness,rewardName,rewardIncome FROM meddolic_config_reward_income WHERE rewardId='$nextRank'");
      $valCo = mysqli_fetch_assoc($queryCo);
      $newRewardId = $valCo['rewardId'];
      $totalBusiness = $valCo['totalBusiness'];
      $rewardName = $valCo['rewardName'];
      $rewardIncome = $valCo['rewardIncome'];
      releaseRewardIncome($con, $parentId, $newRewardId, $totalBusiness, $rewardName, $rewardIncome, $d);
    }
  }
}

function relayRewardLoop($con, $memberId, $d)
{
  $queryMain = mysqli_query($con, "SELECT a.member_id,b.rewardRank FROM meddolic_user_child_ids a, meddolic_user_details b WHERE a.child_id='$memberId' AND a.member_id=b.member_id");
  while ($valMain = mysqli_fetch_assoc($queryMain)) {
    $parentId = $valMain['member_id'];
    $currentReward = $valMain['rewardRank'];
    $nextReward = $currentReward + 1;
    if ($nextReward <= 5) {
      $queryConfig = mysqli_query($con, "SELECT rewardId,totalBusiness,rewardName,rewardIncome FROM meddolic_config_reward_income WHERE rewardId='$nextReward'");
      $valConfig = mysqli_fetch_assoc($queryConfig);
      $rewardId = $valConfig['rewardId'];
      $totalBusiness = $valConfig['totalBusiness'];
      $rewardName = $valConfig['rewardName'];
      $rewardIncome = $valConfig['rewardIncome'];

      releaseRewardIncome($con, $parentId, $rewardId, $totalBusiness, $rewardName, $rewardIncome, $d);
    }
  }
}
//Reward Income Code end

// Salary Rank Set Code Starts//
function SalaryReleaseSet($con, $parentId, $salaryId, $teamBusiness, $directNeed, $salaryPercent, $d)
{
  $items = array();
  $totalBus = 0;
  $queryBusss = mysqli_query($con, "SELECT member_id FROM meddolic_user_details WHERE sponser_id='$parentId' ORDER BY activation_date ASC");
  while ($valDirect = mysqli_fetch_assoc($queryBusss)) {
    $directId = $valDirect['member_id'];

    $queryOwn = mysqli_query($con, "SELECT SUM(investAmount) FROM meddolic_user_invest_history WHERE memberId='$directId'");
    $valOwn = mysqli_fetch_array($queryOwn);

    $queryBus = mysqli_query($con, "SELECT SUM(investAmount) FROM meddolic_user_invest_history WHERE memberId IN ( SELECT child_id FROM meddolic_user_child_ids WHERE member_id='$directId' AND topup_status=1)");
    $valBus = mysqli_fetch_array($queryBus);
    $netBus = $valBus[0] + $valOwn[0];
    $totalBus += $netBus;
    $items[] = $netBus;
  }

  $queryOwn11 = mysqli_query($con, "SELECT COUNT(1) FROM meddolic_user_child_ids WHERE member_id='$parentId' AND topup_status=1");
  $valOwn11 = mysqli_fetch_array($queryOwn11);
  $directCount = $valOwn11[0];

  $queryConfig = mysqli_query($con, "SELECT totalBusiness FROM meddolic_config_reward_income WHERE rewardId='$salaryId'");
  $valConfig = mysqli_fetch_assoc($queryConfig);
  $totalBusiness = $valConfig['totalBusiness'];

  $teambuss = $salaryPercent * $totalBusiness;
  $salaryIncome = $totalBus * $salaryPercent / 100;

  // $dueDate = date('Y-m-d H:i:s', strtotime($d . ' +1 month'));
  $dueDate = date('Y-m-d H:i:s', strtotime($d . ' +10 minutes'));
  if ($directCount >= $directNeed && $totalBus >= $teambuss) {

    mysqli_query($con, "UPDATE meddolic_user_salary_summary SET rewardStatus=2 WHERE memberId='$parentId' AND rewardStatus=1");
    $queryLd = mysqli_query($con, "INSERT INTO meddolic_user_salary_summary (`memberId`,`rewardId`,`rewardIncome`,`totalBusiness`,`dateTime`,`dueDate`) VALUES ('$parentId','$salaryId','$salaryIncome','$totalBus','$d','$dueDate')");

    mysqli_query($con, "UPDATE meddolic_user_details SET currentSalary=currentSalary+1 WHERE member_id='$parentId'");
    $nextReward = $salaryId + 1;

    if ($nextReward <= 5) {

      $queryRe = mysqli_query($con, "SELECT salaryId,teamBusiness,directNeed,rewardPercent FROM meddolic_config_salary_income WHERE salaryId='$nextReward'");
      $valRe = mysqli_fetch_assoc($queryRe);
      $salaryId = $valRe['salaryId'];
      $teamBusiness = $valRe['teamBusiness'];
      $directNeed = $valRe['directNeed'];
      $salaryPercent = $valRe['rewardPercent'];

      SalaryReleaseSet($con, $parentId, $salaryId, $teamBusiness, $directNeed, $salaryPercent, $d);
    }
  }
}

function relaySalaryLoop($con, $memberId, $d)
{
  $queryMain = mysqli_query($con, "SELECT a.member_id,b.rewardRank FROM meddolic_user_child_ids a, meddolic_user_details b WHERE a.child_id='$memberId' AND a.member_id=b.member_id");
  while ($valMain = mysqli_fetch_assoc($queryMain)) {
    $parentId = $valMain['member_id'];
    $currentReward = $valMain['rewardRank'];
    $nextReward = $currentReward + 1;
    if ($nextReward <= 5 && $nextReward > 0) {
      $queryRe = mysqli_query($con, "SELECT salaryId,teamBusiness,directNeed,rewardPercent FROM meddolic_config_salary_income WHERE salaryId='$nextReward'");
      $valRe = mysqli_fetch_assoc($queryRe);
      $salaryId = $valRe['salaryId'];
      $teamBusiness = $valRe['teamBusiness'];
      $directNeed = $valRe['directNeed'];
      $salaryPercent = $valRe['rewardPercent'];

      SalaryReleaseSet($con, $parentId, $salaryId, $teamBusiness, $directNeed, $salaryPercent, $d);
    }
  }
}
//Salary Rank Set Code Ends//
