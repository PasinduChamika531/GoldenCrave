<?php

require "connection.php";

    $name = $_POST["name"];
    $position = $_POST["position"];
    $feedText = $_POST["feedText"];

    if(empty($name)){
        echo ("Please enter Donar Name !!!");
    }else if(empty($position)){
        echo ("Please enter Donar Position !!!");
    }else if(empty($feedText)){
        echo ("Please enter Feedback");
    }else{

    Database::iud("INSERT INTO `feedback`(`feedback`,`donar`,`position`) VALUES 
    ('".$feedText."','".$name."','".$position."')");

    echo "success";

    }


?>