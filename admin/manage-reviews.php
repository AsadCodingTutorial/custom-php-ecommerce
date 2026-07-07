<?php
require_once("../components/admin-top.php");
require_once("../components/tables.php");

$fullPageName = str_replace("Manage ","", $fullPageName);

$title = "";
$productId = "";
$date = "";
$review = "";
$rating = "";
$msgTitle = "Inserted";
$btnTitle = "Create";

if(isset($_GET["id"]) && $_GET["id"]>0){
    $msgTitle = "Updated";
    $btnTitle = "Update";
    $id = getSaveValue($conn, $_GET["id"]);
    $resSel = mysqli_query($conn, "SELECT * FROM `$table` WHERE `id`='$id'");
    $row = mysqli_fetch_array($resSel);
    $title = $row["title"];
    $productId = $row["product_id"];
    $image = $row["image"];
    $date = $row["date"];
    $review = $row["review"];
    $rating = $row["rating"];
}

if(isset($_POST["btn_submit"])){
    $title = getSaveValue($conn,$_POST["title"]);
    $productId = getSaveValue($conn,$_POST["product_id"]);
    $date = getSaveValue($conn,$_POST["date"]);
    $review = getSaveValue($conn,$_POST["review"]);
    $rating = getSaveValue($conn,$_POST["rating"]);

    if(empty($_FILES["image"]["name"])){
        if(isset($_GET["id"]) && $_GET["id"]>0){
            $image = getSaveValue($conn, $_POST["old_image"]);
        }else{
            $image = "dummy.jpg";
        }
    }else{
    $image = $_FILES["image"]["name"];
    $image = time()."-".$image;
    move_uploaded_file($_FILES["image"]["tmp_name"],"../assets/img/reviews/$image");
    }

    if(isset($_GET["id"]) && $_GET["id"]>0){
        $res = mysqli_query($conn, "UPDATE `$table` SET `title`='$title',`image`='$image',`product_id`='$productId',`date`='$date',`rating`='$rating',`review`='$review' WHERE `id`='$id'");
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
            $res = mysqli_query($conn, "INSERT INTO `$table` (`title`,`image`,`product_id`,`date`,`rating`,`review`) VALUES ('$title','$image','$productId','$date','$rating','$review')");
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
                                                <select id="product_id" name="product_id" class="form-control">
<?php
$resProducts = mysqli_query($conn, "SELECT * FROM `products` WHERE `status`='1' ORDER BY `title` ");
if(mysqli_num_rows($resProducts)>0){
    while($rowProducts = mysqli_fetch_array($resProducts)){
        ?>
<option value="<?php echo $rowProducts["id"]?>"><?php echo $rowProducts["title"]?></option>

<?php
        // echo '<option value="'.$rowCategory["id"].'">'.$rowCategory["title"].'</option>';
    }
}else{
echo '<option value="0">No Item Found.</option>';
}

?>

                                                </select>

                                                <label for="product_id" class="text-capitalize">Products</label>
                                            </div>
                                        </div>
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


                                        <div class="col-md-3">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="date" type="date" placeholder="date" required name="date" value="<?php echo $date;?>"/>
                                                <label for="date" class="text-capitalize">date</label>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-floating mb-3">
                                                <select id="rating" name="rating" class="form-control">

<option value="1">1 Star</option>
<option value="2">2 Stars</option>
<option value="3">3 Stars</option>
<option value="4">4 Stars</option>
<option value="5">5 Stars</option>

                                                </select>

                                                <label for="rating" class="text-capitalize">Rating</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <textarea class="form-control" id="review" type="text" placeholder="review" required name="review"><?php echo $review;?></textarea>
                                                <label for="review" class="text-capitalize">short description</label>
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