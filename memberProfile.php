<?php

require "connection.php";
session_start();

?>

<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Member Profile</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="style3.css" />


    <link rel="icon" href="" />
</head>

<body>
    <div class="bio-row mt-2 ms-1">
        <a href="index.php" type="submit" class="btn">Home</a>
    </div>
    <section class="section about-section gray-bg" id="about">
        <div class="container">
            <div class="row align-items-center flex-row-reverse">
                <div class="col-lg-6">
                    <div class="about-text go-to">
                        <h3 class="dark-color">Member Profile</h3>
                        <!-- <h6 class="theme-color lead" style="font-family: patua;">A Lead UX &amp; UI designer based in Canada</h6></br> -->
                        <p style="font-family: lato;">Our supermarket is dedicated to providing a seamless shopping experience, offering a wide range of quality products at your fingertips. From fresh produce to household essentials, "Grocery Haven" is committed to making your grocery shopping convenient and efficient. Discover the joy of hassle-free shopping as we strive to meet your every requirement with a diverse selection and top-notch service.</p></br>
                        <div class="row about-list">
                            <div class="col-md-6">


                                <?php
                                $id = $_SESSION["user"]["id"];

                                $member_rs = Database::search("SELECT * FROM `members` WHERE `id`='" . $id . "'");
                                $data = $member_rs->fetch_assoc();

                                $image_rs = Database::search("SELECT * FROM `profile_img` WHERE `members_id`='" . $id . "'");
                                $image_data = $image_rs->fetch_assoc();

                                $country_rs = Database::search("SELECT * FROM `countries` WHERE `id`='" . $data["countries_id"] . "'");
                                $country_data = $country_rs->fetch_assoc();


                                ?>

                                <div class="bio-row">
                                    <p><span>First Name</span>: <?php echo $data["first_name"]; ?> </p>
                                </div>

                                <div class="bio-row">
                                    <p><span>Last Name </span>: <?php echo $data["last_name"]; ?> </p>
                                </div>

                                <div class="bio-row">
                                    <p><span>Mobile </span>: <?php echo $data["mobile"]; ?> </p>
                                </div>

                                <div class="bio-row">
                                    <p><span>Email</span>: <?php echo $data["email"]; ?> </p>
                                </div>
                                <div class="bio-row">
                                    <p><span>Country </span>: <?php echo $country_data["name"]; ?> </p>
                                </div>

                                <div class="bio-row">
                                    <a href="memberProfileEdit.php" type="submit" class="btn">Edit Profile</a>
                                </div>
                            </div>
                        </div></br></br>
                    </div>

                </div>
                <div class="col-lg-6">
                    <div class="about-avatar">

                        <?php
                        if (empty($image_data["path"])) {
                        ?>

                            <img src="img/new_user.png" width="300px;" title="" alt="">
                        <?php
                        } else {
                        ?>
                            <img src="<?php echo $image_data["path"] ?>" width="300px;" title="" alt="">
                        <?php
                        }

                        ?>

                    </div>
                </div>

            </div>

            <div class="counter">
                <div class="row">
                    <div class="col-6 col-lg-3">
                        <div class="count-data text-center">
                            <h6 class="count h2 fw-bold fs-1 counter-count" data-to="500" data-speed="500">500</h6>
                            <p class="m-0px font-w-600">Shops</p>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="count-data text-center">
                            <h6 class="count h2 fw-bold fs-1 counter-count" data-to="150" data-speed="150">150</h6>
                            <p class="m-0px font-w-600">Project Completed</p>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="count-data text-center">
                            <h6 class="count h2 fw-bold fs-1 counter-count" data-to="850" data-speed="850">8</h6>
                            <p class="m-0px font-w-600">Exported Countries</p>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="count-data text-center">
                            <h6 class="count h2 fw-bold fs-1 counter-count" data-to="190" data-speed="190">20</h6>
                            <p class="m-0px font-w-600">Years of Experience</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="bootstrap.bundle.js"></script>
    <script src="bootstrap.js"></script>
    <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/4.3.3/css/swiper.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/4.3.3/js/swiper.min.js"></script>
    <script src="bootstrap.bundle.js"></script>
    <!-- <script src="bootstrap.js"></script> -->
    <script src="script.js"></script>
</body>

</html>