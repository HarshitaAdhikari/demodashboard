<br><br><br>
<center>
	<h2>Processing your request!!!</h2>
	<h3>Please do not press back or refresh!!!</h3>
</center>

<?php
include("loginCheck.php"); // session + $con

if (isset($_POST['fundTransfer'])) {

	// ✅ LOGIN MEMBER ID FROM SESSION
	if (!isset($_SESSION['member_id'])) {
		die("Unauthorized Access");
	}

	$loginMemberId = $_SESSION['member_id'];

	// POST values
	$amount = floatval($_POST['amount']);
	$trnPassword = $_POST['trnPassword'];
	$incomeWallet = $_POST['incomeWallet'];
	$fundWallet = $_POST['fundWallet'];

	$d = date("Y-m-d H:i:s");

	// ================= AMOUNT VALIDATION =================
	if ($amount <= 0) { ?>
		<script>
			alert("Invalid Amount Entered!!!");
			window.location.href = "income.php";
		</script>
		<?php
		exit;
	}

	// ================= TRANSACTION PASSWORD CHECK =================
	$stmt = $con->prepare(
		"SELECT trnPassword FROM meddolic_user_details WHERE member_id = ?"
	);
	$stmt->bind_param("s", $loginMemberId);
	$stmt->execute();
	$stmt->bind_result($dbTrnPassword);
	$stmt->fetch();
	$stmt->close();

	if (!$dbTrnPassword || $dbTrnPassword !== $trnPassword) { ?>
		<script>
			alert("Incorrect Transaction Password!!!");
			window.location.href = "income.php";
		</script>
		<?php
		exit;
	}

	// ================= WALLET BALANCE CHECK =================
	$stmt = $con->prepare(
		"SELECT wallet FROM meddolic_user_details WHERE member_id = ? AND wallet >= ?"
	);
	$stmt->bind_param("sd", $loginMemberId, $amount);
	$stmt->execute();
	$stmt->store_result();

	if ($stmt->num_rows == 0) { ?>
		<script>
			alert("Insufficient Balance in Income Wallet!!!");
			window.location.href = "income.php";
		</script>
		<?php
		exit;
	}
	$stmt->close();

	// ================= CHARGE SETTING =================
	$queryCharge = mysqli_query($con, "SELECT incomeToFund FROM meddolic_config_misc_setting");
	$valCharge = mysqli_fetch_assoc($queryCharge);
	$incomeToFund = floatval($valCharge['incomeToFund']);

	$transferCharge = ($amount * $incomeToFund) / 100;
	$netAmount = $amount - $transferCharge;

	// ================= UPDATE WALLETS =================
	$stmt = $con->prepare(
		"UPDATE meddolic_user_details 
         SET wallet = wallet - ?, fundWallet = fundWallet + ?
         WHERE member_id = ?"
	);
	$stmt->bind_param("dds", $amount, $netAmount, $loginMemberId);
	$stmt->execute();
	$stmt->close();

	// ================= INSERT TRANSFER RECORD =================
	$stmt = $con->prepare(
		"INSERT INTO meddolic_user_income_wallet_transfer
        (memberId, transferAmount, transferCharge, depositAmount, transferDate, incomeWallet, fundWallet)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
	);
	$stmt->bind_param(
		"sdddsss",
		$loginMemberId,
		$amount,
		$transferCharge,
		$netAmount,
		$d,
		$incomeWallet,
		$fundWallet
	);
	$stmt->execute();
	$trfId = $stmt->insert_id;
	$stmt->close();

	// ================= WALLET STATEMENT =================
	$stmt = $con->prepare(
		"INSERT INTO meddolic_user_wallet_statement
        (member_id, wallet_statement_id, deb_cr, amount, date_time, trn_id)
        VALUES (?, 9, 1, ?, ?, ?)"
	);
	$stmt->bind_param("sdsi", $loginMemberId, $amount, $d, $trfId);
	$stmt->execute();
	$stmt->close();
	?>

	<script>
		alert("Fund Transfer Successfully!!!");
		window.location.href = "income.php";
	</script>

	<?php
}
include("../close-connection.php");
?>