<?php
session_start();
include('includes/config.php');
error_reporting(0);

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
    exit();
}

// For adding Blog entry  
if (isset($_POST['submit'])) {
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $slug = mysqli_real_escape_string($con, $_POST['slug']);
    $content = mysqli_real_escape_string($con, $_POST['content']);
    $tags = mysqli_real_escape_string($con, $_POST['tags']);
    $status = intval($_POST['status']);
    $upload_date = date('Y-m-d H:i:s');

    // If slug is empty, generate from title
    if (empty($slug)) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    }

    // Handle image upload
    $image_name = $_FILES["image"]["name"];
    $image_tmp_name = $_FILES["image"]["tmp_name"];
    $target_directory = "images/blog_images/"; // make sure this folder exists
    $target_file = $target_directory . basename($image_name);

    if (!empty($image_name) && move_uploaded_file($image_tmp_name, $target_file)) {
        // Insert data into the database
        $query = "INSERT INTO blogs (title, slug, content, image, tags, status, created_at)
                  VALUES ('$title', '$slug', '$content', '$image_name', '$tags', '$status', '$upload_date')";

        if (mysqli_query($con, $query)) {
            echo "<script>alert('Blog added successfully.'); window.location.href='manage_blog';</script>";
        } else {
            echo "<script>alert('Error inserting data: " . mysqli_error($con) . "');</script>";
        }
    } else {
        // Insert without image
        $query = "INSERT INTO blogs (title, slug, content, tags, status, created_at)
                  VALUES ('$title', '$slug', '$content', '$tags', '$status', '$upload_date')";

        if (mysqli_query($con, $query)) {
            echo "<script>alert('Blog added successfully without image.'); window.location.href='manage_blog';</script>";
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
    <meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc.">
    <meta name="author" content="Coderthemes">

    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">
    <!-- App title -->
    <title>Add Blogs | MindRaga</title>

    <!-- Summernote css -->
    <link href="plugins/summernote/summernote.css" rel="stylesheet" />

    <!-- Select2 -->
    <link href="plugins/select2/css/select2.min.css" rel="stylesheet" type="text/css" />

    <!-- Jquery filer css -->
    <link href="plugins/jquery.filer/css/jquery.filer.css" rel="stylesheet" />
    <link href="plugins/jquery.filer/css/themes/jquery.filer-dragdropbox-theme.css" rel="stylesheet" />

    <!-- App css -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/core.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/components.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/icons.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/pages.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/menu.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/responsive.css" rel="stylesheet" type="text/css" />
    <!-- <link rel="stylesheet" href="../plugins/switchery/switchery.min.css"> -->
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
                                <h4 class="page-title">Add Blog</h4>
                                <ol class="breadcrumb p-0 m-0">
                                    <li><a href="#">Blogs</a></li>
                                    <li class="active">Add Blog</li>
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
                                        <label for="title">Title <span style="color:red">*</span></label>
                                        <input type="text" class="form-control" name="title" placeholder="Enter Blog Title" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="tags">Tags (comma separated)</label>
                                        <input type="text" class="form-control" name="tags" placeholder="e.g. Mind, Raga">
                                    </div>

                                    <div class="form-group">
                                        <label for="image">Featured Image</label>
                                        <input type="file" class="form-control" name="image" accept="image/*">
                                    </div>

                                    <div class="form-group">
                                        <label for="status">Status</label>
                                        <select class="form-control" name="status">
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="content">Content <span style="color:red">*</span></label>
                                        <textarea class="summernote" name="content" required></textarea>
                                    </div>

                                    <button type="submit" name="submit" class="btn btn-success">Save Blog</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- End Form -->

                </div>
            </div>
        </div>
    </div>


    <script>
        var resizefunc = [];
    </script>

    <!-- jQuery  -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/detect.js"></script>
    <script src="assets/js/fastclick.js"></script>
    <script src="assets/js/jquery.blockUI.js"></script>
    <script src="assets/js/waves.js"></script>
    <script src="assets/js/jquery.slimscroll.js"></script>
    <script src="assets/js/jquery.scrollTo.min.js"></script>
    <script src="plugins/switchery/switchery.min.js"></script>

    <!--Summernote js-->
    <script src="plugins/summernote/summernote.min.js"></script>
    <!-- Select 2 -->
    <script src="plugins/select2/js/select2.min.js"></script>
    <!-- Jquery filer js -->
    <script src="plugins/jquery.filer/js/jquery.filer.min.js"></script>

    <!-- page specific js -->
    <script src="assets/pages/jquery.blog-add.init.js"></script>

    <!-- App js -->
    <script src="assets/js/jquery.core.js"></script>
    <script src="assets/js/jquery.app.js"></script>

    <script>
        jQuery(document).ready(function() {

            $('.summernote').summernote({
                height: 240, // set editor height
                minHeight: null, // set minimum height of editor
                maxHeight: null, // set maximum height of editor
                focus: false // set focus to editable area after initializing summernote
            });
            // Select2
            $(".select2").select2();

            $(".select2-limiting").select2({
                maximumSelectionLength: 2
            });
        });
    </script>
    <script src="plugins/switchery/switchery.min.js"></script>

    <!--Summernote js-->
    <script src="plugins/summernote/summernote.min.js"></script>




</body>

</html>