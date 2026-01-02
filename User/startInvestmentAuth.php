<?php
require_once("LoginCheck.php");
error_reporting(E_ALL);

/* ================= FORM SUBMIT ================= */
if (isset($_POST['startInvest'])) {

    $user_id1       = mysqli_real_escape_string($con, $_POST['sponser_id']);
    $loginMemberId  = mysqli_real_escape_string($con, $_POST['loginMemberId']);
    $trnPassword    = mysqli_real_escape_string($con, $_POST['trnPassword']);
    $packageAmount  = (float)$_POST['packageId'];

    $d         = date("Y-m-d H:i:s");
    $todayDate = date("Y-m-d");

    /* ================= TRANSACTION PASSWORD CHECK ================= */
    $checkTrn = mysqli_query(
        $con,
        "SELECT member_id FROM meddolic_user_details 
         WHERE member_id='$loginMemberId' AND trnPassword='$trnPassword'"
    );

    if (!mysqli_num_rows($checkTrn)) {
        echo "<script>alert('Incorrect Transaction Password');window.location='purchase.php';</script>";
        exit;
    }

    /* ================= USER ID VALIDATION ================= */
    $checkUser = mysqli_query(
        $con,
        "SELECT member_id FROM meddolic_user_details 
         WHERE user_id='$user_id1' AND user_type=2"
    );

    if (!mysqli_num_rows($checkUser)) {
        echo "<script>alert('Invalid User ID');window.location='purchase.php';</script>";
        exit;
    }

    /* ================= PACKAGE VALIDATION (YOUR TABLE) ================= */
    $pkgQuery = mysqli_query(
        $con,
        "SELECT packageId, packageStart 
         FROM meddolic_config_package_type 
         WHERE packageStart='$packageAmount' 
         AND packageStatus=1"
    );

    if (!mysqli_num_rows($pkgQuery)) {
        echo "<script>alert('Invalid or Inactive Package');window.location='purchase.php';</script>";
        exit;
    }

    $pkgRow    = mysqli_fetch_assoc($pkgQuery);
    $packageId = $pkgRow['packageId'];

    /* ================= WALLET CHECK ================= */
    $walletQ = mysqli_query(
        $con,
        "SELECT fundWallet FROM meddolic_user_details WHERE member_id='$loginMemberId'"
    );
    $walletR = mysqli_fetch_assoc($walletQ);
    $currentWallet = $walletR['fundWallet'];

    if ($currentWallet < $packageAmount) {
        echo "<script>alert('Insufficient Wallet Balance');window.location='purchase.php';</script>";
        exit;
    }

    /* ================= MEMBER & SPONSOR DATA ================= */
    $detailQ = mysqli_query(
        $con,
        "SELECT a.member_id,a.sponser_id,a.topup_flag 
         FROM meddolic_user_details a
         WHERE a.user_id='$user_id1'"
    );
    $detailR = mysqli_fetch_assoc($detailQ);

    $memberId  = $detailR['member_id'];
    $sponserId = $detailR['sponser_id'];
    $topupFlag = $detailR['topup_flag'];

    /* ================= ACTIVATE USER ================= */
    if ($topupFlag == 0) {
        mysqli_query(
            $con,
            "UPDATE meddolic_user_details 
             SET topup_flag=1, activation_date='$d' 
             WHERE member_id='$memberId'"
        );
    }

    /* ================= INVEST HISTORY ================= */
    mysqli_query(
        $con,
        "INSERT INTO meddolic_user_invest_history
        (memberId, sponserId, loginMemberId, investAmount, packageId, dateTime, date)
        VALUES
        ('$memberId','$sponserId','$loginMemberId','$packageAmount','$packageId','$d','$todayDate')"
    );

    $purchaseId = mysqli_insert_id($con);

    /* ================= WALLET DEDUCT ================= */
    mysqli_query(
        $con,
        "UPDATE meddolic_user_details 
         SET fundWallet = fundWallet - '$packageAmount'
         WHERE member_id='$loginMemberId'"
    );

    /* ================= UPDATE USER PACKAGE ================= */
    mysqli_query(
        $con,
        "UPDATE meddolic_user_details 
         SET currentPackage='$packageId',
             currentPackageAmount='$packageAmount'
         WHERE member_id='$memberId'"
    );

    /* ================= WALLET STATEMENT ================= */
    mysqli_query(
        $con,
        "INSERT INTO meddolic_user_wallet_statement
        (member_id, wallet_statement_id, deb_cr, amount, date_time, trn_id)
        VALUES
        ('$loginMemberId',8,1,'$packageAmount','$d','$purchaseId')"
    );

    /* ================= SUCCESS ================= */
    echo "<script>alert('Package Purchased Successfully');window.location='purchase.php';</script>";
}
?>
