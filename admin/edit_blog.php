<?php
session_start();
include('includes/config.php');
error_reporting(0);

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
    exit();
}

$id = intval($_GET['id']); // Blog ID

// Fetch blog data
$query = mysqli_query($con, "SELECT * FROM blogs WHERE id='$id'");
$row = mysqli_fetch_assoc($query);

if (!$row) {
    echo "<script>alert('Invalid Blog ID.'); window.location.href='manage_blog.php';</script>";
    exit();
}

// Update blog
if (isset($_POST['update'])) {
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $slug = mysqli_real_escape_string($con, $_POST['slug']);
    $content = mysqli_real_escape_string($con, $_POST['content']);
    $tags = mysqli_real_escape_string($con, $_POST['tags']);
    $status = intval($_POST['status']);

    // Handle image upload
    $image = $row['image'];
    if (!empty($_FILES["image"]["name"])) {
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $image_tmp_name = $_FILES["image"]["tmp_name"];
        $target_directory = "images/blog_images/";
        $target_file = $target_directory . $image_name;

        if (move_uploaded_file($image_tmp_name, $target_file)) {
            // Delete old image
            if (!empty($row['image']) && file_exists("blog_images/" . $row['image'])) {
                unlink("blog_images/" . $row['image']);
            }
            $image = $image_name;
        }
    }

    $update = mysqli_query($con, "UPDATE blogs 
        SET title='$title', slug='$slug', content='$content', tags='$tags', image='$image', status='$status' 
        WHERE id='$id'");

    if ($update) {
        echo "<script>alert('Blog updated successfully.'); window.location.href='manage_blog.php';</script>";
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
    <meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc.">
    <meta name="author" content="Coderthemes">

    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">
    <!-- App title -->
    <title>Edit Blogs | MindRaga</title>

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
    <link rel="stylesheet" href="../plugins/switchery/switchery.min.css">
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
                            <h4 class="page-title">Edit Blog</h4>
                            <ol class="breadcrumb p-0 m-0">
                                <li><a href="#">Blogs</a></li>
                                <li class="active">Edit Blog</li>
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
                                    <input type="text" class="form-control" name="title" value="<?php echo htmlentities($row['title']); ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="slug">Slug <span style="color:red">*</span></label>
                                    <input type="text" class="form-control" name="slug" value="<?php echo htmlentities($row['slug']); ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="content">Content <span style="color:red">*</span></label>
                                    <textarea class="summernote" name="content" rows="8" required><?php echo htmlentities($row['content']); ?></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="tags">Tags</label>
                                    <input type="text" class="form-control" name="tags" value="<?php echo htmlentities($row['tags']); ?>" placeholder="Comma separated tags">
                                </div>

                                <div class="form-group">
                                    <label for="image">Image</label><br>
                                    <?php if ($row['image']) { ?>
                                        <img src="images/blog_images/<?php echo htmlentities($row['image']); ?>" width="120" class="mb-2">
                                    <?php } ?>
                                    <input type="file" class="form-control" name="image" accept="image/*">
                                    <small class="text-muted">Leave blank to keep existing image</small>
                                </div>

                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control" name="status">
                                        <option value="1" <?php echo ($row['status'] == 1) ? 'selected' : ''; ?>>Active</option>
                                        <option value="0" <?php echo ($row['status'] == 0) ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>

                                <button type="submit" name="update" class="btn btn-success">Update Blog</button>
                                <a href="manage_blog.php" class="btn btn-secondary">Cancel</a>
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