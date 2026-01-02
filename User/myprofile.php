<?php
include('loginCheck.php');
include('include/head.php');
include('include/menu.php');
include('include/header.php');

?>
<?php
        $queryProfile = mysqli_query($con, "SELECT countryId,date_time,sponser_id FROM meddolic_user_details WHERE user_id='$userId'");
        if (!$queryProfile) {
            die("Error: " . mysqli_error($con));
        }
        $valProfile = mysqli_fetch_assoc($queryProfile);
        $dateTime = $valProfile['date_time'];
        $sponserId = $valProfile['sponser_id'];
        $countryId = $valProfile['countryId'];

        if ($countryId != '') {
            $queryCountry = mysqli_query($con, "SELECT countryName FROM meddolic_config_country_list WHERE country_id='$countryId'");
            if (!$queryCountry) {
                die("Error: " . mysqli_error($con));
            }
            $valCountry = mysqli_fetch_assoc($queryCountry);
            $countryName = $valCountry['countryName'];
        }
        ?>
<div class="content-body">

    <!-- ===== BREADCRUMB ===== -->
    <div class="row page-titles mx-0">
        <div class="col-12 p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Start Investment</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">

        <!-- ================= FORM CARD ================= -->
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10 col-12">

                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        <!-- Header -->
                        <div class="mb-4 text-center">
    <h5 class="fw-bold text-primary mb-1">
        <i class="bx bx-user me-1"></i> User Profile
    </h5>
    <small class="text-muted">View your account details</small>
    <hr>
</div>


                        <!-- Form -->
                        <form class="row g-3" action="my-profileupdate" method="POST">

                            <!-- Full Name -->
                            <div class="col-12">
                                <label class="form-label">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bx bxs-user"></i></span>
                                    <input type="text"
                                           class="form-control"
                                           name="userName"
                                           value="<?= $userName ?>"
                                           readonly
                                           required>
                                    <input type="hidden" name="memberId" value="<?= $memberId ?>">
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6">
                                <label class="form-label">Phone No</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bx bxs-phone"></i></span>
                                    <input type="tel"
                                           class="form-control"
                                           name="phone"
                                           value="<?= $phone ?>"
                                           placeholder="Enter mobile number"
                                           onkeypress="return onlynum(event)"
                                           required>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bx bxs-envelope"></i></span>
                                    <input type="email"
                                           class="form-control"
                                           name="emailId"
                                           value="<?= $emailId ?>"
                                           placeholder="Enter email"
                                           required>
                                </div>
                            </div>

                            <!-- Country -->
                            <div class="col-12">
                                <label class="form-label">Country</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bx bxs-flag"></i></span>
                                    <select class="form-control" name="countryId" required>
                                        <option value="">Select Country</option>
                                        <?php
                                        $resultCountry = mysqli_query($con,
                                            "SELECT * FROM meddolic_config_country_list WHERE status=1 ORDER BY countryName ASC"
                                        );
                                        while ($row = mysqli_fetch_assoc($resultCountry)) { ?>
                                            <option value="<?= $row['country_id'] ?>"
                                                <?= ($row['country_id'] == $countryId) ? 'selected' : '' ?>>
                                                <?= $row['countryName'] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <!-- OTP -->
                            <!-- <div class="col-12">
                                <label class="form-label">Verify Email OTP</label>
                                <div class="input-group">
                                    <input type="text"
                                           class="form-control"
                                           name="profileEmailOTP"
                                           placeholder="Enter OTP"
                                           maxlength="6"
                                           required>
                                    <button type="button"
                                            class="btn btn-light"
                                            onclick="profileVerifyOTP('<?= $userId ?>','<?= $emailId ?>')">
                                        Get OTP
                                    </button>
                                </div>
                                <small id="count" class="text-muted"></small>
                            </div> -->

                            <!-- Submit -->
                            <div class="col-12 text-center mt-3">
                                <button type="submit"
                                        class="btn btn-primary px-5"
                                        name="profileUpdate">
                                    Update Profile
                                </button>
                            </div>

                        </form>
                        <!-- End Form -->

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>


<?php include('include/footer.php'); ?>

<!-- jQuery & DataTables JS -->
<script src="assets/vendor/jquery/jquery.min.js"></script>
<script src="assets/vendor/datatables/js/jquery.dataTables.min.js"></script>

<!-- Initialize DataTable -->
<script>
    $(document).ready(function () {
        $('.zero-configuration').DataTable({
            pageLength: 10,      // rows per page
            lengthMenu: [5, 10, 25, 50, 100],
            ordering: true,      // enable sorting
            searching: true,     // search box
            paging: true         // enable pagination
        });
    });
</script>