<?php
function d($str){
    echo "<pre>";
    print_r($str);
    echo "</pre>";
}
function dd($str){
    echo "<pre>";
    print_r($str);
    echo "</pre>";
    die();
}
function getSaveValue($conn, $str){
    $str  = trim($str);
    $str = mysqli_real_escape_string($conn, $str);
    $str = htmlentities($str);
    return $str;
}
function getData($conn, $table){
    $res = mysqli_query($conn, "SELECT * FROM `$table` ORDER BY `id` DESC");
    if(mysqli_num_rows($res)>0){
        while ($row=mysqli_fetch_assoc($res)){
            $data[] = $row;
        }
        return $data;
    }
}
function getRating($str, $number){
return str_repeat($str, $number);
}

function getTitle($conn,$table, $column, $id){
    $res = mysqli_query($conn, "SELECT `$column` FROM `$table` WHERE `id`='$id'");
    if(mysqli_num_rows($res)>0){
        $row = mysqli_fetch_array($res);
        return $row["$column"];
    }else{
        return "Empty";
    }
}
function getCount($conn,$table, $uid, $pid=""){
    $sql = " SELECT * FROM `$table` WHERE `user_id`='$uid' ";
    if($pid !=""){
        $sql .= " AND `product_id`='$pid' ";
    }
    $res = mysqli_query($conn, $sql);
    if(mysqli_num_rows($res)>0){
        return mysqli_num_rows($res);
    }else{
        return "0";
    }
}

?>