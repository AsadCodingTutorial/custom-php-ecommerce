<?php
require_once("../components/admin-top.php");
// require_once("../components/getData.php");





if(isset($_GET["id"]) && $_GET["id"]!="" && $_GET["id"]>0){
    $id = getSaveValue($conn, $_GET["id"]);

    if(isset($_POST["btn_order_status"])){
        $orderStatusId = getSaveValue($conn, $_POST["order_status_id"]);
         mysqli_query($conn, "UPDATE `ORDERS` SET `order_status_id`='$orderStatusId' WHERE `id`='$id'");
     }






$resOrder = mysqli_query($conn, "SELECT * FROM `orders` WHERE `id`='$id'");
    $rowOrder= mysqli_fetch_array($resOrder);
    $order_status_id = $rowOrder["order_status_id"];
    $name = $rowOrder["name"];
    $email = $rowOrder["email"];
    $address1 = $rowOrder["address1"];
    $address2 = $rowOrder["address2"];
    $city = $rowOrder["city"];
    $state = $rowOrder["state"];
    $phone = $rowOrder["phone"];






}else{
    header("location:orders");
}
$total = 0;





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
                    <h1 class="mt-4"><?php echo $fullPageName; ?></h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index">Dashboard</a></li>
                        <li class="breadcrumb-item active">
                            <?php echo $fullPageName;  ?>
                        </li>
                    </ol>

                    <div class="card mb-4">
                        <div class="card-body">
                            <table class="table table-hover table-striped text-capitalize text-center">
                                <thead class="text-uppercase text-center">
                                    <tr>
                                        <th>#Sr No.</th>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
$resOrderDetails = mysqli_query($conn, "SELECT * FROM `orders_details` WHERE `order_id`='$id' ORDER BY `id` DESC");
 if (mysqli_num_rows($resOrderDetails) > 0) {
$sr =  1;
while ($rowOrderDetails = mysqli_fetch_array($resOrderDetails)) {
                                         ?>
                                            <tr>
                                                <td><?php echo $sr ?></td>

    <td><?php echo getTitle($conn, "products",'title',$rowOrderDetails["product_id"]) ?></td>
    <td><?php echo $rowOrderDetails["price"] ?></td>
    <td><?php echo $rowOrderDetails["qty"] ?></td>
    <td><?php echo $rowOrderDetails["price"] * $rowOrderDetails["qty"] ?></td>


                                            </tr>

                                    <?php

$total = $total + $rowOrderDetails["price"] * $rowOrderDetails["qty"];
                                    $sr++;
                                        }
 }
                                    ?>
                                    <tr>
    <td colspan="5"></td>
</tr>
                                    <tr>
    <td colspan="3"></td>
    <td class="text-uppercase fw-bold">Sub Total</td>
    <td class="text-uppercase fw-bold"><?php echo $total;?></td>
</tr>
<tr>
    <td colspan="3"></td>
    <td class="text-uppercase fw-bold">Shipping</td>
    <td class="text-uppercase fw-bold"><?php echo 200;?></td>
</tr>
<tr>
    <td colspan="3"></td>
    <td class="text-uppercase fw-bold">Grand Total</td>
    <td class="text-uppercase fw-bold"><?php echo $total + 200;?></td>
</tr>
<tr>
    <td colspan="3"></td>
    <td class="text-uppercase fw-bold">Order Status</td>
    <td class="text-uppercase fw-bold"><?php echo getTitle($conn, "orders_status",'title', $order_status_id) ?></td>
</tr>
<tr>
    <td colspan="4"></td>
    <td class="text-uppercase fw-bold">
        <form action="" method="post">
        <select name="order_status_id" class="form-control">
        <?php
$resOrderStatus = mysqli_query($conn, "SELECT * FROM `orders_status`");
 if (mysqli_num_rows($resOrderStatus) > 0) {
$sr =  1;
while ($rowOrderStatus = mysqli_fetch_array($resOrderStatus)) {
    if($order_status_id == $rowOrderStatus["id"]){
        $selected = "selected";
    }else{
        $selected = "";
    }
echo '<option value="'.$rowOrderStatus["id"].'" '.$selected.'>'.$rowOrderStatus["title"].'</option>';
}
}
$order_status_id                            ?>
</select>
<button class="btn w-100 btn-primary" name="btn_order_status">Update Status</button>
</form>
    </td>

</tr>
<tr>
    <td colspan="5"><h4>USER DETAILS</h4></td>
</tr>
<tr>
    <td class="text-uppercase fw-bold">Name</td>
    <td class="text-uppercase fw-bold"><?php echo  $name?></td>
    <td colspan="3"></td>
</tr>
<tr>
    <td class="text-uppercase fw-bold">Email</td>
    <td class="text-uppercase fw-bold"><?php echo  $email?></td>
    <td colspan="3"></td>
</tr>
<tr>
    <td class="text-uppercase fw-bold">Phone</td>
    <td class="text-uppercase fw-bold"><?php echo  $phone?></td>
    <td colspan="3"></td>
</tr>
<tr>
    <td class="text-uppercase fw-bold">City/State</td>
    <td class="text-uppercase fw-bold"><?php echo  $city."/".$state?></td>
    <td colspan="3"></td>
</tr>
<tr>
    <td class="text-uppercase fw-bold">Address 1</td>
    <td class="text-uppercase fw-bold"><?php echo  $address1?></td>
    <td colspan="3"></td>
</tr>
<tr>
    <td class="text-uppercase fw-bold">Address 2</td>
    <td class="text-uppercase fw-bold"><?php echo  $address2?></td>
    <td colspan="3"></td>
</tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <?php
    require_once("../components/admin-footer.php");
    ?>