<?php
require_once("./components/top.php");
if(isset($_GET["s"]) && $_GET["s"]!=""){
  $search = getSaveValue($conn, $_GET["s"]);

  $resProducts = mysqli_query($conn, "SELECT * FROM `products`  WHERE `title` LIKE '%$search%' OR `short_description` LIKE '%$search%' OR `long_description`LIKE '%$search%' OR `price` LIKE '%$search%'  ORDER BY `id` DESC");

}else{
  $resProducts = mysqli_query($conn, "SELECT * FROM `products` WHERE `status`='1' ORDER BY `id` DESC");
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
        <div class="container p-0">
        <div class="col-12 mb-5 mb-lg-0">

<div class="row">
  <?php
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
  }else{
    echo '<div class="alert alert-success" role="alert">
    <h4 class="alert-heading">Well done!</h4>
    <p>Aww yeah, you successfully read this important alert message. This example text is going to run a bit longer so that you can see how spacing within an alert works with this kind of content.</p>
    <hr>
    <p class="mb-0">Whenever you need to, be sure to use margin utilities to keep things nice and tidy.</p>
  </div>';
  }

  ?>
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