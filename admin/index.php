<?php
require_once("../components/admin-top.php");
if(isset($_SESSION["ID"])){
    header("location:dashboard");
}
if(isset($_POST["btn_login"])){
    $email = getSaveValue($conn, $_POST["email"]);
    $password = getSaveValue($conn, $_POST["password"]);
    $res = mysqli_query($conn, "SELECT * FROM `admins` WHERE `email`='$email'");
    if(mysqli_num_rows($res) > 0){
        $row = mysqli_fetch_array($res);

      if(password_verify($password, $row["password"])){
        if($row["status"]!=1){
            $msg = '<div class="alert alert-warning alert-dismissible fade show my-3" role="alert">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <strong>Warning!</strong>  Your Account is Blocked By Admin.
        </div>';
        }else{
            $_SESSION["ID"] = $row["id"];
            $_SESSION["NAME"] = $row["name"];
            $_SESSION["EMAIL"] = $row["email"];
            $_SESSION["PASSWORD"] = $row["password"];
            $_SESSION["ROLE"] = $row["role"];
            $_SESSION["STATUS"] = $row["status"];
            header("location:dashboard");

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
?>

<body class="bg-primary">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-5">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4">Login</h3>
                                </div>
                                <div class="card-body">
                                    <form action="" method="post" enctype="multipart/form-data">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="inputEmail" type="email" placeholder="name@example.com" name="email"/>
                                            <label for="inputEmail">Email address</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="inputPassword" type="password" placeholder="Password" name="password"/>
                                            <label for="inputPassword">Password</label>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                            <button class="btn btn-primary" name="btn_login">Login</button>
                                        </div>
                                        <?php echo $msg;?>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        <div id="layoutAuthentication_footer">
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; Your Website 2023</div>
                        <div>
                            <a href="#">Privacy Policy</a>
                            &middot;
                            <a href="#">Terms &amp; Conditions</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>

    </div>

    <?php
    require_once("../components/admin-footer.php");
    ?>