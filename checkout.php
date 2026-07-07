
<?php
require_once("./components/top.php");
if(!isset($_SESSION["ID"])){
  header("location:index");
}
$cartTotal = 0;
$uid = $_SESSION["ID"];
$shipping  = 200;

if (isset($_POST["btn_order"])) {
  $name = getSaveValue($conn, $_POST["name"]);
  $email = getSaveValue($conn, $_POST["email"]);
  $phone = getSaveValue($conn, $_POST["phone"]);
  $address1 = getSaveValue($conn, $_POST["address1"]);
  $address2 = getSaveValue($conn, $_POST["address2"]);
  $city = getSaveValue($conn, $_POST["city"]);
  $state = getSaveValue($conn, $_POST["state"]);

  $paymentMethod = getSaveValue($conn, $_POST["payment_method"]);
  if($paymentMethod == "cod"){
    $paymentStatus = 1;
  }
  $orderStatus = 1;

  $resCart = mysqli_query($conn, "SELECT * FROM `cart` WHERE `user_id`='" . $_SESSION['ID'] . "' ORDER BY `id`");

  if (mysqli_num_rows($resCart) > 0) {
  while ($rowCart = mysqli_fetch_assoc($resCart)) {

  $cartTotal = $cartTotal + ($rowCart["qty"] * getTitle($conn, "products","price",$rowCart["product_id"]));

  }
  }

$res = mysqli_query($conn, "INSERT INTO `orders` (`order_status_id`, `user_id`, `name`, `email`, `address1`, `address2`, `city`, `state`, `phone`, `total`, `shipping`, `payment_status`, `payment_method`) VALUES ('$orderStatus', '$uid', '$name','$email','$address1','$address2','$city','$state','$phone','$cartTotal','$shipping','$paymentStatus','$paymentMethod')");
if($res){
  $orderId = mysqli_insert_id($conn);

  $resCart = mysqli_query($conn, "SELECT * FROM `cart` WHERE `user_id`='" . $_SESSION['ID'] . "' ORDER BY `id`");

  if (mysqli_num_rows($resCart) > 0) {
  while ($rowCart = mysqli_fetch_assoc($resCart)) {

    $productId = $rowCart["product_id"];
    $qty = $rowCart["qty"];
    $price = getTitle($conn, "products","price",$rowCart["product_id"]);

   $resOrderDetail =  mysqli_query($conn, "INSERT INTO `orders_details`(`order_id`, `product_id`, `qty`, `price`) VALUES ('$orderId', '$productId','$qty','$price')");
   if($resOrderDetail){
    mysqli_query($conn, "DELETE FROM `cart` WHERE `user_id`='" . $_SESSION['ID'] . "'");

    $_SESSION["msg"] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  <strong>Thank You!</strong> Your Order is placed.
</div>';
header("location:index");
   }else{
    $msg = '<div class="alert alert-warning alert-dismissible fade show msg" role="alert">
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    <strong>Warning!</strong> Order Not Placed.
  </div>';
  }

  }
  }
}else{
  $msg = '<div class="alert alert-warning alert-dismissible fade show msg" role="alert">
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  <strong>Warning!</strong> Order Not Placed.
</div>';
}



  // if($paymentMethod == "easypaisa"){
  //   $paymentStatus = "Pending";
  // }


}


?>
  <body>
  <?php
    require_once("./components/search.php");
    ?>
    <div class="page-holder">
      <!-- navbar-->
      <?php
require_once("./components/header.php");
?>
      <div class="container">
        <!-- HERO SECTION-->
        <?php
require_once("./components/page-header.php");
?>

        <section class="py-5">
          <!-- BILLING ADDRESS-->
          <h2 class="h5 text-uppercase mb-4">Billing details</h2>
          <div class="row">
            <div class="col-lg-8">
              <form action="" method="POST">
                <div class="row gy-3">
                  <div class="col-lg-12">
                    <label class="form-label text-sm text-uppercase" for="firstName">Full name </label>
                    <input class="form-control form-control-lg" type="text" id="firstName" placeholder="Enter your first name" name="name">
                  </div>

                  <div class="col-lg-6">
                    <label class="form-label text-sm text-uppercase" for="email">Email address </label>
                    <input class="form-control form-control-lg" type="email" id="email" placeholder="e.g. Jason@example.com" name="email">
                  </div>
                  <div class="col-lg-6">
                    <label class="form-label text-sm text-uppercase" for="phone">Phone number </label>
                    <input class="form-control form-control-lg" type="tel" id="phone" placeholder="e.g. +02 245354745" name="phone">
                  </div>
                  <div class="col-lg-12">
                    <label class="form-label text-sm text-uppercase" for="address">Address line 1 </label>
                    <input class="form-control form-control-lg" type="text" id="address" placeholder="House number and street name" name="address1">
                  </div>
                  <div class="col-lg-12">
                    <label class="form-label text-sm text-uppercase" for="addressalt">Address line 2 </label>
                    <input class="form-control form-control-lg" type="text" id="addressalt" placeholder="Apartment, Suite, Unit, etc (optional)" name="address2">
                  </div>
                  <div class="col-lg-6">
                    <label class="form-label text-sm text-uppercase" for="city">Town/City </label>
                    <input class="form-control form-control-lg" type="text" id="city" name="city">
                  </div>
                  <div class="col-lg-6">
                    <label class="form-label text-sm text-uppercase" for="state" >State/County </label>
                    <input class="form-control form-control-lg" type="text" id="state" name="state">
                  </div>
                  <div class="col-lg-12 form-group">
    <div class="form-check form-check-inline">
  <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked>
  <label class="form-check-label" for="cod">Cash On Delivery</label>
</div>
<!-- <div class="form-check form-check-inline">
  <input class="form-check-input" type="radio" name="payment_method" id="easypaisa" value="easypaisa">
  <label class="form-check-label" for="easypaisa">Easy Paisa</label>
</div> -->

                  </div>
                  <div class="col-lg-12 form-group">
                    <button class="btn btn-dark" type="submit" name="btn_order">Place order</button>
                  </div>
                </div>
              </form>
            </div>
            <?php

            $resCart = mysqli_query($conn, "SELECT * FROM `cart` WHERE `user_id`='" . $_SESSION['ID'] . "' ORDER BY `id`");

            if (mysqli_num_rows($resCart) > 0) {
            while ($rowCart = mysqli_fetch_assoc($resCart)) {

            $cartTotal = $rowCart["qty"] * getTitle($conn, "products","price",$rowCart["product_id"]);

            }
            }
            ?>
            <!-- ORDER SUMMARY-->
            <div class="col-lg-4">
              <div class="card border-0 rounded-0 p-lg-4 bg-light">
                <div class="card-body">
                  <h5 class="text-uppercase mb-4">Cart total</h5>
                  <ul class="list-unstyled mb-0">
                    <li class="d-flex align-items-center justify-content-between"><strong class="text-uppercase small font-weight-bold">Subtotal</strong><span class="text-muted small">Rs<?php echo $cartTotal;?></span></li>
                    <li class="d-flex align-items-center justify-content-between"><strong class="text-uppercase small font-weight-bold">shipping</strong><span class="text-muted small">Rs<?php echo $shipping;?></span></li>
                    <li class="border-bottom my-2"></li>
                    <li class="d-flex align-items-center justify-content-between mb-4"><strong class="text-uppercase small font-weight-bold">Total</strong><span>Rs<?php echo $cartTotal + $shipping;?></span></li>

                  </ul>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>

      <?php
require_once("./components/footer.php");
?>
      <?php
require_once("./components/bottom.php");
?>
