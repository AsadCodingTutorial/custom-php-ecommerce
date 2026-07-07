<?php
session_start();
require_once("config.php");
require_once("functions.php");

$pageName = basename($_SERVER['PHP_SELF'],".php");
$msg = "";
require_once("manage-cart.php");
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo ucwords(str_replace("-"," ",$pageName));?> | General E-Commerce Store</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="all,follow">
    <!-- gLightbox gallery-->
    <!-- <link rel="stylesheet" href="vendor/glightbox/css/glightbox.min.css"> -->
    <!-- Range slider-->
    <!-- <link rel="stylesheet" href="vendor/nouislider/nouislider.min.css"> -->
    <!-- Choices CSS-->
    <!-- <link rel="stylesheet" href="vendor/choices.js/public/assets/styles/choices.min.css"> -->
    <!-- Swiper slider-->
    <!-- <link rel="stylesheet" href="vendor/swiper/swiper-bundle.min.css"> -->
    <!-- Google fonts-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@300;400;700&amp;display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Martel+Sans:wght@300;400;800&amp;display=swap">
    <!-- theme stylesheet-->
    <link rel="stylesheet" href="css/style.default.css" id="theme-stylesheet">
    <!-- Custom stylesheet - for your changes-->
    <link rel="stylesheet" href="css/custom.css">
    <!-- Favicon-->
    <link rel="shortcut icon" href="img/favicon.png">
  </head>
