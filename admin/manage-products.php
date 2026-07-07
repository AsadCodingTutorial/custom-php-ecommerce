<?php
require_once("../components/admin-top.php");
require_once("../components/tables.php");

$fullPageName = str_replace("Manage ","", $fullPageName);

$title = "";
$categoryId = "";
$qty = "";
$mrp = "";
$price = "";
$shortDescription = "";
$longDescription = "";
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
    $categoryId = $row["category_id"];
    $image = $row["image"];
    $qty = $row["qty"];
    $mrp = $row["mrp"];
    $price = $row["price"];
    $shortDescription = $row["short_description"];
    $longDescription = $row["long_description"];
    $rating = $row["rating"];
}

if(isset($_POST["btn_submit"])){
    $title = getSaveValue($conn,$_POST["title"]);
    $categoryId = getSaveValue($conn,$_POST["category_id"]);
    $qty = getSaveValue($conn,$_POST["qty"]);
    $mrp = getSaveValue($conn,$_POST["mrp"]);
    $price = getSaveValue($conn,$_POST["price"]);
    $shortDescription = getSaveValue($conn,$_POST["short_description"]);
    $longDescription = getSaveValue($conn,$_POST["long_description"]);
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
    move_uploaded_file($_FILES["image"]["tmp_name"],"../assets/img/products/$image");
    }

    if(isset($_GET["id"]) && $_GET["id"]>0){
        $res = mysqli_query($conn, "UPDATE `$table` SET `title`='$title',`image`='$image',`category_id`='$categoryId',`mrp`='$mrp',`price`='$price',`qty`='$qty',`rating`='$rating',`long_description`='$longDescription',`short_description`='$shortDescription' WHERE `id`='$id'");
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
            $res = mysqli_query($conn, "INSERT INTO `$table` (`title`,`image`,`category_id`,`mrp`,`price`,`qty`,`rating`,`long_description`,`short_description`) VALUES ('$title','$image','$categoryId','$mrp','$price','$qty','$rating','$longDescription','$shortDescription')");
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
                                                <select id="category_id" name="category_id" class="form-control">
<?php
$resCategory = mysqli_query($conn, "SELECT * FROM `categories` WHERE `status`='1' ORDER BY `title` ");
if(mysqli_num_rows($resCategory)>0){
    while($rowCategory = mysqli_fetch_array($resCategory)){
        ?>
<option value="<?php echo $rowCategory["id"]?>"><?php echo $rowCategory["title"]?></option>

<?php
        // echo '<option value="'.$rowCategory["id"].'">'.$rowCategory["title"].'</option>';
    }
}else{
echo '<option value="0">No Item Found.</option>';
}

?>

                                                </select>

                                                <label for="category_id" class="text-capitalize">Categories</label>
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
                                                <input class="form-control" id="price" type="text" placeholder="price" required name="price" value="<?php echo $price;?>"/>
                                                <label for="price" class="text-capitalize">price</label>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="qty" type="text" placeholder="Qty" required name="qty" value="<?php echo $qty;?>"/>
                                                <label for="qty" class="text-capitalize">Qty</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="mrp" type="text" placeholder="mrp" required name="mrp" value="<?php echo $mrp;?>"/>
                                                <label for="mrp" class="text-capitalize">mrp</label>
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
                                                <textarea class="form-control" id="short_description" type="text" placeholder="short_description" required name="short_description"><?php echo $shortDescription;?></textarea>
                                                <label for="short_description" class="text-capitalize">short description</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <textarea class="form-control" id="long_description" placeholder="long_description" required name="long_description"><?php echo $longDescription;?></textarea>
                                                <label for="long_description" class="text-capitalize">long description</label>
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