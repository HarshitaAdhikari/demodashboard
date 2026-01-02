<?php
include('loginCheck.php');
include('include/head.php');
include('include/menu.php');
include('include/header.php');
?>



<body class="bg-theme bg-theme1">
    <div class="wrapper">

        <div class="page-wrapper">
            <div class="page-content">

                <!-- Breadcrumb -->
                <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                    <div class="breadcrumb-title pe-3">Support</div>
                    <div class="ps-3">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="index.php"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active">Support Tickets</li>
                        </ol>
                    </div>
                </div>

                <!-- ================= OUTBOX TICKETS ================= -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Outbox Tickets</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="outboxTable"
                                class="table table-bordered table-striped align-middle w-100 support-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Ticket No</th>
                                        <th>Subject</th>
                                        <th>Message</th>
                                        <th>Priority</th>
                                        <th>Raised On</th>
                                        <th>Last Update</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $count = 0;
                                    $queryRequest = mysqli_query($con, " 
                        SELECT a.ticketCode,a.ticketMessage,a.raiseDate,a.actionDate,a.ticketStatus,
                               c.subjectName,d.priorityName
                        FROM meddolic_user_support_ticket a
                        JOIN meddolic_config_support_subject c ON a.subjectId=c.subjectId
                        JOIN meddolic_config_support_priority d ON a.priorityId=d.priorityId
                        WHERE a.memberId='$memberId'
                        ORDER BY a.raiseDate DESC
                    ");
                                    while ($row = mysqli_fetch_assoc($queryRequest)) {
                                        $count++;
                                        ?>
                                        <tr>
                                            <td class="text-center" data-label="#"> <?= $count ?> </td>
                                            <td class="text-center" data-label="Ticket No">
                                                <?= htmlspecialchars($row['ticketCode']) ?> </td>
                                            <td data-label="Subject"> <?= htmlspecialchars($row['subjectName']) ?> </td>
                                            <td data-label="Message"> <?= htmlspecialchars($row['ticketMessage']) ?> </td>
                                            <td class="text-center" data-label="Priority">
                                                <?= htmlspecialchars($row['priorityName']) ?> </td>
                                            <td class="text-center" data-label="Raised On">
                                                <?= date("d-m-Y H:i", strtotime($row['raiseDate'])) ?> </td>
                                            <td class="text-center" data-label="Last Update">
                                                <?= $row['actionDate'] ? date("d-m-Y H:i", strtotime($row['actionDate'])) : '-' ?>
                                            </td>
                                            <td class="text-center" data-label="Status">
                                                <?php
                                                if ($row['ticketStatus'] == 1)
                                                    echo "<span class='badge bg-primary'>OPEN</span>";
                                                else if ($row['ticketStatus'] == 2)
                                                    echo "<span class='badge bg-warning text-dark'>PROCESSING</span>";
                                                else if ($row['ticketStatus'] == 3)
                                                    echo "<span class='badge bg-success'>RESOLVED</span>";
                                                ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ================= INBOX TICKETS ================= -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Inbox Replies</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="inboxTable"
                                class="table table-bordered table-striped align-middle w-100 support-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Subject</th>
                                        <th>Admin Message</th>
                                        <th>Reply Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $count = 0;
                                    $queryResponse = mysqli_query($con, " 
                        SELECT a.adminMessage,a.actionDate,c.subjectName
                        FROM meddolic_user_support_ticket a
                        JOIN meddolic_config_support_subject c ON a.subjectId=c.subjectId
                        WHERE a.memberId='$memberId'
                        AND a.adminMessage <> ''
                        ORDER BY a.actionDate DESC
                    ");
                                    while ($row = mysqli_fetch_assoc($queryResponse)) {
                                        $count++;
                                        ?>
                                        <tr>
                                            <td class="text-center" data-label="#"> <?= $count ?> </td>
                                            <td data-label="Subject"> <?= htmlspecialchars($row['subjectName']) ?> </td>
                                            <td data-label="Admin Message"> <?= htmlspecialchars($row['adminMessage']) ?>
                                            </td>
                                            <td class="text-center" data-label="Reply Date">
                                                <?= date("d-m-Y H:i", strtotime($row['actionDate'])) ?> </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ================= CREATE TICKET ================= -->
                <div class="row">
                    <div class="col-xl-6 mx-auto">
                        <div class="card">
                            <div class="card-header px-4 py-3 border-bottom">
                                <h5 class="mb-0">Create Support Ticket</h5>
                            </div>
                            <div class="card-body p-4">
                                <form action="SupportProcess" method="POST">
                                    <input type="hidden" name="memberId" value="<?= $memberId ?>">

                                    <div class="mb-3">
                                        <label class="form-label">Subject *</label>
                                        <select class="form-control" name="subjectId" required>
                                            <option value="">Select Subject</option>
                                            <option value="1">General</option>
                                            <option value="2">Financial</option>
                                            <option value="3">Withdrawal</option>
                                            <option value="4">Other</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Priority *</label>
                                        <select class="form-control" name="priorityId" required>
                                            <option value="">Select Priority</option>
                                            <option value="1">Urgent</option>
                                            <option value="2">High</option>
                                            <option value="3">Normal</option>
                                            <option value="4">Low</option>
                                        </select>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label">Message *</label>
                                        <textarea class="form-control" name="ticketMessage" rows="4"
                                            placeholder="Describe your issue clearly" required></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-send"></i> Submit Ticket
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <?php include('include/footer.php'); ?>

    </div>

    <script>
        $(document).ready(function () {

            $('#outboxTable').DataTable({
                autoWidth: false,
                responsive: false,
                scrollX: true,
                pageLength: 10
            });

            $('#inboxTable').DataTable({
                autoWidth: false,
                responsive: false,
                scrollX: true,
                pageLength: 10
            });

        });
    </script>

</body>