<?php
session_start();
include('includes/config.php');
error_reporting(0);
if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
} else {
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc.">
    <meta name="author" content="Coderthemes">
    <!-- App title -->
    <title>MindRaga | Dashboard</title>
    <link rel="stylesheet" href="../plugins/morris/morris.css">
    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">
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

    <!-- Begin page -->
    <div id="wrapper">

        <!-- Top Bar Start -->
        <div class="topbar">

            <!-- LOGO -->
            <div class="topbar-left">
                <a href="./dashboard" class="logo"><span>NP<span>Admin</span></span><i class="mdi mdi-layers"></i></a>
                <!-- Image logo -->
                <!--<a href="index.html" class="logo">-->
                <!--<span>-->
                <!--<img src="assets/images/logo.png" alt="" height="30">-->
                <!--</span>-->
                <!--<i>-->
                <!--<img src="assets/images/logo_sm.png" alt="" height="28">-->
                <!--</i>-->
                <!--</a>-->
            </div>

            <!-- Button mobile view to collapse sidebar menu -->
            <?php include('includes/topheader.php'); ?>
        </div>
        <!-- Top Bar End -->


        <!-- ========== Left Sidebar Start ========== -->
        <?php include('includes/leftsidebar.php'); ?>
        <!-- Left Sidebar End -->



        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="content-page">
            <!-- Start content -->
            <div class="content">
                <div class="container">
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Dashboard</h4>
                                <ol class="breadcrumb p-0 m-0">
                                   
                                    <li>
                                        <a href="#">Admin</a>
                                    </li>
                                    <li class="active">
                                        Dashboard
                                    </li>
                                </ol>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                    <!-- end row -->

                    <div class="row">
                        <!-- Testimonials -->
<a href="./manage_testimonial">
    <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="card-box widget-box-one">
            <i class="mdi mdi-account-star widget-one-icon"></i>
            <div class="wigdet-one-content">
                <p class="m-0 text-uppercase font-600 font-secondary text-overflow"
                    title="Statistics">Testimonials</p>
                <?php $query = mysqli_query($con, "select * from testimonials where status=1");
                    $countcat = mysqli_num_rows($query);
                ?>
                <h2><?php echo htmlentities($countcat); ?></h2>
            </div>
        </div>
    </div>
</a>

<!-- Blogs -->
<a href="./manage_blog">
    <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="card-box widget-box-one">
            <i class="mdi mdi-note-text widget-one-icon"></i>
            <div class="wigdet-one-content">
                <p class="m-0 text-uppercase font-600 font-secondary text-overflow"
                    title="Statistics">Blogs</p>
                <?php $query = mysqli_query($con, "select * from blogs where status=1");
                    $countcat = mysqli_num_rows($query);
                ?>
                <h2><?php echo htmlentities($countcat); ?></h2>
            </div>
        </div>
    </div>
</a>

<!-- Case Studies -->
<a href="./manage_case_study">
    <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="card-box widget-box-one">
            <i class="mdi mdi-file-document-box widget-one-icon"></i>
            <div class="wigdet-one-content">
                <p class="m-0 text-uppercase font-600 font-secondary text-overflow"
                    title="Statistics">Case Studies</p>
                <?php $query = mysqli_query($con, "select * from case_studies where status=1");
                    $countcat = mysqli_num_rows($query);
                ?>
                <h2><?php echo htmlentities($countcat); ?></h2>
            </div>
        </div>
    </div>
</a>

<!-- Courses -->
<a href="./manage_course">
    <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="card-box widget-box-one">
            <i class="mdi mdi-school widget-one-icon"></i>
            <div class="wigdet-one-content">
                <p class="m-0 text-uppercase font-600 font-secondary text-overflow"
                    title="Statistics">Courses</p>
                <?php $query = mysqli_query($con, "select * from courses where status=1");
                    $countcat = mysqli_num_rows($query);
                ?>
                <h2><?php echo htmlentities($countcat); ?></h2>
            </div>
        </div>
    </div>
</a>

<!-- Counter -->
<a href="./manage_counter">
    <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="card-box widget-box-one">
            <i class="mdi mdi-counter widget-one-icon"></i>
            <div class="wigdet-one-content">
                <p class="m-0 text-uppercase font-600 font-secondary text-overflow"
                    title="Statistics">Counter</p>
                <?php $query = mysqli_query($con, "select * from counters where status=1");
                    $countcat = mysqli_num_rows($query);
                ?>
                <h2><?php echo htmlentities($countcat); ?></h2>
            </div>
        </div>
    </div>
</a>

                         


                    </div>
                    <!-- end row -->



                </div>

            </div> <!-- content -->
            <?php include('includes/footer.php'); ?>

        </div>


        <!-- ============================================================== -->
        <!-- End Right content here -->
        <!-- ============================================================== -->


        

    </div>
    <!-- END wrapper -->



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
    <script src="../plugins/switchery/switchery.min.js"></script>

    <!-- Counter js  -->
    <script src="../plugins/waypoints/jquery.waypoints.min.js"></script>
    <script src="../plugins/counterup/jquery.counterup.min.js"></script>

    <!--Morris Chart-->
    <script src="../plugins/morris/morris.min.js"></script>
    <script src="../plugins/raphael/raphael-min.js"></script>

    <!-- Dashboard init -->
    <script src="assets/pages/jquery.dashboard.js"></script>

    <!-- App js -->
    <script src="assets/js/jquery.core.js"></script>
    <script src="assets/js/jquery.app.js"></script>

</body>

</html>
<?php } ?>