<?php
session_start();
include('includes/config.php');
error_reporting(0);

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
    exit();
}

$id = intval($_GET['id']); // Testimonial ID

// Fetch testimonial data
$query = mysqli_query($con, "SELECT * FROM testimonials WHERE id='$id'");
$row = mysqli_fetch_assoc($query);

if (!$row) {
    echo "<script>alert('Invalid Testimonial ID.'); window.location.href='manage_testimonial';</script>";
    exit();
}

// Update testimonial
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $designation = mysqli_real_escape_string($con, $_POST['designation']);
    $company = mysqli_real_escape_string($con, $_POST['company']);
    $message = mysqli_real_escape_string($con, $_POST['message']);
    $rating = intval($_POST['rating']);
    $status = intval($_POST['status']);

    // Handle photo upload
    $photo = $row['photo'];
    if (!empty($_FILES["photo"]["name"])) {
        $photo_name = time() . "_" . basename($_FILES["photo"]["name"]);
        $photo_tmp_name = $_FILES["photo"]["tmp_name"];
        $target_directory = "testimonial_photos/";
        $target_file = $target_directory . $photo_name;

        if (move_uploaded_file($photo_tmp_name, $target_file)) {
            // delete old photo
            if (!empty($row['photo']) && file_exists("testimonial_photos/" . $row['photo'])) {
                unlink("testimonial_photos/" . $row['photo']);
            }
            $photo = $photo_name;
        }
    }

    $update = mysqli_query($con, "UPDATE testimonials 
        SET name='$name', designation='$designation', company='$company', 
            message='$message', rating='$rating', photo='$photo', status='$status' 
        WHERE id='$id'");

    if ($update) {
        echo "<script>alert('Testimonial updated successfully.'); window.location.href='manage_testimonial';</script>";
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
    <title>Edit Testimonial | Admin Panel</title>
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
                                <h4 class="page-title">Edit Testimonial</h4>
                                <ol class="breadcrumb p-0 m-0">
                                    <li><a href="#">Testimonials</a></li>
                                    <li class="active">Edit Testimonial</li>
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
                                        <input type="text" class="form-control" name="name"
                                            value="<?php echo htmlentities($row['name']); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="designation">Designation</label>
                                        <input type="text" class="form-control" name="designation"
                                            value="<?php echo htmlentities($row['designation']); ?>">
                                    </div>

                                    <div class="form-group">
                                        <label for="company">Company</label>
                                        <input type="text" class="form-control" name="company"
                                            value="<?php echo htmlentities($row['company']); ?>">
                                    </div>

                                    <div class="form-group">
                                        <label for="message">Testimonial Message <span style="color:red">*</span></label>
                                        <textarea class="form-control" name="message" rows="5" required><?php echo htmlentities($row['message']); ?></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="rating">Rating</label>
                                        <select class="form-control" name="rating">
                                            <?php for ($i = 5; $i >= 1; $i--) { ?>
                                                <option value="<?php echo $i; ?>" <?php echo ($row['rating'] == $i) ? 'selected' : ''; ?>>
                                                    <?php echo str_repeat("⭐", $i) . " ($i)"; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="photo">Photo</label><br>
                                        <?php if ($row['photo']) { ?>
                                            <img src="testimonial_photos/<?php echo htmlentities($row['photo']); ?>"
                                                width="80" height="80" class="rounded-circle mb-2">
                                        <?php } ?>
                                        <input type="file" class="form-control" name="photo" accept="image/*">
                                        <small class="text-muted">Leave blank to keep existing photo</small>
                                    </div>

                                    <div class="form-group">
                                        <label for="status">Status</label>
                                        <select class="form-control" name="status">
                                            <option value="1" <?php echo ($row['status'] == 1) ? 'selected' : ''; ?>>Active</option>
                                            <option value="0" <?php echo ($row['status'] == 0) ? 'selected' : ''; ?>>Inactive</option>
                                        </select>
                                    </div>

                                    <button type="submit" name="update" class="btn btn-success">Update Testimonial</button>
                                    <a href="manage_testimonial" class="btn btn-secondary">Cancel</a>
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