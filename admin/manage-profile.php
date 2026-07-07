<?php
require_once("../components/admin-top.php");
require_once("../components/tables.php");

$fullPageName = str_replace("Manage ","", $fullPageName);

$name = "";
$email = "";
$password = "";
$image = "";
$msgTitle = "Inserted";
$btnTitle = "Create";
$required = "required";
if(isset($_GET["id"]) && $_GET["id"]>0){

    $msgTitle = "Updated";
    $btnTitle = "Update";
    $required = "";
    $id = getSaveValue($conn, $_GET["id"]);

    if($id != $_SESSION["ID"] && $_SESSION["ROLE"]!=1){
        $_SESSION["msg"] = '<div class="alert alert-warning alert-dismissible fade show msg" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <strong>Warning!</strong> Record Not Exist.
       </div>';
    //    header("location:$pageName?id=".$_SESSION["ID"]);
       header("location:dashboard");
        // die();
    }

    $resSel = mysqli_query($conn, "SELECT * FROM `$table` WHERE `id`='$id'");
    $row = mysqli_fetch_array($resSel);
    $name = $row["name"];
    $email = $row["email"];
    $password = $row["password"];
    $image = $row["image"];
}

if(isset($_POST["btn_submit"])){
    $name = getSaveValue($conn, $_POST["name"]);
    $email = getSaveValue($conn, $_POST["email"]);
    $password = getSaveValue($conn, $_POST["password"]);

    if(empty($password)){
        $password = getSaveValue($conn, $_POST["old_password"]);
    }else{
        $password = password_hash($password,PASSWORD_DEFAULT);
    }


    if(empty($_FILES["image"]["name"])){
        if(isset($_GET["id"]) && $_GET["id"]>0){
            $image = getSaveValue($conn, $_POST["old_image"]);
        }else{
            $image = "icon.jpg";
        }
    }else{
    $image = $_FILES["image"]["name"];
    $image = time()."-".$image;
    move_uploaded_file($_FILES["image"]["tmp_name"],"../assets/img/profile/$image");
    }

    if(isset($_GET["id"]) && $_GET["id"]>0){
        $res = mysqli_query($conn, "UPDATE `$table` SET `name`='$name',`image`='$image',`email`='$email',`password`='$password' WHERE `id`='$id'");
    }else{

        $resCheckRecordExist = mysqli_query($conn, "SELECT * FROM `$table` WHERE `email`='$email' ");
        if(mysqli_num_rows($resCheckRecordExist)>0){
            $_SESSION["msg"] = '<div class="alert alert-warning alert-dismissible fade show msg" role="alert">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <strong>Warning!</strong> Record Already Exist.
        </div>';

        if($_SESSION["ROLE"]==1){
        header("location:".strtolower($fullPageName));
        die();
        }

        }else{
            $res = mysqli_query($conn, "INSERT INTO `$table` (`name`, `image`,`email`,`password`) VALUES ('$name','$image','$email','$password')");
        }
    }

    if($res){
        $_SESSION["msg"] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <strong>Success!</strong>  Record '.$msgTitle.' Successfully.
    </div>';

    }else{
        $_SESSION["msg"] = '<div class="alert alert-warning alert-dismissible fade show msg" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <strong>Error!</strong> Record Not '.$msgTitle.'.
    </div>';
    }

    header("location:".strtolower($fullPageName));
}
echo $msg;
?>

<body class="sb-nav-fixed">

    <?php
    require_once("../components/admin-navbar.php");
    ?>

    <div id="layoutSidenav">
        <?php
        require_once("../components/admin-sidebar.php");
        ?>


        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4"><?php echo $btnTitle ." ".$fullPageName; ?></h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index">Dashboard</a></li>
                        <li class="breadcrumb-item active">
                            <?php echo $fullPageName; ?>
                        </li>
                    </ol>

                    <div class="card mb-4">
                        <div class="card-header text-end">
                            <?php if($_SESSION["ROLE"]==1){?>
                            <a href="<?php echo strtolower($fullPageName)?>" class="btn btn-sm btn-primary"><i class="fas fa-plus me-1"></i> View <?php echo $fullPageName; ?></a>
                            <?php }?>
                        </div>
                        <div class="card-body">
                            <form action="" method="post" enctype="multipart/form-data">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="name" type="text" placeholder="name" required name="name" value="<?php echo $name;?>"/>
                                                <label for="name" class="text-capitalize">name</label>
                                            </div>
                                        </div>
                                        <?php if($_SESSION["ROLE"]==1){?>
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="email" type="email" placeholder="email" required name="email" value="<?php echo $email;?>"/>
                                                <label for="email" class="text-capitalize">email</label>
                                            </div>
                                        </div>
                                        <?php }?>
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="password" type="password" placeholder="password" <?php echo $required?> name="password"/>
                                                <input class="form-control" id="" type="hidden" name="old_password" value="<?php echo $password?>" />
                                                <label for="password" class="text-capitalize">password</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="image" type="file" name="image" />
                                                <input class="form-control" id="" type="hidden" name="old_image" value="<?php echo $image?>" />
                                                <!-- <label for="image">Image</label> -->
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <button class="btn btn-primary" name="btn_submit"><?php echo $btnTitle?> Record</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <?php
    require_once("../components/admin-footer.php");
    ?>
