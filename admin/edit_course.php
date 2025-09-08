<?php
session_start();
include('includes/config.php');
error_reporting(0);

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
    exit();
}

$id = intval($_GET['id']); // Course ID

// Fetch course data
$query = mysqli_query($con, "SELECT * FROM courses WHERE id='$id'");
$row = mysqli_fetch_assoc($query);

if (!$row) {
    echo "<script>alert('Invalid Course ID.'); window.location.href='manage_course';</script>";
    exit();
}

// Handle course update
if (isset($_POST['update_course'])) {
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $subtitle = mysqli_real_escape_string($con, $_POST['subtitle']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $status = intval($_POST['status']);

    // Handle course image upload
    $image = $row['image'];
    if (!empty($_FILES['image']['name'])) {
        $img_name = time() . "_" . basename($_FILES['image']['name']);
        $img_tmp = $_FILES['image']['tmp_name'];
        $target_dir = "images/courses/";
        $target_file = $target_dir . $img_name;

        if (move_uploaded_file($img_tmp, $target_file)) {
            if (!empty($row['image']) && file_exists("courses/" . $row['image'])) {
                unlink("images/courses/" . $row['image']);
            }
            $image = $img_name;
        }
    }

    $update_course = mysqli_query($con, "UPDATE courses SET 
        title='$title', subtitle='$subtitle', description='$description', 
        image='$image', status='$status' WHERE id='$id'");

    if ($update_course) {
        echo "<script>alert('Course updated successfully.'); window.location.href='manage_course';</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again.');</script>";
    }
}

// Handle course boxes update
if (isset($_POST['update_boxes'])) {
    foreach ($_POST['box_id'] as $index => $box_id) {
        $box_title = mysqli_real_escape_string($con, $_POST['box_title'][$index]);
        $box_desc = mysqli_real_escape_string($con, $_POST['box_desc'][$index]);
        mysqli_query($con, "UPDATE course_boxes SET title='$box_title', description='$box_desc' WHERE id='$box_id'");
    }
    echo "<script>alert('Course boxes updated successfully.'); window.location.href='edit_course?id=$id';</script>";
}

// Fetch course boxes
$boxes_query = mysqli_query($con, "SELECT * FROM course_boxes WHERE course_id='$id' ORDER BY id ASC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Course | Admin Panel</title>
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
                            <h4 class="page-title">Edit Course</h4>
                            <ol class="breadcrumb p-0 m-0">
                                <li><a href="#">Courses</a></li>
                                <li class="active">Edit Course</li>
                            </ol>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>

                <!-- Course Form -->
                <div class="row">
                    <div class="col-md-10 col-md-offset-1">
                        <div class="p-6">
                            <form method="post" enctype="multipart/form-data">

                                <div class="form-group">
                                    <label>Title <span style="color:red">*</span></label>
                                    <input type="text" class="form-control" name="title" value="<?php echo htmlentities($row['title']); ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Subtitle</label>
                                    <input type="text" class="form-control" name="subtitle" value="<?php echo htmlentities($row['subtitle']); ?>">
                                </div>

                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea class="form-control" name="description" rows="5"><?php echo htmlentities($row['description']); ?></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Image</label><br>
                                    <?php if ($row['image']) { ?>
                                        <img src="images/courses/<?php echo htmlentities($row['image']); ?>" width="100" class="mb-2">
                                    <?php } ?>
                                    <input type="file" class="form-control" name="image" accept="image/*">
                                    <small class="text-muted">Leave blank to keep existing image</small>
                                </div>

                                <div class="form-group">
                                    <label>Status</label>
                                    <select class="form-control" name="status">
                                        <option value="1" <?php echo ($row['status']==1)?'selected':''; ?>>Active</option>
                                        <option value="0" <?php echo ($row['status']==0)?'selected':''; ?>>Inactive</option>
                                    </select>
                                </div>

                                <button type="submit" name="update_course" class="btn btn-success">Update Course</button>
                                <a href="manage_course" class="btn btn-secondary">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- End Course Form -->

                <hr>

                <!-- Course Boxes Form -->
                <div class="row">
                    <div class="col-md-10 col-md-offset-1">
                        <h4>Course Boxes</h4>
                        <form method="post">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $box_index = 1;
                                    while ($box = mysqli_fetch_assoc($boxes_query)) {
                                    ?>
                                        <tr>
                                            <td><?php echo $box_index++; ?></td>
                                            <td>
                                                <input type="hidden" name="box_id[]" value="<?php echo $box['id']; ?>">
                                                <input type="text" name="box_title[]" class="form-control" value="<?php echo htmlentities($box['title']); ?>">
                                            </td>
                                            <td>
                                                <textarea name="box_desc[]" class="form-control"><?php echo htmlentities($box['description']); ?></textarea>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                            <button type="submit" name="update_boxes" class="btn btn-primary">Update Boxes</button>
                        </form>
                    </div>
                </div>
                <!-- End Boxes Form -->

            </div>
        </div>
    </div>
</div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/jquery.app.js"></script>

</body>
</html>
