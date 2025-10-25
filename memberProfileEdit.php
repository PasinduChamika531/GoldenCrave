<?php

require "connection.php";
session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit profile</title>
    <link rel="stylesheet" href="style3.css">
    <link rel="stylesheet" href="bootstrap.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
</head>


<body class="main_bg">
    <?php
    if (isset($_SESSION["user"])) {

        $id = $_SESSION["user"]["id"];

        $member_rs = Database::search("SELECT * FROM `members` WHERE `id`='".$id."'");
        $member_data = $member_rs->fetch_assoc();

        $image_rs = Database::search("SELECT * FROM `profile_img` WHERE `members_id`='" . $id . "'");
        $image_data = $image_rs->fetch_assoc();

    ?>
        <div class="form">

            <div class="form-text text-center">
                <h1><span><img src="art-1.png" alt=""></span> Member Profile</h1>
                <p class="fw-bold fs-4">Edit your profile</p>

                <?php
                if (empty($image_data)) {

                ?>
                    <input type="file" id="profileimg" style="display: none;" accept="image/*" onclick="changeImage();">
                    <label for="profileimg">
                        <img src="img/new_user.png" class="rounded-circle mt-5" style="width: 150px; height: 150px;" id="viewImg" /><br />
                        <img src="img/pluss.png" alt="" class="plus">
                    </label>


                <?php

                } else {

                ?>
                    <input type="file" id="profileimg" style="display: none;" accept="image/*" onclick="changeImage();">
                    <label for="profileimg">
                        <img src="<?php echo $image_data["path"]; ?>" class="rounded-circle mt-5" style="width: 150px; height: 150px;" id="viewImg" /><br />
                        <img src="img/pluss.png" alt="" class="plus">
                    </label>

                <?php
                }
                ?>

            </div>
            <div class="col-12">

                <div class="row">
                    <div class="col-6">
                        <span class="fs-4">First name</span>
                        <input class="form-control" type="text" placeholder="" required value="<?php echo $member_data["first_name"]; ?>" id="fname">
                    </div>
                    <div class="col-6">
                        <span class="fs-4">Last name</span>
                        <input class="form-control" type="text" placeholder="" required value="<?php echo $member_data["last_name"]; ?>" id="lname">
                    </div>
                </div>

                <div class="row">
                    <div class="col-6">
                        <span class="fs-4">Email</span>
                        <input class="form-control" type="text" placeholder="" disabled value="<?php echo $member_data["email"]; ?>" id="email">
                    </div>
                    <div class="col-6">
                        <span class="fs-4">Mobile</span>
                        <input class="form-control" type="text" placeholder="" required value="<?php echo $member_data["mobile"]; ?>" id="mobile">
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <span class="fs-4">Old Password</span>
                        <input class="form-control" type="text" placeholder="" required id="opassword">
                    </div>
                    <div class="col-6">
                        <span class="fs-4">New Password</span>
                        <input class="form-control" type="text" placeholder="" required id="npassword">
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <span class="fs-4">Country</span>

                        <select class="form-select"  id="country">
                            <option value="0">Select</option>

                            <?php

                            $country_rs = Database::search("SELECT * FROM `countries`");
                            $country_num = $country_rs->num_rows;

                            for ($x = 0; $x < $country_num; $x++) {
                                $country_data = $country_rs->fetch_assoc();
                            ?>

                                <option value="<?php echo $country_data["id"]; ?>"><?php echo $country_data["name"]; ?></option>

                            <?php
                            }

                            ?>

                        </select>

                    </div>
                </div>
                <div class="col-6 d-grid mt-4 mx-auto">
                    <button class="btn btn-outline-secondary" onclick="memberProfileUpdate();">Save</button>
                </div>
                <div class="col-6 d-grid mt-1 mb-4 mx-auto">
                    <a class="btn btn-outline-secondary" href="memberProfile.php">Back</a>
                </div>


            </div>

        </div>


    <?php
    } else {
        echo "<script> window.location.href='home.php'; </script>";
        exit;
    }

    ?>
    <!-- <script src="script1.js"></script> -->
    <script src="script.js"></script>
</body>

</html>