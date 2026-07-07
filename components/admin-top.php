<?php
session_start();
require_once("config.php");
require_once("functions.php");
$pageName = basename($_SERVER['PHP_SELF'],".php");
$fullPageName = ucwords(str_replace("-"," ",$pageName));
require_once("tables.php");
$msg = "";

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <link rel="shortcut icon" href="../img/favicon.png">
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title><?php echo ucwords(str_replace("-","",$pageName));?> | General E-Commerce Store</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="../css/styles.css" rel="stylesheet" />
        <link href="../css/custom.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>