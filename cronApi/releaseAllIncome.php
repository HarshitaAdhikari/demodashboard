<?php include("../conection.php");
require_once('../User/startInvestmentFunction.php');

$d = date("Y-m-d H:i:s");
$todayDate = date("Y-m-d", strtotime($d));
ini_set('memory_limit', '-1');
$hour = date("H");


// ROI CODE START
$result = mysqli_query($con, "SELECT summary_id,member_id,dueDate,packageId,packagePrice,totalIncomeDay FROM meddolic_user_cashback_income_summary WHERE  status=1 ORDER BY summary_id ASC");
while ($valIn = mysqli_fetch_assoc($result)) {
    $summaryId = $valIn['summary_id'];
    $memberId = $valIn['member_id'];
    $dueDate = $valIn['dueDate'];
    $packageId = $valIn['packageId'];
    $packagePrice = $valIn['packagePrice'];
    $incomedays = $valIn['totalIncomeDay'];

    $queryOldCount = mysqli_query($con, "SELECT COUNT(1) FROM meddolic_user_cashback_income_details WHERE member_id='$memberId' AND summary_id='$summaryId'");
    $valOldCount = mysqli_fetch_array($queryOldCount);
    $totalCount = $valOldCount[0] + 1;

    $queryIncome = mysqli_query($con, "SELECT roiPercent FROM meddolic_config_roi_list WHERE incomeDay >= '$totalCount' AND packageStatus=1 order BY incomeDay ASC LIMIT 1");
    $valIncome = mysqli_fetch_assoc($queryIncome);
    $roiPercent = $valIncome['roiPercent'];

    $incomeAmount = $packagePrice * $roiPercent / 100;

    $queryIn = mysqli_query($con, "INSERT INTO meddolic_user_cashback_income_details (`summary_id`,`member_id`,`incomeAmount`,`roiPercent`,`date_time`) VALUES ('$summaryId','$memberId','$incomeAmount','$roiPercent','$dueDate')");
    $dailyInId = $con->insert_id;
    incomeEntry($con, $memberId, $dailyInId, $incomeAmount, 17, $dueDate);

    // Level income start here
    releaseLevelIncome($con, $memberId, $packageId, $incomeAmount, $packagePrice, $d);
    // Level income  End here

    $nextDueDate = date('Y-m-d H:i:s', strtotime($dueDate . ' +5 minutes'));
    mysqli_query($con, "UPDATE meddolic_user_cashback_income_summary SET dueDate='$nextDueDate' WHERE member_id='$memberId' AND summary_id='$summaryId'");

    if ($totalCount >= $incomedays) {
        mysqli_query($con, "UPDATE meddolic_user_cashback_income_summary SET status=2 WHERE member_id='$memberId' AND summary_id='$summaryId'");
    }

}
// ROI CODE START

// Compound Income CODE START
$result1 = mysqli_query($con, "SELECT summary_id,member_id,dueDate FROM meddolic_user_compound_income_summary WHERE  status=1 ORDER BY summary_id ASC");
while ($valIn = mysqli_fetch_assoc($result1)) {
    $summaryId = $valIn['summary_id'];
    $memberId = $valIn['member_id'];
    $dueDate = $valIn['dueDate'];

    $queryCompound = mysqli_query($con, "SELECT compoundWallet FROM meddolic_user_details WHERE member_id='$memberId' ");
    $valCompound = mysqli_fetch_array($queryCompound);
    $compoundWallet = $valCompound[0];

    $queryIncome = mysqli_query($con, "SELECT compoundPercent FROM meddolic_config_misc_setting");
    $valIncome = mysqli_fetch_assoc($queryIncome);
    $compoundPercent = $valIncome['compoundPercent'];

    $incomeAmount = $compoundWallet * $compoundPercent / 100;

    $queryIn = mysqli_query($con, "INSERT INTO meddolic_user_compound_income_details (`summary_id`,`member_id`,`incomeAmount`,`compoundPercent`,`compoundAmount`,`date_time`) VALUES ('$summaryId','$memberId','$incomeAmount','$compoundPercent','$compoundWallet','$dueDate')");
    mysqli_query($con, "UPDATE meddolic_user_details SET compoundWallet=compoundWallet+'$incomeAmount' WHERE member_id='$memberId'");

    $nextDueDate = date('Y-m-d H:i:s', strtotime($dueDate . ' +5 minutes'));
    mysqli_query($con, "UPDATE meddolic_user_compound_income_summary SET dueDate='$nextDueDate' WHERE member_id='$memberId' AND summary_id='$summaryId'");

}

// Compound Income CODE END

//Reward Income Code Start
$result2 = mysqli_query($con, "SELECT summaryId,memberId,dueDate,rewardIncome FROM meddolic_user_reward_summary WHERE rewardStatus=1 ORDER BY summaryId ASC");
while ($valIn = mysqli_fetch_assoc($result2)) {
    $summaryId = $valIn['summaryId'];
    $memberId = $valIn['memberId'];
    $dueDate = $valIn['dueDate'];
    $rewardIncome = $valIn['rewardIncome'];


    $queryIn = mysqli_query($con, "INSERT INTO meddolic_user_reward_income (summaryId,memberId,rewardIncome,dateTime) VALUES ('$summaryId','$memberId','$rewardIncome','$d')");
    $dailyInId = $con->insert_id;
    incomeEntry($con, $memberId, $dailyInId, $rewardIncome, 14, $d);

    $nextDueDate = date('Y-m-d H:i:s', strtotime($dueDate . ' +7 days'));
    mysqli_query($con, "UPDATE meddolic_user_reward_summary SET dueDate='$nextDueDate' WHERE memberId='$memberId' AND summaryId='$summaryId'");


}
//Reward Income Code End


echo "E.O.F";
include("../close-connection.php");
