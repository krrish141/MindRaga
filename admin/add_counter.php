<?php
session_start();
include('includes/config.php');
error_reporting(0);

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
} else {
    // For adding Counter entry  
    if (isset($_POST['submit'])) {
        $counter_number = intval($_POST['counter_number']);
        $description = mysqli_real_escape_string($con, $_POST['description']);
        $upload_date = date('Y-m-d H:i:s');

        // Insert data into the database
        $query = "INSERT INTO counters (number, description, created_at, status) 
                  VALUES ('$counter_number', '$description', '$upload_date', 1)";

        if (mysqli_query($con, $query)) {
            echo "<script>alert('Counter added successfully.'); window.location.href='manage_counter';</script>";
        } else {
            echo "<script>alert('Error inserting data: " . mysqli_error($con) . "');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Add Counter | Admin Panel </title>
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
                            <h4 class="page-title">Add Counter</h4>
                            <ol class="breadcrumb p-0 m-0">
                                <li><a href="#">Counters</a></li>
                                <li class="active">Add Counter</li>
                            </ol>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <div class="row">
                    <div class="col-md-10  col-md-offset-1">
                        <div class="p-6">
                            <form method="post">

                                <div class="form-group">
                                    <label for="counter_number">Number <span style="color:red">*</span></label>
                                    <input type="number" class="form-control" name="counter_number" placeholder="Enter Number" required>
                                </div>

                                <div class="form-group">
                                    <label for="description">Description <span style="color:red">*</span></label>
                                    <input type="text" class="form-control" name="description" placeholder="Enter One-line Description" required>
                                </div>

                                <button type="submit" name="submit" class="btn btn-success">ADD Counter</button>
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
