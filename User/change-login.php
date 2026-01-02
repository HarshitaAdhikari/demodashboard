<?php
include('loginCheck.php');
include('include/head.php');
include('include/menu.php');
include('include/header.php');

/* ================= PROFILE QUERY ================= */
$queryProfile = mysqli_query(
    $con,
    "SELECT countryId, date_time, sponser_id 
     FROM meddolic_user_details 
     WHERE user_id='$userId'"
);
if (!$queryProfile) {
    die("Error: " . mysqli_error($con));
}
$valProfile = mysqli_fetch_assoc($queryProfile);
$countryId = $valProfile['countryId'];
?>

<!-- ================= CONTENT BODY ================= -->
<div class="content-body">

    <!-- Breadcrumb -->
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="dashboard">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">
                    Change Password
                </li>
            </ol>
        </div>
    </div>

    <!-- ================= CONTAINER ================= -->
    <div class="container-fluid">

        <div class="row justify-content-center">
            <div class="col-lg-10">

                <!-- ===== MAIN CARD ===== -->
                <div class="card">
                    <div class="card-body">

                        <!-- Heading -->
                        <div class="mb-4 text-center">
                            <h5 class="fw-bold text-primary mb-1">
                                <i class="bx bxs-lock-alt me-1"></i> Change Password
                            </h5>
                            <small class="text-muted">
                                Update your login password securely
                            </small>
                            <hr>
                        </div>

                        <!-- ===== FORM START ===== -->
                        <form action="my-profileupdate" method="POST">

                            <!-- Current Password -->
                            <div class="row mb-3">
                                <label class="col-sm-4 col-form-label">
                                    Current Password
                                </label>
                                <div class="col-sm-8">
                                    <input type="password" class="form-control" name="password" id="currentPass"
                                        placeholder="Enter current password">
                                    <input type="hidden" name="memberId" value="<?= $memberId ?>">
                                </div>
                            </div>

                            <!-- New Password -->
                            <div class="row mb-3">
                                <label class="col-sm-4 col-form-label">
                                    New Password
                                </label>
                                <div class="col-sm-8">
                                    <input type="password" class="form-control" id="loginPassword" name="password1"
                                        placeholder="Enter new password" onkeyup="checkPasswordStrength(this.value)">
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="row mb-3">
                                <label class="col-sm-4 col-form-label">
                                    Confirm Password
                                </label>
                                <div class="col-sm-8">
                                    <input type="password" class="form-control" id="confirmLoginPassword"
                                        name="password2" placeholder="Confirm new password"
                                        onkeyup="checkPasswordMatch()">
                                </div>
                            </div>

                            <!-- Checkbox -->
                            <div class="row mb-3">
                                <div class="col-sm-8 offset-sm-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="gridCheck4"
                                            name="confirm_change" required>
                                        <label class="form-check-label" for="gridCheck4">
                                            I confirm to change my password
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="row">
                                <div class="col-sm-8 offset-sm-4">
                                    <button type="submit" class="btn btn-primary px-4" name="changeLogin">
                                        Change Password
                                    </button>
                                </div>
                            </div>

                        </form>
                        <!-- ===== FORM END ===== -->

                    </div>
                </div>
                <!-- ===== END CARD ===== -->

            </div>
        </div>

    </div>
    <!-- ================= END CONTAINER ================= -->

</div>
<!-- ================= END CONTENT BODY ================= -->

<?php include('include/footer.php'); ?>
<script>
    function confirmCheckbox() {
        const checkbox = document.getElementById('gridCheck4');

        if (!checkbox.checked) {
            alert("Please confirm to change your password");
            checkbox.focus();
            return false; // ❌ form submit rok dega
        }
        return true; // ✅ submit allow
    }
</script>