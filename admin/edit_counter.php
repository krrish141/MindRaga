<?php
session_start();
include('includes/config.php');
error_reporting(0);

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
    exit();
}

$id = intval($_GET['id']); // Counter ID

// Fetch counter data
$query = mysqli_query($con, "SELECT * FROM counters WHERE id='$id'");
$row = mysqli_fetch_assoc($query);

if (!$row) {
    echo "<script>alert('Invalid Counter ID.'); window.location.href='manage_counters.php';</script>";
    exit();
}

// Update counter
if (isset($_POST['update'])) {
    $number = intval($_POST['number']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $status = intval($_POST['status']);

    $update = mysqli_query($con, "UPDATE counters 
        SET number='$number', description='$description', status='$status' 
        WHERE id='$id'");

    if ($update) {
        echo "<script>alert('Counter updated successfully.'); window.location.href='manage_counter';</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Counter | MindRaga</title>
    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/core.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/components.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/icons.css" rel="stylesheet" type="text/css" />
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
                            <h4 class="page-title">Edit Counter</h4>
                            <ol class="breadcrumb p-0 m-0">
                                <li><a href="#">Counters</a></li>
                                <li class="active">Edit Counter</li>
                            </ol>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <div class="row">
                    <div class="col-md-10 col-md-offset-1">
                        <div class="p-6">
                            <form method="post">

                                <div class="form-group">
                                    <label for="number">Number <span style="color:red">*</span></label>
                                    <input type="number" class="form-control" name="number"
                                        value="<?php echo htmlentities($row['number']); ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="description">Description <span style="color:red">*</span></label>
                                    <input type="text" class="form-control" name="description"
                                        value="<?php echo htmlentities($row['description']); ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control" name="status">
                                        <option value="1" <?php echo ($row['status'] == 1) ? 'selected' : ''; ?>>Active</option>
                                        <option value="0" <?php echo ($row['status'] == 0) ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>

                                <button type="submit" name="update" class="btn btn-success">Update Counter</button>
                                <a href="manage_counter" class="btn btn-secondary">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- End Form -->

            </div>
        </div>
    </div>
</div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/jquery.app.js"></script>

</body>
</html>
