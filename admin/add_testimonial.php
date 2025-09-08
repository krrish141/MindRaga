<?php
session_start();
include('includes/config.php');
error_reporting(0);

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
} else {
    // For adding Testimonial entry  
    if (isset($_POST['submit'])) {
        $name = mysqli_real_escape_string($con, $_POST['name']);
        $designation = mysqli_real_escape_string($con, $_POST['designation']);
        $company = mysqli_real_escape_string($con, $_POST['company']);
        $message = mysqli_real_escape_string($con, $_POST['message']);
        $rating = intval($_POST['rating']);
        $upload_date = date('Y-m-d H:i:s');

        // Handle image upload
        $photo_name = $_FILES["photo"]["name"];
        $photo_tmp_name = $_FILES["photo"]["tmp_name"];
        $target_directory = "images/testimonial_photos/"; // make sure this folder exists
        $target_file = $target_directory . basename($photo_name);

        if (move_uploaded_file($photo_tmp_name, $target_file)) {
            // Insert data into the database
            $query = "INSERT INTO testimonials (name, designation, company, message, rating, photo, created_at, status) 
                      VALUES ('$name', '$designation', '$company', '$message', '$rating', '$photo_name', '$upload_date', 1)";

            if (mysqli_query($con, $query)) {
                echo "<script>alert('Testimonial added successfully.'); window.location.href='manage_testimonial.php';</script>";
            } else {
                echo "<script>alert('Error inserting data: " . mysqli_error($con) . "');</script>";
            }
        } else {
            echo "<script>alert('Error uploading photo.');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Add Testimonial | Admin Panel </title>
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
                            <h4 class="page-title">Add Testimonial</h4>
                            <ol class="breadcrumb p-0 m-0">
                                <li><a href="#">Testimonials</a></li>
                                <li class="active">Add Testimonial</li>
                            </ol>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <div class="row">
                    <div class="col-md-10 col-md-offset-1">
                        <div class="p-6">
                            <form method="post" enctype="multipart/form-data">

                                <div class="form-group">
                                    <label for="name">Name <span style="color:red">*</span></label>
                                    <input type="text" class="form-control" name="name" placeholder="Enter Name" required>
                                </div>

                                <div class="form-group">
                                    <label for="designation">Designation</label>
                                    <input type="text" class="form-control" name="designation" placeholder="e.g. CEO, Manager">
                                </div>

                                <div class="form-group">
                                    <label for="company">Company</label>
                                    <input type="text" class="form-control" name="company" placeholder="Company/Organization">
                                </div>

                                <div class="form-group">
                                    <label for="message">Testimonial Message <span style="color:red">*</span></label>
                                    <textarea class="form-control" name="message" rows="5" placeholder="Enter testimonial text" required></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="rating">Rating</label>
                                    <select class="form-control" name="rating">
                                        <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                                        <option value="4">⭐⭐⭐⭐ (4)</option>
                                        <option value="3">⭐⭐⭐ (3)</option>
                                        <option value="2">⭐⭐ (2)</option>
                                        <option value="1">⭐ (1)</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="photo">Upload Photo</label>
                                    <input type="file" class="form-control" name="photo" accept="image/*">
                                </div>

                                <button type="submit" name="submit" class="btn btn-success">Save Testimonial</button>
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
