<?php
require_once("./components/config.php");
require_once("./components/functions.php");
if ($_SERVER["REQUEST_METHOD"]=="POST") {
    $name = getSaveValue($conn, $_POST["name"]);
    $email = getSaveValue($conn, $_POST["email"]);
    $subject = getSaveValue($conn, $_POST["subject"]);
    $message = getSaveValue($conn, $_POST["message"]);
    $res = mysqli_query($conn, "INSERT INTO `contacts` (`name`,`email`,`subject`,`message`) VALUES ('$name','$email','$subject','$message')");
    echo "Yes";
} else {
    echo "No";
}
