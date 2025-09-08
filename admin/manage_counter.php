<?php
session_start();
include('includes/config.php');
error_reporting(0);

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
} else {
    // Manage counter status and delete
    if (isset($_GET['action']) && isset($_GET['cid'])) {
        $id = intval($_GET['cid']);

        if ($_GET['action'] == 'deactivate') {
            $query = mysqli_query($con, "UPDATE counters SET status = 0 WHERE id='$id'");
            $msg = $query ? "Counter deactivated successfully." : "Something went wrong.";
        }

        if ($_GET['action'] == 'activate') {
            $query = mysqli_query($con, "UPDATE counters SET status = 1 WHERE id='$id'");
            $msg = $query ? "Counter activated successfully." : "Something went wrong.";
        }

        if ($_GET['action'] == 'delete') {
            $query = mysqli_query($con, "DELETE FROM counters WHERE id='$id'");
            $msg = $query ? "Counter deleted permanently." : "Something went wrong.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Counters | Admin Panel</title>
    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/core.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/components.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/icons.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/pages.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/menu.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/responsive.css" rel="stylesheet" type="text/css" />

    <script src="assets/js/modernizr.min.js"></script>
</head>

<body class="fixed-left">

<div id="wrapper">

    <?php include('includes/topheader.php'); ?>
    <?php include('includes/leftsidebar.php'); ?>

    <div class="content-page">
        <div class="content">
            <div class="container">

                <div class="row">
                    <div class="col-xs-12">
                        <div class="page-title-box">
                            <h4 class="page-title">Manage Counters</h4>
                            <ol class="breadcrumb p-0 m-0">
                                <li><a href="#">Admin</a></li>
                                <li class="active">Manage Counters</li>
                            </ol>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>

                <!-- Success / Error Messages -->
                <div class="row">
                    <div class="col-sm-12">
                        <?php if ($msg) { ?>
                            <div class="alert alert-success" role="alert">
                                <?php echo htmlentities($msg); ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <!-- Table -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card-box shadow-sm border-0 rounded-3">

                            <!-- Header with Add Button -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="header-title" style="color:#91008cff;">Counters</h4>
                                <a href="add_counter" class="btn btn-success btn-sm">
                                    <i class="fa fa-plus"></i> Add New
                                </a>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle">
                                    <thead style="background-color: #91008cff; color:white;">
                                        <tr>
                                            <th>#</th>
                                            <th>Number</th>
                                            <th>Description</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        <?php
                                        $query = mysqli_query($con, "SELECT * FROM counters ORDER BY created_at DESC");
                                        $rowcount = mysqli_num_rows($query);

                                        if ($rowcount == 0) {
                                            echo '<tr><td colspan="6"><h4 class="text-danger">No record found</h4></td></tr>';
                                        } else {
                                            $sr_no = 1;
                                            while ($row = mysqli_fetch_array($query)) {
                                                $date = date_create($row['created_at']);
                                                $formatted_date = date_format($date, 'jS F Y');
                                        ?>
                                                <tr>
                                                    <td><?php echo $sr_no++; ?></td>
                                                    <td><strong><?php echo htmlentities($row['number']); ?></strong></td>
                                                    <td style="text-align:left;"><?php echo htmlentities($row['description']); ?></td>
                                                    <td><?php echo $formatted_date; ?></td>
                                                    <td>
                                                        <?php if ($row['status'] == 1) { ?>
                                                            <span style="display:inline-block; width:15px; height:15px; border-radius:50%; background-color:#28a745;" title="Active"></span>
                                                        <?php } else { ?>
                                                            <span style="display:inline-block; width:15px; height:15px; border-radius:50%; background-color:#dc3545;" title="Inactive"></span>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <a href="edit_counter?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary" title="Edit">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>

                                                        <?php if ($row['status'] == 1) { ?>
                                                            <a href="manage_counters?cid=<?php echo htmlentities($row['id']); ?>&action=deactivate"
                                                               onclick="return confirm('Do you really want to deactivate this counter?')"
                                                               class="btn btn-sm btn-warning" title="Deactivate">
                                                                <i class="fa fa-ban"></i>
                                                            </a>
                                                        <?php } else { ?>
                                                            <a href="manage_counter?cid=<?php echo htmlentities($row['id']); ?>&action=activate"
                                                               onclick="return confirm('Do you really want to activate this counter?')"
                                                               class="btn btn-sm btn-success" title="Activate">
                                                                <i class="fa fa-check"></i>
                                                            </a>
                                                        <?php } ?>

                                                        <a href="manage_counter?cid=<?php echo htmlentities($row['id']); ?>&action=delete"
                                                           onclick="return confirm('⚠️ This will permanently delete the counter. Continue?')"
                                                           class="btn btn-sm btn-danger" title="Delete">
                                                            <i class="fa fa-trash"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Table -->

            </div>
        </div>
    </div>
</div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/jquery.app.js"></script>
</body>
</html>
