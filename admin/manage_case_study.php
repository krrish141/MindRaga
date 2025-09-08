<?php
session_start();
include('includes/config.php');
error_reporting(0);

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
} else {
    // Manage status and delete
    if (isset($_GET['action']) && isset($_GET['cid'])) {
        $id = intval($_GET['cid']);

        if ($_GET['action'] == 'deactivate') {
            $query = mysqli_query($con, "UPDATE case_studies SET status = 0 WHERE id='$id'");
            $msg = $query ? "Case Study deactivated successfully." : "Something went wrong.";
        }

        if ($_GET['action'] == 'activate') {
            $query = mysqli_query($con, "UPDATE case_studies SET status = 1 WHERE id='$id'");
            $msg = $query ? "Case Study activated successfully." : "Something went wrong.";
        }

        if ($_GET['action'] == 'delete') {
            // delete image too
            $imgRes = mysqli_query($con, "SELECT image FROM case_studies WHERE id='$id'");
            $imgRow = mysqli_fetch_assoc($imgRes);
            if ($imgRow['image'] && file_exists("case_study_images/" . $imgRow['image'])) {
                unlink("case_study_images/" . $imgRow['image']);
            }

            $query = mysqli_query($con, "DELETE FROM case_studies WHERE id='$id'");
            $msg = $query ? "Case Study deleted permanently." : "Something went wrong.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Case Studies | Admin Panel</title>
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
                            <h4 class="page-title">Manage Case Studies</h4>
                            <ol class="breadcrumb p-0 m-0">
                                <li><a href="#">Admin</a></li>
                                <li class="active">Case Studies</li>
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
                                <h4 class="header-title" style="color:#91008cff;">Case Studies</h4>
                                <a href="add_case_study" class="btn btn-success btn-sm">
                                    <i class="fa fa-plus"></i> Add New
                                </a>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle">
                                    <thead style="background-color: #91008cff; color:white;">
                                        <tr>
                                            <th>#</th>
                                            <th>Title</th>
                                            <th>Client</th>
                                            <th>Image</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        <?php
                                        $query = mysqli_query($con, "SELECT * FROM case_studies ORDER BY created_at DESC");
                                        $rowcount = mysqli_num_rows($query);

                                        if ($rowcount == 0) {
                                            echo '<tr><td colspan="7"><h4 class="text-danger">No record found</h4></td></tr>';
                                        } else {
                                            $sr_no = 1;
                                            while ($row = mysqli_fetch_array($query)) {
                                                $date = date_create($row['created_at']);
                                                $formatted_date = date_format($date, 'jS F Y');
                                        ?>
                                                <tr>
                                                    <td><?php echo $sr_no++; ?></td>
                                                    <td style="text-align:left;"><strong><?php echo htmlentities($row['title']); ?></strong></td>
                                                    <td><?php echo htmlentities($row['client_name']); ?></td>
                                                    <td>
                                                        <?php if ($row['image']) { ?>
                                                            <img src="images/case_study_images/<?php echo htmlentities($row['image']); ?>" width="60" height="40">
                                                        <?php } else { echo "-"; } ?>
                                                    </td>
                                                    <td><?php echo $formatted_date; ?></td>
                                                    <td>
                                                        <?php if ($row['status'] == 1) { ?>
                                                            <span style="display:inline-block; width:15px; height:15px; border-radius:50%; background-color:#28a745;" title="Active"></span>
                                                        <?php } else { ?>
                                                            <span style="display:inline-block; width:15px; height:15px; border-radius:50%; background-color:#dc3545;" title="Inactive"></span>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <a href="edit_case_study?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary" title="Edit">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>

                                                        <?php if ($row['status'] == 1) { ?>
                                                            <a href="manage_case_study?cid=<?php echo htmlentities($row['id']); ?>&action=deactivate"
                                                               onclick="return confirm('Do you really want to deactivate this case study?')"
                                                               class="btn btn-sm btn-warning" title="Deactivate">
                                                                <i class="fa fa-ban"></i>
                                                            </a>
                                                        <?php } else { ?>
                                                            <a href="manage_case_study?cid=<?php echo htmlentities($row['id']); ?>&action=activate"
                                                               onclick="return confirm('Do you really want to activate this case study?')"
                                                               class="btn btn-sm btn-success" title="Activate">
                                                                <i class="fa fa-check"></i>
                                                            </a>
                                                        <?php } ?>

                                                        <a href="manage_case_study?cid=<?php echo htmlentities($row['id']); ?>&action=delete"
                                                           onclick="return confirm('⚠️ This will permanently delete the case study. Continue?')"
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
