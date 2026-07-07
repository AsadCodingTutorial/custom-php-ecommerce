<?php
if (isset($_GET["action"]) && $_GET["action"] != "logout") {
    //GETTING ID FORM URL
    $action = getSaveValue($conn, $_GET["action"]);
    //GETTING ID FORM URL
    $pid = getSaveValue($conn, $_GET["pid"]);
    $uid = getSaveValue($conn, $_GET["uid"]);
    $type = getSaveValue($conn, $_GET["type"]);
    if(isset($_GET["qty"])){
        $qty = getSaveValue($conn, $_GET["qty"]);
    }else{
        $qty = 1;
    }

    //WISHLIST
    if ($action == "wishlist") {
        //ADDING TO WISHLIST
        if ($type == "add") {
            //CHECK IF PRODUCT IS ALREADY IN WISHLIST
            $resWishList = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE `user_id`='$uid' AND `product_id`='$pid'");
            if (mysqli_num_rows($resWishList) == 0) {
                mysqli_query($conn, "INSERT INTO `wishlist` (`user_id`,`product_id`) VALUES ('$uid','$pid')");
            }
        }
        //DELETING WISHLIST
        if ($type == "delete") {
            mysqli_query($conn, "DELETE FROM `wishlist` WHERE `user_id='$uid' AND `product_id`='$pid'");
        }
    }

    if($action == "cart"){
        if($type == "add"){
            $resCart = mysqli_query($conn, "SELECT * FROM `cart` WHERE `user_id`='$uid' AND `product_id`='$pid'");
            if (mysqli_num_rows($resCart) == 0) {
                mysqli_query($conn, "INSERT INTO `cart` (`user_id`,`product_id`,`qty`) VALUES ('$uid','$pid','$qty')");
            }else{
                mysqli_query($conn,"UPDATE `cart` SET `qty` = '$qty' WHERE `user_id` = '$uid' AND `product_id` = '$pid'");
            }
        }
        if($type == "delete"){
            mysqli_query($conn,"DELETE FROM `cart` WHERE `user_id` = '$uid' AND `product_id` = '$pid'");
        }
        if($type == "update"){
            mysqli_query($conn,"UPDATE `cart` SET `qty` = '$qty' WHERE `user_id` = '$uid' AND `product_id` = '$pid'");
        }

    }
    header("location:$pageName");
}
echo $msg;
