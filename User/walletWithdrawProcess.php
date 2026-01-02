<?php
include("loginCheck.php");

if (isset($_POST['walletWithdraw'])) {

    /* ================= SESSION TOKEN CHECK ================= */
    if (!isset($_SESSION['withdrawTokenSet'])) {
        echo "<script>alert('Session expired. Please try again.');window.location='walletwithdraw.php';</script>";
        exit;
    }

    if ($_POST['goodFile'] !== $_SESSION['withdrawTokenSet']) {
        echo "<script>alert('Invalid session. Please resubmit.');window.location='walletwithdraw.php';</script>";
        exit;
    }

    /* ================= INPUTS ================= */
    $memberId = intval($_POST['member_id']);
    $withdrawAmount = floatval($_POST['withdrawAmount']);
    $paymentId = intval($_POST['paymentId']);
    $trnPassword = trim($_POST['trnPassword']);
    $minimumWithdraw = floatval($_POST['minimumWithdraw']);

    $d = date("Y-m-d H:i:s");
    $today = date("Y-m-d");
    $orderId = rand(10000, 99999) . $memberId . date("His");

    /* ================= BASIC VALIDATION ================= */
    if ($withdrawAmount <= 0) {
        echo "<script>alert('Invalid withdraw amount');window.location='walletwithdraw.php';</script>";
        exit;
    }

    if ($withdrawAmount < $minimumWithdraw) {
        echo "<script>alert('Minimum withdraw amount is $minimumWithdraw');window.location='walletwithdraw.php';</script>";
        exit;
    }

    /* ================= USER DATA ================= */
    $stmt = $con->prepare("
        SELECT trnPassword, wallet 
        FROM meddolic_user_details 
        WHERE member_id = ?
    ");
    $stmt->bind_param("i", $memberId);
    $stmt->execute();
    $stmt->bind_result($dbTrnPassword, $walletBalance);
    $stmt->fetch();
    $stmt->close();

    if (!$dbTrnPassword) {
        echo "<script>alert('User not found');window.location='walletwithdraw.php';</script>";
        exit;
    }

    /* ================= TRANSACTION PASSWORD FIX ================= */
    $dbTrnPassword = trim($dbTrnPassword);

    if (!($dbTrnPassword === md5($trnPassword) || $dbTrnPassword === $trnPassword)) {
        echo "<script>alert('Incorrect transaction password');window.location='walletwithdraw.php';</script>";
        exit;
    }

    /* ================= WALLET BALANCE CHECK ================= */
    if ($walletBalance < $withdrawAmount) {
        echo "<script>alert('Insufficient wallet balance');window.location='walletwithdraw.php';</script>";
        exit;
    }

    /* ================= CRYPTO WALLET CHECK ================= */
    $stmt = $con->prepare("
        SELECT walletAddress 
        FROM meddolic_user_wallet_address_details 
        WHERE member_id=? AND payment_id=? AND status=1
    ");
    $stmt->bind_param("ii", $memberId, $paymentId);
    $stmt->execute();
    $stmt->bind_result($walletAddress);
    $stmt->fetch();
    $stmt->close();

    if (empty($walletAddress)) {
        echo "<script>alert('Please add crypto wallet address');window.location='walletwithdraw.php';</script>";
        exit;
    }

    /* ================= WITHDRAW CHARGE ================= */
    $stmt = $con->prepare("SELECT withdrawCharge FROM meddolic_config_misc_setting LIMIT 1");
    $stmt->execute();
    $stmt->bind_result($withdrawChargePercent);
    $stmt->fetch();
    $stmt->close();

    $withdrawCharge = ($withdrawAmount * $withdrawChargePercent) / 100;
    $netAmount = $withdrawAmount - $withdrawCharge;

    /* ================= INSERT WITHDRAW ================= */
    $stmt = $con->prepare("
        INSERT INTO meddolic_user_wallet_withdrawal_crypto
        (member_id, date_time, amount, withdrawCharge, netAmount, paymentId, orderid)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "isdddss",
        $memberId,
        $d,
        $withdrawAmount,
        $withdrawCharge,
        $netAmount,
        $paymentId,
        $orderId
    );
    $stmt->execute();
    $lastWithdrawId = $stmt->insert_id;
    $stmt->close();

    /* ================= WALLET STATEMENT ================= */
    $stmt = $con->prepare("
        INSERT INTO meddolic_user_wallet_statement
        (member_id, wallet_statement_id, deb_cr, amount, date_time, trn_id)
        VALUES (?, 10, 1, ?, ?, ?)
    ");
    $stmt->bind_param(
        "idsi",
        $memberId,
        $withdrawAmount,
        $d,
        $lastWithdrawId
    );
    $stmt->execute();
    $stmt->close();

    /* ================= UPDATE WALLET ================= */
    $stmt = $con->prepare("
        UPDATE meddolic_user_details 
        SET wallet = wallet - ? 
        WHERE member_id = ?
    ");
    $stmt->bind_param("di", $withdrawAmount, $memberId);
    $stmt->execute();
    $stmt->close();

    /* ================= CLEAR SESSION TOKEN ================= */
    unset($_SESSION['withdrawTokenSet']);

    echo "<script>alert('Wallet Withdraw Successfully');window.location='walletwithdraw.php';</script>";
    exit;
}

include("../close-connection.php");
?>