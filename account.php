<?php
require_once("./components/top.php");
if (isset($_POST["btn_register"])) {
  $name = getSaveValue($conn, $_POST["name"]);
  $email = getSaveValue($conn, $_POST["email"]);
  $password = getSaveValue($conn, $_POST["password"]);
  $rePassword = getSaveValue($conn, $_POST["repassword"]);
  if (empty($password) && empty($rePassword) && empty($email)) {
    $msg = '<div class="alert alert-warning alert-dismissible fade show msg" role="alert">
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    <strong>Warning!</strong> Please Fill out all fields.
</div>';
  } else {
    $resCheckRecordExist = mysqli_query($conn, "SELECT * FROM `users` WHERE `email`='$email' ");
    if (mysqli_num_rows($resCheckRecordExist) > 0) {
      $msg = '<div class="alert alert-warning alert-dismissible fade show msg" role="alert">
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      <strong>Warning!</strong> Record Already Exist.
  </div>';
    } else {
      if ($password == $rePassword) {
        $password = password_hash($password, PASSWORD_DEFAULT);

        $res = mysqli_query($conn, "INSERT INTO `users` (`name`,`email`,`password`) VALUES ('$name','$email','$password')");
        if ($res) {
          $msg = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      <strong>Success!</strong>  Record Created Successfully. please Login
  </div>';
        } else {
          $msg = '<div class="alert alert-warning alert-dismissible fade show msg" role="alert">
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      <strong>Error!</strong> Account Not Created </div>';
        }
      } else {
        $msg = '<div class="alert alert-warning alert-dismissible fade show msg" role="alert">
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    <strong>Warning!</strong> Password Not Matched.
</div>';
      }
    }
  }
}
// d($_SESSION);
if(isset($_SESSION["ID"])){
  header("location:index");
}
if(isset($_POST["btn_login"])){
  $email = getSaveValue($conn, $_POST["email"]);
  $password = getSaveValue($conn, $_POST["password"]);
  $res = mysqli_query($conn, "SELECT * FROM `users` WHERE `email`='$email'");
  if(mysqli_num_rows($res) > 0){
      $row = mysqli_fetch_array($res);

    if(password_verify($password, $row["password"])){
      if($row["status"]!=1){
          $msg = '<div class="alert alert-warning alert-dismissible fade show my-3" role="alert">
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          <strong>Warning!</strong>  Your Account is Blocked By Admin.
      </div>';
      }else{
        // $_SESSION["USER_LOGIN"][] = true;
        //   $_SESSION["USER_LOGIN"]["ID"] = $row["id"];
        //   $_SESSION["USER_LOGIN"]["NAME"] = $row["name"];
        //   $_SESSION["USER_LOGIN"]["EMAIL"] = $row["email"];
        //   $_SESSION["USER_LOGIN"]["PASSWORD"] = $row["password"];
        $_SESSION["ID"] = $row["id"];
        $_SESSION["NAME"] = $row["name"];
        $_SESSION["EMAIL"] = $row["email"];
        $_SESSION["PASSWORD"] = $row["password"];
          header("location:index");

      }
    }else{
      $msg = '<div class="alert alert-warning alert-dismissible fade show my-3" role="alert">
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      <strong>Warning!</strong>  Wrong Login Credientials.
  </div>';
    }

  }else{
      $msg = '<div class="alert alert-warning alert-dismissible fade show my-3" role="alert">
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      <strong>Warning!</strong>  Wrong Login Credientials.
  </div>';
  }
}



echo $msg;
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
        <div class="row justify-content-between">
          <div class="col-lg-6">

            <div class="card border-0 rounded-0 p-lg-4 bg-light">

              <div class="card-body">
                <form action="" method="post">
                  <div class="row gy-3">
                    <div class="col-lg-12">
                      <label class="form-label text-sm text-uppercase" for="email">Email address </label>
                      <input class="form-control form-control-lg" type="email" id="email" required placeholder="e.g. Jason@example.com" name="email">
                    </div>
                    <div class="col-lg-12">
                      <label class="form-label text-sm text-uppercase" for="email">Password </label>
                      <input class="form-control form-control-lg" type="password" id="password" required placeholder="e.g. Password@123" required name="password">
                    </div>

                    <div class="col-lg-12 form-group">
                      <button class="btn btn-dark" type="submit" name="btn_login">Login</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="card border-0 rounded-0 p-lg-4 bg-light">
              <h3 class="my-3">Register</h3>
              <div class="card-body">
                <form action="" method="post">
                  <div class="row gy-3">
                    <div class="col-lg-12">
                      <label class="form-label text-sm text-uppercase" for="name">Full Name </label>
                      <input class="form-control form-control-lg" type="text" id="name" required placeholder="e.g. Jason@example.com" name="name">
                    </div>
                    <div class="col-lg-12">
                      <label class="form-label text-sm text-uppercase" for="email">Email address </label>
                      <input class="form-control form-control-lg" type="email" id="email" required placeholder="e.g. Jason@example.com" name="email">
                    </div>
                    <div class="col-lg-12">
                      <label class="form-label text-sm text-uppercase" for="password">Password </label>
                      <input class="form-control form-control-lg" type="password" id="password" required placeholder="e.g. Password@123" required name="password">
                    </div>
                    <div class="col-lg-12">
                      <label class="form-label text-sm text-uppercase" for="password">Re-Password </label>
                      <input class="form-control form-control-lg" type="password" id="repassword" required placeholder="e.g. Password@123" required name="repassword">
                    </div>

                    <div class="col-lg-12 form-group">
                      <button class="btn btn-dark" type="submit" name="btn_register">Register</button>
                    </div>
                  </div>
                </form>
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