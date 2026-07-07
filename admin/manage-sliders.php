<?php
require_once("../components/admin-top.php");
require_once("../components/tables.php");

$fullPageName = str_replace("Manage ","", $fullPageName);

$title = "";
$tagLine = "";
$btnTitleSlider = "";
$btnLink = "";
$msgTitle = "Inserted";
$btnTitle = "Create";

if(isset($_GET["id"]) && $_GET["id"]>0){
    $msgTitle = "Updated";
    $btnTitle = "Update";
    $id = getSaveValue($conn, $_GET["id"]);
    $resSel = mysqli_query($conn, "SELECT * FROM `$table` WHERE `id`='$id'");
    $row = mysqli_fetch_array($resSel);


    $title = $row["title"];
    $image = $row["image"];
    $tagLine = $row["tagline"];
    $btnTitleSlider = $row["btn_title"];
    $btnLink = $row["btn_link"];
}

if(isset($_POST["btn_submit"])){
    $title = getSaveValue($conn,$_POST["title"]);
    $tagLine = getSaveValue($conn,$_POST["tagline"]);
    $btnTitleSlider = getSaveValue($conn,$_POST["btn_title"]);
    $btnLink = getSaveValue($conn,$_POST["btn_link"]);

    if(empty($_FILES["image"]["name"])){
        if(isset($_GET["id"]) && $_GET["id"]>0){
            $image = getSaveValue($conn, $_POST["old_image"]);
        }else{
            $image = "dummy.jpg";
        }
    }else{
    $image = $_FILES["image"]["name"];
    $image = time()."-".$image;
    move_uploaded_file($_FILES["image"]["tmp_name"],"../assets/img/sliders/$image");
    }

    if(isset($_GET["id"]) && $_GET["id"]>0){
        echo
        $res = mysqli_query($conn, "UPDATE `$table` SET `title`='$title',`image`='$image',`tagline`='$tagLine',`btn_title`='$btnTitleSlider',`btn_link`='$btnLink' WHERE `id`='$id'");
    }else{
        $resCheckRecordExist = mysqli_query($conn, "SELECT * FROM `$table` WHERE `title`='$title' ");
        if(mysqli_num_rows($resCheckRecordExist)>0){
            $_SESSION["msg"] = '<div class="alert alert-warning alert-dismissible fade show msg" role="alert">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <strong>Warning!</strong> Record Already Exist.
        </div>';
        header("location:".strtolower($fullPageName));
        die();
        }else{
            $res = mysqli_query($conn, "INSERT INTO `$table` (`title`,`image`,`tagline`,`btn_link`,`btn_title`) VALUES ('$title','$image','$tagLine','$btnLink','$btnTitleSlider')");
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

                            <a href="<?php echo strtolower($fullPageName)?>" class="btn btn-sm btn-primary"><i class="fas fa-plus me-1"></i> View <?php echo $fullPageName; ?></a>
                        </div>
                        <div class="card-body">
                            <form action="" method="post" enctype="multipart/form-data">
                                <div class="col-12">
                                    <div class="row">

                                        <div class="col-md-4">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="title" type="text" placeholder="Title" required name="title" value="<?php echo $title;?>"/>
                                                <label for="title" class="text-capitalize">Title</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="image" type="file" name="image" />
                                                <input class="form-control" id="" type="hidden" name="old_image" value="<?php echo $image?>" />
                                                <!-- <label for="image">Image</label> -->
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="tagline" type="text" placeholder="tagline" required name="tagline" value="<?php echo $tagLine;?>"/>
                                                <label for="tagline" class="text-capitalize">tagline</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="btn_title" type="text" placeholder="btn title" required name="btn_title" value="<?php echo $btnTitleSlider;?>"/>
                                                <label for="btn_title" class="text-capitalize">btn title</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="btn_link" type="url" placeholder="btn link" required name="btn_link" value="<?php echo $btnLink;?>"/>
                                                <label for="btn_link" class="text-capitalize">btn link</label>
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