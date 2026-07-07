
<?php
require_once("./components/top.php");
if(!isset($_SESSION["ID"])){
  header("location:index");
}
$cartTotal = 0;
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
          <h2 class="h5 text-uppercase mb-4">Shopping cart</h2>
          <div class="row">
            <div class="col-lg-8 mb-4 mb-lg-0">
              <!-- CART TABLE-->
              <div class="table-responsive mb-4">
                <table class="table text-nowrap">
                  <thead class="bg-light">
                    <tr>
                      <th class="border-0 p-3" scope="col"> <strong class="text-sm text-uppercase">Product</strong></th>
                      <th class="border-0 p-3" scope="col"> <strong class="text-sm text-uppercase">Price</strong></th>
                      <th class="border-0 p-3" scope="col"> <strong class="text-sm text-uppercase">Quantity</strong></th>
                      <th class="border-0 p-3" scope="col"> <strong class="text-sm text-uppercase">Total</strong></th>
                      <th class="border-0 p-3" scope="col"> <strong class="text-sm text-uppercase"></strong></th>
                    </tr>
                  </thead>
                  <tbody class="border-0">
                  <?php
              $resCart = mysqli_query($conn, "SELECT * FROM `cart` WHERE `user_id`='" . $_SESSION['ID'] . "' ORDER BY `id`");
              if (mysqli_num_rows($resCart) > 0) {
                while ($rowCart = mysqli_fetch_assoc($resCart)) {
                  $cartTotal = $cartTotal + ($rowCart["qty"] * getTitle($conn, "products","price",$rowCart["product_id"]));

              ?>
                    <tr>
                      <th class="ps-0 py-3 border-light" scope="row">
                        <div class="d-flex align-items-center"><a class="reset-anchor d-block animsition-link" href="detail?pid=<?php echo $rowCart["id"] ?>"><img src="./assets/img/products/<?php echo getTitle($conn, "products","image",$rowCart["product_id"]) ?>" alt="..." width="70"/></a>
                          <div class="ms-3"><strong class="h6"><a class="reset-anchor animsition-link" href="detail?pid=<?php echo $rowCart["id"] ?>"><?php echo getTitle($conn, "products","title",$rowCart["product_id"]) ?></a></strong></div>
                        </div>
                      </th>
                      <td class="p-3 align-middle border-light">
                        <p class="mb-0 small">Rs<?php echo getTitle($conn, "products","price",$rowCart["product_id"]) ?></p>
                      </td>
                      <td class="p-3 align-middle border-light">
                      <form>
                        <div class="border d-flex align-items-center justify-content-between px-3"><span class="small text-uppercase text-gray headings-font-family">Quantity</span>

                          <div class="quantity">
                            <button class="dec-btn p-0" type="button"><i class="fas fa-caret-left"></i></button>

                            <input class="form-control form-control-sm border-0 shadow-0 p-0" name="qty" type="text" value="<?php echo $rowCart["qty"]?>"/>


                            <button class="inc-btn p-0" type="button"><i class="fas fa-caret-right"></i></button>

                            <input name="pid" type="hidden" value="<?php echo $rowCart["product_id"]?>"/>

                            <input name="action" type="hidden" value="cart"/>

                            <input name="type" type="hidden" value="update"/>

                            <input name="uid" type="hidden" value="<?php echo $_SESSION["ID"]?>"/>


                          </div>
                        </div>
                        <button class="btn btn-primary w-100">Update Cart</button>
                          </form>
                      </td>
                      <td class="p-3 align-middle border-light">
                        <p class="mb-0 small">Rs<?php echo $rowCart["qty"] * getTitle($conn, "products","price",$rowCart["product_id"])?></p>
                      </td>
                      <td class="p-3 align-middle border-light"><a class="reset-anchor" href="?action=cart&type=delete&pid=<?php echo $rowCart["product_id"]?>&uid=<?php echo $_SESSION["ID"]?>"><i class="fas fa-trash-alt small text-muted"></i></a></td>
                    </tr>
                    <?php
                }
              } else {
                echo '<tr><td colspan="5">No Data Found.</td></tr>';
              }

              ?>
                  </tbody>
                </table>
              </div>
              <!-- CART NAV-->
              <div class="bg-light px-4 py-3">
                <div class="row align-items-center text-center">
                  <div class="col-md-6 mb-3 mb-md-0 text-md-start"><a class="btn btn-link p-0 text-dark btn-sm" href="shop"><i class="fas fa-long-arrow-alt-left me-2"> </i>Continue shopping</a></div>
                  <div class="col-md-6 text-md-end"><a class="btn btn-outline-dark btn-sm" href="checkout">Proceed to checkout<i class="fas fa-long-arrow-alt-right ms-2"></i></a></div>
                </div>
              </div>
            </div>
            <!-- ORDER TOTAL-->
            <div class="col-lg-4">
              <div class="card border-0 rounded-0 p-lg-4 bg-light">
                <div class="card-body">
                  <h5 class="text-uppercase mb-4">Cart total</h5>
                  <ul class="list-unstyled mb-0">
                    <li class="d-flex align-items-center justify-content-between"><strong class="text-uppercase small font-weight-bold">Subtotal</strong><span class="text-muted small">Rs<?php echo $cartTotal;?></span></li>
                    <li class="border-bottom my-2"></li>
                    <li class="d-flex align-items-center justify-content-between mb-4"><strong class="text-uppercase small font-weight-bold">Total</strong><span>Rs<?php echo $cartTotal;?></span></li>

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
