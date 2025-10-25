<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Golden Crave - Admin Home</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <!-- Icon -->
    <link rel="icon" href="resources /admin.png">
</head>

<body>
    <div class="container-fluid position-relative d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-dark position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-secondary navbar-dark">
                <a href="admin.php" class="navbar-brand mx-4 mb-3">
                    <h3 class="text-primary"><i class="bi bi-flower1 me-2"></i>Golden Crave</h3>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0">Admin</h6>
                        <span>Admin</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a href="admin.php" class="nav-item nav-link"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>                    
                    <a href="manageUsers.php" class="nav-item nav-link"><i class="fa fa-th me-2"></i>Manage Users</a>
                    <a href="feedbacks.php" class="nav-item nav-link"><i class="fa fa-keyboard me-2"></i>Feedbacks</a>
                    <a href="upload.php" class="nav-item nav-link active"><i class="fa fa-laptop me-2"></i>Upload</a>
                    <a href="signin.php" class="nav-item nav-link"><i class="bi bi-box-arrow-right fw-bolder fs-5 me-2"></i>Sign Out</a>
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0">
            <a href="admin.php" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="bi bi-flower1"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
                <form class="col-7 d-none d-md-flex ms-4">
                    <input class="form-control bg-dark border-0" type="search" placeholder="Search">
                </form>
                <div class="navbar-nav align-items-center ms-auto">
                    <div class="navbar-nav align-items-center ms-auto">
                        <a href="#" class="nav-link" data-bs-toggle="dropdown" onclick="uploadVideo();">
                            <i class="fa fa-plus me-lg-2"></i>
                            <span class="d-none d-lg-inline-flex">Add Videos</span>
                        </a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                <img class="rounded-circle me-lg-2" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                                <span class="d-none d-lg-inline-flex">Admin</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                                <a href="signin.php" class="dropdown-item">Log Out</a>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- Navbar End -->

            <!-- Members' Area Start -->

            <div class="container-fluid pt-4 px-4 mt-lg-1 mb-lg-2">
                <div class="row g-4">

                    <?php
                    for ($x = 0; $x < 3; $x++) {
                    ?>

                        <div class="col-sm-6 col-xl-4 upload" style="cursor:pointer;width: 380px;height: 250px;">
                            <div class="bg-secondary rounded p-4 d-flex align-align-items-center justify-content-center">
                                <iframe width="320" height="200" src="https://www.youtube.com/embed/ElG5-nXD0B8?si=-DWI7GKqseDYrXAm" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                            </div>
                            <div class="Videobuttoncontent">
                                <button type="button" class="btn btn-outline-primary m-2" onclick="deleteVideo();">Delete Video</button>
                            </div>
                        </div>

                        <div class="col-sm-6 col-xl-4 upload"  style="cursor:pointer;width: 380px;height: 250px;">
                            <div class="bg-secondary rounded p-4 d-flex align-align-items-center justify-content-center">
                                <iframe width="320" height="200" src="https://www.youtube.com/embed/j6Jop6K5ag8?si=ZwAZDeR0ob_iqUXR" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                            </div>
                            <div class="Videobuttoncontent">
                                <button type="button" class="btn btn-outline-primary m-2" onclick="deleteVideo();">Delete Video</button>
                            </div>
                        </div>

                        <div class="col-sm-6 col-xl-4 upload"  style="cursor:pointer;width: 380px;height: 250px;">
                            <div class="bg-secondary rounded p-4 d-flex align-align-items-center justify-content-center">
                                <iframe width="320" height="200" src="https://www.youtube.com/embed/pIGa8Yy2kRI?si=WROWwathD3P27_c8" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                            </div>
                            <div class="Videobuttoncontent">
                                <button type="button" class="btn btn-outline-primary m-2" onclick="deleteVideo();">Delete Video</button>
                            </div>
                        </div>

                        <div class="col-sm-6 col-xl-4 upload"  style="cursor:pointer;width: 380px;height: 250px;">
                            <div class="bg-secondary rounded p-4 d-flex align-align-items-center justify-content-center">
                                <iframe width="320" height="200" src="https://www.youtube.com/embed/98Dk_XqOAZs?si=hEB67YUqdC8v4uud" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                            </div>
                            <div class="Videobuttoncontent">
                                <button type="button" class="btn btn-outline-primary m-2" onclick="deleteVideo();">Delete Video</button>
                            </div>
                        </div>

                    <?php
                    }
                    ?>

                </div>
            </div>

            <!-- Members' Area End -->

            <!-- Toast Start -->
            <div class="toast-container position-fixed bottom-0 end-0 p-3">
                <div id="videoDeleteToast" class="toast align-items-center text-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body">
                            <strong class="me-auto">Video Deleted Successfully</strong>
                        </div>
                        <button type="button" class="btn-close btn-close-danger me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            </div>
            <!-- Toast End -->


            <!-- Footer Area Start -->
            <?php include "footer.php"; ?>
            <!-- Footer Area End -->
            

        </div>
        <!-- Content End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>


    <!-- Modal -->
    <div class="modal fade" id="uploadVideomodel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-dark" id="staticBackdropLabel">Upload Video</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">                        
                        <div class="col-12">
                            <label class="form-label">Embeded URL</label>
                            <div class="col-12 mb-3">
                                <input type="text" class="form-control" id="url" placeholder="Please paste only the embede URL here.">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary">Upload</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>