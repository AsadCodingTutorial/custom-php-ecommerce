<?php
if(isset($_GET["action"]) && $_GET["action"]=="logout"){
    session_destroy();
    header("location:index");
}

if(!isset($_SESSION["ID"])){
    header("location:index");
}

?>