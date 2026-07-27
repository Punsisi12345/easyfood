<?php

session_start();
require "connection.php";

$email = $_SESSION["admin"]["email"];

$category = $_POST["ca"];
$name = $_POST["name"];
$price = $_POST["price"];
$status = $_POST["status"];
$dfh = $_POST["dfh"];
$dfo = $_POST["dfo"];
$desc = $_POST["desc"];



if($category == "0") {
    echo("Please select a Category");
}else if (empty($name)) {
    echo ("Please add name");
}else if (empty($price)) {
    echo ("Please add price");
}else if ($status == "0") {
    echo ("Please Select status");
}else if (empty($desc)) {
    echo ("Please Add Discription");
}else if (empty($dfh)) {
    echo ("please Add delivery fee horana");
}else if (empty($dfo)) {
    echo ("please Add delivery fee other");
}else {
    
    
    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d -> setTimezone($tz);
    $date = $d -> format("Y-m-d H:i:s");


    Database::iud("INSERT INTO `foods` (`category_id`,`name`,`price`,`status`,`description`, `datetime_added`,`delivery_fee_horana`,`delivery_fee_other`)
    VALUES ('".$category."','".$name."','".$price."','".$status."','".$desc."','".$date."',
    '".$dfh."','".$dfo."')");

    echo("Food Add successfully");

    $product_id = Database::$connection -> insert_id;

    $length = sizeof($_FILES);
    
    if($length = 1 && $length > 0) {

        $allowed_img_extention = array("image/jpg","image/jpeg","image/png","image/svg+xml");

        for ($x = 0; $x < $length; $x++) {
            if(isset($_FILES["image".$x])) {

                $img_file = $_FILES["image".$x];
                $file_extention = $img_file["type"];

                // echo ($file_extention);

                if (in_array($file_extention,$allowed_img_extention)) {

                    $new_img_extention;

                    if ($file_extention == "image/jpg") {
                        $new_img_extention = ".jpg";
                    }else if ($file_extention == "image/jpeg") {
                        $new_img_extention = ".jpeg";
                    }else if ($file_extention == "image/png") {
                        $new_img_extention = ".png";
                    }else if ($file_extention == "image/svg+xml") {
                        $new_img_extention = ".svg";
                    }

                    $file_name = "resource//foods//".$name."_".$x."_".uniqid().$new_img_extention;
                    move_uploaded_file($img_file["tmp_name"],$file_name);

                    Database::iud("INSERT INTO `food_images` (`path`,`food_id`) VALUES ('".$file_name."','".$product_id."')");

                }else {
                    echo("Invalid Image type");
                }

            }
        }

        // echo("Product Image saved successfully");

    }else {

        echo("Invalid image count");

    }

}

?>