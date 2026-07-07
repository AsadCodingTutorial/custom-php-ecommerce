<header class="header bg-white">
  <div class="container px-lg-3">
    <nav class="navbar navbar-expand-lg navbar-light py-3 px-lg-0"><a class="navbar-brand" href="index"><span class="fw-bold text-uppercase text-dark">General Store</span></a>
      <button class="navbar-toggler navbar-toggler-end" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <!-- Link--><a class="nav-link <?php echo ($pageName == "index") ? "active" : "" ?>" href="index">Home</a>
          </li>
          <li class="nav-item">
            <!-- Link--><a class="nav-link <?php echo ($pageName == "shop") ? "active" : "" ?>" href="shop">Shop</a>
          </li>

          <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" id="pagesDropdown" href="categories" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Categories</a>
            <div class="dropdown-menu mt-3 shadow-sm" aria-labelledby="pagesDropdown">
              <?php
              $resCategories = mysqli_query($conn, "SELECT * FROM `categories` WHERE `status`='1' ORDER BY `title`");
              if (mysqli_num_rows($resCategories) > 0) {
                while ($rowCategories = mysqli_fetch_assoc($resCategories)) {
              ?>
                  <a class="dropdown-item border-0 transition-link" href="categories?id=<?php echo $rowCategories['id'] ?>"><?php echo ucwords($rowCategories['title']); ?></a>

              <?php
                }
              } else {
                echo '<a class="dropdown-item border-0 transition-link" href="#">No Data Found.</a>';
              }

              ?>


            </div>
          </li>
          <li class="nav-item">
            <!-- Link--><a class="nav-link <?php echo ($pageName == "contact-us") ? "active" : "" ?>" href="contact-us">Contact Us</a>
          </li>
        </ul>
        <ul class="navbar-nav ms-auto">
        <a class="nav-link btn-search" href="#"> <i class="fas fa-search me-1"></i></a>
              <li class="nav-item">
            <?php
            if (isset($_SESSION["ID"])) {
            ?>
              <a class="nav-link" href="cart"> <i class="fas fa-cart-arrow-down text-primary me-1"></i><small class="text-gray fw-normal"> (<?php echo getCount($conn, "cart", $_SESSION["ID"], "") ?>)</small></a>
            <?php
            } else {
            ?>
              <a class="nav-link" href="account"> <i class="far fa-cart-arrow-down me-1"></i><small class="text-gray fw-normal"> (0)</small></a>
            <?php
            }

            ?>
          </li>
          <li class="nav-item">
            <?php
            if (isset($_SESSION["ID"])) {
            ?>
              <a class="nav-link" href="wishlist"> <i class="fas fa-heart text-danger me-1"></i><small class="text-gray fw-normal"> (<?php echo getCount($conn, "wishlist", $_SESSION["ID"], "") ?>)</small></a>
            <?php
            } else {
            ?>
              <a class="nav-link" href="account"> <i class="far fa-heart me-1"></i><small class="text-gray fw-normal"> (0)</small></a>
            <?php
            }

            ?>
          </li>
          <?php
          if (isset($_SESSION["ID"])) {
            echo '<li class="nav-item"><a class="nav-link" href="orders"> <i class="fas fa-user me-1 text-gray fw-normal"></i>orders</a></li>';
          } else {
            echo '<li class="nav-item"><a class="nav-link" href="account"> <i class="fas fa-user me-1 text-gray fw-normal"></i>Account</a></li>';
          }

          ?>
        </ul>
      </div>
    </nav>
  </div>
</header>