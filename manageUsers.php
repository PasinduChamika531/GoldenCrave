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
    <link rel="icon" href="resources/admin.png">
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
                    <h3 class="text-warning"><i class="bi bi-flower1 me-2"></i>Golden Crave</h3>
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
                    <a href="manageUsers.php" class="nav-item nav-link active"><i class="fa fa-th me-2"></i>Manage Users</a>
                    <a href="feedbacks.php" class="nav-item nav-link"><i class="fa fa-keyboard me-2"></i>Feedbacks</a>
                    <a href="upload.php" class="nav-item nav-link"><i class="fa fa-laptop me-2"></i>Upload</a>
                    <a href="adminSignin.php" class="nav-item nav-link"><i class="bi bi-box-arrow-right fw-bolder fs-5 me-2"></i>Sign Out</a>
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0">
                <a href="index.php" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-warning mb-0"><i class="bi bi-flower1"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
                <form class="col-7 d-none d-md-flex ms-4">
                    <input class="form-control bg-dark border-0" type="search" placeholder="Search">
                </form>
                <div class="navbar-nav align-items-center ms-auto">
                    <div class="navbar-nav align-items-center ms-auto">
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                <img class="rounded-circle me-lg-2" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                                <span class="d-none d-lg-inline-flex">Admin</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                                <a href="adminSignin.php" class="dropdown-item">Log Out</a>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- Navbar End -->

            <!-- Members' Area Start -->
            <?php

            require "connection.php";

            $members_rs = Database::search("SELECT * FROM `members`");
            $member_num = $members_rs->num_rows;
            ?>
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">

                    <?php
                    for ($i = 0; $i < $member_num; $i++) {
                        $members_data = $members_rs->fetch_assoc();

                        $profilePic_rs = Database::search("SELECT * FROM `profile_img` WHERE `members_id`='" . $members_data["id"] . "'");
                        $profilePic_data = $profilePic_rs->fetch_assoc();
                    ?>

                        <!-- <div class="col-sm-4 col-xl-3 manageusers"> -->
                        <div class="col-sm-4 col-xl-3 manageusers" style="cursor:pointer;width: 280px;height: 150px;">
                            <!-- <div class="bg-secondary rounded p-4" style="display: flex; align-items:center; justify-content:center; flex-direction: column;"> -->
                            <div class="bg-secondary rounded p-4 d-flex align-items-center justify-content-center">

                                <?php
                                if (empty($profilePic_data["path"])) {
                                ?>

                                    <img class="rounded-circle me-lg-2" src="resources /member.png" alt="member.png" style="width: 100px; height: 100px;">
                                <?php
                                } else {
                                ?>
                                    <img class="rounded-circle me-lg-2" src="<?php echo $profilePic_data["path"]; ?>" alt="member.png" style="width: 100px; height: 100px;">
                                <?php
                                }

                                ?>

                                <h6 class="mt-3 text-center"><?php echo $members_data["first_name"] . " " . $members_data["last_name"]; ?></h6>

                            </div>

                            <div class="manageUserButtonContent">
                                <?php

                                if ($members_data["status_id"] == 1) {
                                ?>
                                    <button id="ub<?php echo $members_data['email']; ?>" type="button" class="btn btn-outline-light m-2" onclick="blockUser('<?php echo $members_data['email']; ?>');">Block User</button>
                                <?php
                                } else {
                                ?>
                                    <button id="ub<?php echo $members_data['email']; ?>"  type="button" class="btn btn-outline-success m-2"  onclick="blockUser('<?php echo $members_data['email']; ?>');">Unblock User</button>
                                <?php

                                }

                                ?>
                               
                                <button type="button" class="btn btn-outline-primary m-2" onclick="deleteUser();">Delete User</button>
                            </div>
                        </div>

                    <?php
                    }
                    ?>
                </div>
            </div>

            <!-- Members' Area End -->

            <!-- Toast Start -->
            <div class="toast-container position-fixed p-3 bottom-0 end-0">
                <div id="userBlockToast" class="toast align-items-center text-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body">
                            <strong class="me-auto">User Blocked Successfully</strong>
                        </div>
                        <button type="button" class="btn-close btn-close-danger me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            </div>

            <div class="toast-container position-fixed bottom-0 end-0 p-3">
                <div id="userDeleteToast" class="toast align-items-center text-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body">
                            <strong class="me-auto">User Deleted Successfully</strong>
                        </div>
                        <button type="button" class="btn-close btn-close-danger me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            </div>
            <!-- Toast End -->


            


            <!-- Back to Top -->
            <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

        </div>
        <!-- Content End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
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
    <script src="script.js"></script>
    <script src="js/main.js"></script>
</body>

</html>