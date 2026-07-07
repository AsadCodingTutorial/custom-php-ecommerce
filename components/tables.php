<?php
$table = "";
if($pageName == "categories" || $pageName=="manage-categories"){
    $table = "categories";
}
if($pageName == "products" || $pageName=="manage-products"){
    $table = "products";
}
if($pageName == "sliders" || $pageName=="manage-sliders"){
    $table = "sliders";
}
if($pageName == "users" || $pageName=="manage-users"){
    $table = "users";
}
if($pageName == "profile" || $pageName=="manage-profile"){
    $table = "admins";
}
if($pageName == "reviews" || $pageName=="manage-reviews"){
    $table = "reviews";
}
if($pageName == "orders" || $pageName=="manage-orders"){
    $table = "orders";
    $table1 = "orders_details";

}



?>