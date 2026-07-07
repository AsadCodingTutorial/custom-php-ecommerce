<?php
require_once("tables.php");

if(isset($_GET["action"]) && $_GET["action"]!="logout"){
    //GETTING ID FORM URL
    $action = getSaveValue($conn, $_GET["action"]);
    //GETTING ID FORM URL
    $id = getSaveValue($conn, $_GET["id"]);

    //MATING ACTION AND DELETE RECORD AS PER ID FROM URL
    if($action == "delete"){
       if(mysqli_query($conn, "DELETE FROM `$table` WHERE `id`='$id'")){
        $_SESSION["msg"] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <strong>Deleted!</strong>  Record Deleted Successfully.
    </div>';

    }else{
        $_SESSION["msg"] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <strong>Error!</strong> Record Not Deleted.
    </div>';
    }
    }
    //MATING ACTION AND UPDATE RECORD ACTIVE STATUS AS PER ID FROM URL
    if($action == "active"){

    if(mysqli_query($conn, "UPDATE `$table` SET `status`='1' WHERE `id`='$id'")){
        $_SESSION["msg"] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <strong>Activated!</strong>  Status Updated Successfully.
    </div>';
    }else{
        $_SESSION["msg"] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <strong>Error!</strong> Status Not Updated.
    </div>';
    }

    }
     //MATING ACTION AND UPDATE RECORD DEACTIVATED STATUS AS PER ID FROM URL
    if($action == "deactivated"){
        if(mysqli_query($conn, "UPDATE `$table` SET `status`='0' WHERE `id`='$id'")){
            $_SESSION["msg"] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <strong>Deactivated!</strong>  Status Updated Successfully.
        </div>';

        }else{
            $_SESSION["msg"] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <strong>Error!</strong> Status Not Updated.
        </div>';
        }

    }
    //MATING ACTION AND UPDATE ROLE ADMIN AS PER ID FROM URL
    if($action == "admin"){
    if(mysqli_query($conn, "UPDATE `$table` SET `role`='1' WHERE `id`='$id'")){
        $_SESSION["msg"] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <strong>Admin!</strong>  Role Updated Successfully.
    </div>';
    }else{
        $_SESSION["msg"] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <strong>Error!</strong> Role Not Updated.
    </div>';
    }
    }
    //MATING ACTION AND UPDATE ROLE EDITOR AS PER ID FROM URL
    if($action == "editor"){
        if(mysqli_query($conn, "UPDATE `$table` SET `role`='0' WHERE `id`='$id'")){
            $_SESSION["msg"] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <strong>Editor!</strong>  Role Updated Successfully.
        </div>';
        }else{
            $_SESSION["msg"] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <strong>Error!</strong> Role Not Updated.
        </div>';
        }

    }

}
 //SELECT DATA FROM DATABASE
$res = mysqli_query($conn, "SELECT * FROM `$table` ORDER BY `id` DESC");

 //FLASH MESSAGE SESSION
if(isset($_SESSION["msg"])){
    echo $_SESSION["msg"];
    unset($_SESSION["msg"]);
}

?>