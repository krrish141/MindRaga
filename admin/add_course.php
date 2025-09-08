<?php
session_start();
include('includes/config.php'); // your DB connection

if (isset($_POST['submit'])) {
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $subtitle = mysqli_real_escape_string($con, $_POST['subtitle']);
    $description = mysqli_real_escape_string($con, $_POST['description']);

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
        $image_name = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'images/courses/' . $image_name);
    } else {
        $image_name = '';
    }

    // Insert course into DB
    $query = "INSERT INTO courses (title, subtitle, description, image) 
              VALUES ('$title','$subtitle','$description','$image_name')";
    mysqli_query($con, $query);
    $course_id = mysqli_insert_id($con); // get the inserted course ID

    // Handle boxes dynamically
    if (!empty($_POST['box_title']) && !empty($_POST['box_description'])) {
        $titles = $_POST['box_title'];
        $descriptions = $_POST['box_description'];

        for ($i = 0; $i < count($titles); $i++) {
            $box_title = mysqli_real_escape_string($con, $titles[$i]);
            $box_description = mysqli_real_escape_string($con, $descriptions[$i]);

            mysqli_query($con, "INSERT INTO course_boxes (course_id, title, description) 
                                VALUES ('$course_id', '$box_title', '$box_description')");
        }
    }

    // Show alert and redirect
    echo "<script>alert('Course added successfully.'); window.location.href='manage_course';</script>";
    exit();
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
    <title>Add Course | MindRaga</title>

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
<style>
    input[type=text],
    textarea {
        width: 100%;
        padding: 5px;
        margin-top: 5px;
    }

    .box {
        border: 1px solid #ccc;
        padding: 10px;
        margin-top: 10px;
        position: relative;
    }

    .remove-box {
        position: absolute;
        top: 5px;
        right: 5px;
        cursor: pointer;
        color: red;
    }
</style>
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
                                <h4 class="page-title">Add Course</h4>
                                <ol class="breadcrumb p-0 m-0">
                                    <li><a href="#">Course</a></li>
                                    <li class="active">Add Course</li>
                                </ol>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-8 col-md-offset-2">
                            <div class="p-6">
                                <form method="post" enctype="multipart/form-data">
                                    <label>Course Title</label>
                                    <input type="text" class="form-control" name="title" required>

                                    <label>Subtitle</label>
                                    <input type="text" class="form-control" name="subtitle">

                                    <label>Description</label>
                                    <textarea name="description" class="summernote"></textarea>

                                    <div id="boxes-container">
                                        <div class="box">
                                            <span class="remove-box" onclick="removeBox(this)">X</span>
                                            <label>Box Title</label>
                                            <input type="text" class="form-control" name="box_title[]">
                                            <label>Box Description</label>
                                            <textarea class="form-control" name="box_description[]"></textarea>
                                        </div>
                                    </div>

                                    <button type="button" onclick="addBox()">Add Another Box</button>

                                    <div class="form-group">
                                    <label for="photo">Upload Photo</label>
                                    <input type="file" class="form-control" name="image" accept="image/*">
                                </div>
                                   

                                    <input type="submit" class="btn btn-success" name="submit" value="Save">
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
        function addBox() {
            const container = document.getElementById('boxes-container');
            const boxDiv = document.createElement('div');
            boxDiv.className = 'box';
            boxDiv.innerHTML = `
        <span class="remove-box" onclick="removeBox(this)">X</span>
        <label>Box Title</label>
        <input type="text" name="box_title[]">
        <label>Box Description</label>
        <textarea name="box_description[]"></textarea>
    `;
            container.appendChild(boxDiv);
        }

        function removeBox(el) {
            el.parentElement.remove();
        }
    </script>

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