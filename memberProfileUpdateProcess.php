<?php

session_start();

require "connection.php";

if (isset($_SESSION["user"])) {

    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $mobile = $_POST["mobile"];
    $opassword = $_POST["opassword"];
    $npassword = $_POST["npassword"];
    $country = $_POST["country"];

    if (isset($_FILES["image"])) {
        $image = $_FILES["image"];

        $allowed_image_extentions = array("image/jpg", "image/jpeg", "image/png", "image/svg+xml");
        $file_ex = $image["type"];

        if (!in_array($file_ex, $allowed_image_extentions)) {
            echo ("Please select a valid image.");
        } else {

            $new_file_extention;

            if ($file_ex == "image/jpg") {
                $new_file_extention = ".jpg";
            } else if ($file_ex == "image/jpeg") {
                $new_file_extention = ".jpeg";
            } else if ($file_ex == "image/png") {
                $new_file_extention = ".png";
            } else if ($file_ex == "image/svg+xml") {
                $new_file_extention = ".svg";
            }

            $file_name = "resource/memberProfilePic/" . $_SESSION["user"]["first_name"] . "_" . uniqid() . $new_file_extention;

            move_uploaded_file($image["tmp_name"], $file_name);

            $image_rs = Database::search("SELECT * FROM `profile_img` WHERE 
            `members_id`='" . $_SESSION["user"]["id"] . "'");
            $image_num = $image_rs->num_rows;

            if ($image_num == 1) {

                Database::iud("UPDATE `profile_img` SET `path`='" . $file_name . "' WHERE 
                `members_id`='" . $_SESSION["user"]["id"] . "'");
            } else {

                Database::iud("INSERT INTO `profile_img` (`path`,`members_id`) VALUES 
                ('" . $file_name . "','" . $_SESSION["user"]["id"] . "')");
            }
        }
    }


        $member_rs = Database::search("SELECT * FROM `members` WHERE `id`='".$_SESSION["user"]["id"]."'");
        $member_data = $member_rs->fetch_assoc();

    if(empty($country)){
        echo ("Please Select Your Country");
    }else{

    if(empty($npassword)){

        Database::iud("UPDATE `members` SET `first_name`='" . $fname . "',`last_name`='" . $lname . "',`mobile`='" . $mobile . "',`countries_id`='".$country."'
         WHERE `id`='" . $_SESSION["user"]["id"] . "'");

        echo ("success");

    }else{

        if($member_data["password"] == $opassword){
            Database::iud("UPDATE `members` SET `first_name`='" . $fname . "',`last_name`='" . $lname . "',`mobile`='" . $mobile . "',`countries_id`='".$country."'
            ,`password`='".$npassword."' WHERE `id`='" . $_SESSION["user"]["id"] . "'");

            echo ("success");
        }else{
            echo("Wrong Password");
        }


    }

    }

   
} else {
    echo ("Please login first");
}
