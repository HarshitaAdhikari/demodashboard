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

                        <h4 class="card-title mb-3">Direct Income</h4>

                        <div class="table-responsive">
                         <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>UserId</th>
                                <th>Name</th>
                                <th>Level</th>
                                <th>Level Income</th>
                                <th>Date</th>
                                <th>Child Name</th>
                                <th>Child ID</th>
                            </tr>
                        </thead>
                        <tbody>
                            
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