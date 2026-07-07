<?php
require_once("./components/top.php");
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
        <div class="container p-0">
          <div class="row">
            <!-- SHOP SIDEBAR-->
            <div class="col-lg-3 order-2 order-lg-1">
              <h5 class="text-uppercase mb-4">Categories</h5>
              <div class="py-2 px-4 bg-dark text-white mb-3"><strong class="small text-uppercase fw-bold">Fashion &amp; Acc</strong></div>
              <ul class="list-unstyled small text-muted ps-lg-4 font-weight-normal">
                <li class="mb-2"><a class="reset-anchor" href="#!">Women's T-Shirts</a></li>
                <li class="mb-2"><a class="reset-anchor" href="#!">Men's T-Shirts</a></li>
                <li class="mb-2"><a class="reset-anchor" href="#!">Dresses</a></li>
                <li class="mb-2"><a class="reset-anchor" href="#!">Novelty socks</a></li>
                <li class="mb-2"><a class="reset-anchor" href="#!">Women's sunglasses</a></li>
                <li class="mb-2"><a class="reset-anchor" href="#!">Men's sunglasses</a></li>
              </ul>
              <div class="py-2 px-4 bg-light mb-3"><strong class="small text-uppercase fw-bold">Health &amp; Beauty</strong></div>
              <ul class="list-unstyled small text-muted ps-lg-4 font-weight-normal">
                <li class="mb-2"><a class="reset-anchor" href="#!">Shavers</a></li>
                <li class="mb-2"><a class="reset-anchor" href="#!">bags</a></li>
                <li class="mb-2"><a class="reset-anchor" href="#!">Cosmetic</a></li>
                <li class="mb-2"><a class="reset-anchor" href="#!">Nail Art</a></li>
                <li class="mb-2"><a class="reset-anchor" href="#!">Skin Masks &amp; Peels</a></li>
                <li class="mb-2"><a class="reset-anchor" href="#!">Korean cosmetics</a></li>
              </ul>
              <div class="py-2 px-4 bg-light mb-3"><strong class="small text-uppercase fw-bold">Electronics</strong></div>
              <ul class="list-unstyled small text-muted ps-lg-4 font-weight-normal mb-5">
                <li class="mb-2"><a class="reset-anchor" href="#!">Electronics</a></li>
                <li class="mb-2"><a class="reset-anchor" href="#!">USB Flash drives</a></li>
                <li class="mb-2"><a class="reset-anchor" href="#!">Headphones</a></li>
                <li class="mb-2"><a class="reset-anchor" href="#!">Portable speakers</a></li>
                <li class="mb-2"><a class="reset-anchor" href="#!">Cell Phone bluetooth headsets</a></li>
                <li class="mb-2"><a class="reset-anchor" href="#!">Keyboards</a></li>
              </ul>


            </div>
            <!-- SHOP LISTING-->
            <div class="col-lg-9 order-1 order-lg-2 mb-5 mb-lg-0">

              <div class="row">
                <?php
                $resProducts = mysqli_query($conn, "SELECT * FROM `products` WHERE `status`='1' ORDER BY `id` DESC");
                if (mysqli_num_rows($resProducts) > 0) {
                  while ($rowProducts = mysqli_fetch_assoc($resProducts)) {
                ?>
                    <!-- PRODUCT-->
                    <div class="col-lg-4 col-sm-6">
                      <div class="product text-center">
                        <div class="position-relative mb-3">
                          <div class="badge text-white bg-"></div><a class="d-block" href="detail?pid=<?php echo $rowProducts["id"] ?>"><img class="img-fluid w-100" src="./assets/img/products/<?php echo $rowProducts["image"] ?>" alt="..."></a>
                          <div class="product-overlay">
                            <ul class="mb-0 list-inline">
                              <li class="list-inline-item m-0 p-0"><a class="btn btn-sm btn-outline-dark" href="
                      <?php if (isset($_SESSION['ID'])) {
                        echo '?action=wishlist&type=add&pid=' . $rowProducts['id'] . '&uid=' . $_SESSION['ID'] . '"';
                      } else {
                        echo "account";
                      } ?>">
                                  <i class="far fa-heart"></i></a></li>
                              <li class="list-inline-item m-0 p-0"><a class="btn btn-sm btn-dark" href="
                      <?php if (isset($_SESSION['ID'])) {
                        echo '?action=cart&type=add&pid=' . $rowProducts['id'] . '&uid=' . $_SESSION['ID'] . '"';
                      } else {
                        echo "account";
                      } ?>">Add to cart</a></li>
                              <li class="list-inline-item me-0"><a class="btn btn-sm btn-outline-dark" href="detail?pid=<?php echo $rowProducts["id"] ?>"><i class="fas fa-expand"></i></a></li>
                            </ul>
                          </div>
                        </div>
                        <h6> <a class="reset-anchor" href="detail?pid=<?php echo $rowProducts["id"] ?>"><?php echo $rowProducts["title"] ?></a></h6>
                        <p class="small text-muted">Rs:<?php echo $rowProducts["price"]; ?></p>
                      </div>
                    </div>
                <?php
                  }
                }

                ?>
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