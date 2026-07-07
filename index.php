<?php
require_once("./components/top.php");
if(isset($_SESSION["msg"])){
  echo $_SESSION["msg"];
  unset($_SESSION["msg"]);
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

    <!-- HERO SECTION-->
    <div class="container">
      <div id="carouselExampleCaptions" class="carousel slide">
        <div class="carousel-inner">
          <?php
          $sr = 1;
          $resSliders = mysqli_query($conn, "SELECT * FROM `sliders` WHERE `status`='1' ORDER BY `id` DESC");
          if (mysqli_num_rows($resSliders) > 0) {
            while ($rowSliders = mysqli_fetch_assoc($resSliders)) {
          ?>
              <div class="carousel-item <?php if ($sr == 1) {
                                          echo "active";
                                        } else {
                                          echo "";
                                        } ?>">
                <img src="./assets/img/sliders/<?php echo $rowSliders['image']; ?>" class="d-block w-100" alt="...">
                <div class="carousel-caption d-none d-md-block">
                  <h5><?php echo ucwords($rowSliders['tagline']); ?></h5>
                  <p>
                    <a class="btn btn-lg btn-primary text-capitalize" href="<?php echo $rowSliders['btn_link']; ?>"><?php echo ucwords($rowSliders['btn_title']); ?></a>
                  </p>
                </div>
              </div>
          <?php
              $sr++;
            }
          } else {
            echo '<a class="dropdown-item border-0 transition-link" href="#">No Data Found.</a>';
          }

          ?>

        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>

      <!-- <section class="hero pb-3 bg-cover bg-center d-flex align-items-center" style="background: url(img/hero-banner-alt.jpg)">
          <div class="container py-5">
            <div class="row px-4 px-lg-5">
              <div class="col-lg-6">
                <p class="text-muted small text-uppercase mb-2">New Inspiration 2020</p>
                <h1 class="h2 text-uppercase mb-3">20% off on new season</h1><a class="btn btn-dark" href="shop">Browse collections</a>
              </div>
            </div>
          </div>
        </section> -->

      <!-- CATEGORIES SECTION-->
      <section class="pt-5">
        <header class="text-center">
          <p class="small text-muted small text-uppercase mb-1">Carefully created collections</p>
          <h2 class="h5 text-uppercase mb-4">Browse our categories</h2>
        </header>
        <div class="row">
          <?php
          $resCategories = mysqli_query($conn, "SELECT * FROM `categories` WHERE `status`='1' ORDER BY `id` DESC LIMIT 8");
          if (mysqli_num_rows($resCategories) > 0) {
            while ($rowCategories = mysqli_fetch_assoc($resCategories)) {
          ?>
              <div class="col-md-3 mb-3">
                <a class="category-item" href="categories?id=<?php echo $rowCategories['id'] ?>">
                  <img class="img-fluid" src="assets/img/categories/<?php echo $rowCategories['image'] ?>" alt="" /><strong class="category-item-title"><?php echo ucwords($rowCategories['title']); ?></strong></a>
              </div>

          <?php
            }
          }

          ?>
        </div>
      </section>
      <!-- TRENDING PRODUCTS-->
      <section class="py-5">
        <header>
          <p class="small text-muted small text-uppercase mb-1">Made the hard way</p>
          <h2 class="h5 text-uppercase mb-4">Top trending products</h2>
        </header>
        <div class="row">
          <?php
          $resProducts = mysqli_query($conn, "SELECT * FROM `products` WHERE `status`='1' ORDER BY `id` DESC");
          if (mysqli_num_rows($resProducts) > 0) {
            while ($rowProducts = mysqli_fetch_assoc($resProducts)) {
          ?>
              <!-- PRODUCT-->
              <div class="col-xl-3 col-lg-4 col-sm-6">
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
      </section>
      <!-- SERVICES-->
      <section class="py-5 bg-light">
        <div class="container">
          <div class="row text-center gy-3">
            <div class="col-lg-4">
              <div class="d-inline-block">
                <div class="d-flex align-items-end">
                  <svg class="svg-icon svg-icon-big svg-icon-light">
                    <use xlink:href="#delivery-time-1"> </use>
                  </svg>
                  <div class="text-start ms-3">
                    <h6 class="text-uppercase mb-1">Free shipping</h6>
                    <p class="text-sm mb-0 text-muted">Free shipping worldwide</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="d-inline-block">
                <div class="d-flex align-items-end">
                  <svg class="svg-icon svg-icon-big svg-icon-light">
                    <use xlink:href="#helpline-24h-1"> </use>
                  </svg>
                  <div class="text-start ms-3">
                    <h6 class="text-uppercase mb-1">24 x 7 service</h6>
                    <p class="text-sm mb-0 text-muted">Free shipping worldwide</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="d-inline-block">
                <div class="d-flex align-items-end">
                  <svg class="svg-icon svg-icon-big svg-icon-light">
                    <use xlink:href="#label-tag-1"> </use>
                  </svg>
                  <div class="text-start ms-3">
                    <h6 class="text-uppercase mb-1">Festivaloffers</h6>
                    <p class="text-sm mb-0 text-muted">Free shipping worldwide</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- NEWSLETTER-->
      <section class="py-5">
        <div class="container p-0">
          <div class="row gy-3">
            <div class="col-lg-6">
              <h5 class="text-uppercase">Let's be friends!</h5>
              <p class="text-sm text-muted mb-0">Nisi nisi tempor consequat laboris nisi.</p>
            </div>
            <div class="col-lg-6">
              <form action="#">
                <div class="input-group">
                  <input class="form-control form-control-lg" type="email" placeholder="Enter your email address" aria-describedby="button-addon2">
                  <button class="btn btn-dark" id="button-addon2" type="submit">Subscribe</button>
                </div>
              </form>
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