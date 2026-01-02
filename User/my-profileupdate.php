<?php
include("LoginCheck.php");
include("../conection.php");

/* ================================
   GET MEMBER ID FROM SESSION
================================ */
if (!isset($_SESSION['member_user_id'])) {
    header("Location: logout.php");
    exit;
}

$stmt = $con->prepare(
    "SELECT member_id FROM meddolic_user_details WHERE user_id = ?"
);
$stmt->bind_param("s", $_SESSION['member_user_id']);
$stmt->execute();
$stmt->bind_result($memberId);
$stmt->fetch();
$stmt->close();

if (!$memberId) {
    header("Location: logout.php");
    exit;
}

/* ================================
   PROFILE UPDATE
================================ */
if (isset($_POST['profileUpdate'])) {

    $userName  = $_POST['userName'];
    $phone     = $_POST['phone'];
    $emailId   = $_POST['emailId'];
    $countryId = $_POST['countryId'];

    mysqli_query(
        $con,
        "UPDATE meddolic_user_details 
         SET name='$userName',
             email_id='$emailId',
             countryId='$countryId',
             phone='$phone'
         WHERE member_id='$memberId'"
    );
?>
<script>
    alert("Profile Updated Successfully!!!");
    window.location.href = "myprofile.php";
</script>
<?php
exit;
}

/* ================================
   ADD WALLET ADDRESS
================================ */
if (isset($_POST['addWalletAddress'])) {

    $currencyId    = $_POST['currencyId'];
    $trnPassword   = $_POST['trnPassword'];
    $walletAddress = $_POST['walletAddress'];
    $emailOtp      = $_POST['emailOtp'];
    $actualOtp     = $_SESSION['addressVerifyOTP'] ?? '';

    unset($_SESSION['addressVerifyOTP']);

    if ($emailOtp != $actualOtp) {
        echo "<script>alert('Invalid OTP'); window.location.href='walletAddressAdd.php';</script>";
        exit;
    }

    

    $insert = mysqli_query(
        $con,
        "INSERT INTO meddolic_user_wallet_address_details
         (currency_id, member_id, walletAddress, addDate)
         VALUES ('$currencyId','$memberId','$walletAddress',NOW())"
    );

    if ($insert) {
        echo "<script>alert('Wallet Address Added Successfully'); window.location.href='walletAddressAdd';</script>";
    } else {
        echo "<script>alert('Wallet Address Not Added. Try Again'); window.location.href='walletAddressAdd';</script>";
    }
    exit;
}

/* ================================
   CHANGE LOGIN PASSWORD
================================ */
if (isset($_POST['changeLogin'])) {

    $password  = $_POST['password'];
    $password1 = $_POST['password1'];
    $password2 = $_POST['password2'];

    if ($password1 != $password2) {
        echo "<script>alert('New Login Passwords do not match'); window.location.href='change-login.php';</script>";
        exit;
    }

    $check = mysqli_query(
        $con,
        "SELECT COUNT(*) 
         FROM meddolic_user_details 
         WHERE member_id='$memberId' AND password='$password'"
    );
    $row = mysqli_fetch_array($check);

    if ($row[0] == 0) {
        echo "<script>alert('Incorrect Current Login Password'); window.location.href='change-login.php';</script>";
        exit;
    }

    mysqli_query(
        $con,
        "UPDATE meddolic_user_details 
         SET password='$password1' 
         WHERE member_id='$memberId'"
    );

    session_destroy();
    echo "<script>alert('Login Password Updated Successfully! Please login again.'); window.location.href='LoginAuth';</script>";
    exit;
}


if (isset($_POST['changeTrn'])) {

    $password  = $_POST['password'];
    $password1 = $_POST['password1'];
    $password2 = $_POST['password2'];

    if ($password1 != $password2) {
        echo "<script>alert('New Transaction Passwords do not match'); window.location.href='tranpass.php';</script>";
        exit;
    }

    $check = mysqli_query(
        $con,
        "SELECT COUNT(*) 
         FROM meddolic_user_details 
         WHERE member_id='$memberId' AND trnPassword='$password'"
    );
    $row = mysqli_fetch_array($check);

    if ($row[0] == 0) {
        echo "<script>alert('Incorrect Current Transaction Password'); window.location.href='tranpass.php';</script>";
        exit;
    }

    mysqli_query(
        $con,
        "UPDATE meddolic_user_details 
         SET trnPassword='$password1' 
         WHERE member_id='$memberId'"
    );

    echo "<script>alert('Transaction Password Updated Successfully'); window.location.href='tranpass.php';</script>";
    exit;
}

include("../close-connection.php");
?>
