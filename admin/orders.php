<?php
require_once("../components/admin-top.php");

require_once("../components/getData.php");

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
                        <div class="card-header text-end">
                        </div>
                        <div class="card-body table-responsive">
                            <table id="datatablesSimple"
                                class="table table-hover table-striped text-capitalize text-center">
                                <thead class="text-uppercase text-center">
                                    <tr>
                                        <th>#Sr No.</th>
                                        <th>Id</th>
                                        <th>created at</th>
                                        <th>Order Status</th>
                                        <th>payment Method</th>
                                        <th>payment status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    if (mysqli_num_rows($res) > 0) {
                                        $sr =  1;
                                        while ($row = mysqli_fetch_array($res)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $sr ?></td>
                                        <td><?php echo $row["id"] ?></td>
                                        <td><?php echo date("D d-M-y", strtotime($row["created_at"])) ?></td>
                                        <td><?php echo getTitle($conn, "orders_status",'title',$row["order_status_id"]) ?></td>
                                        <td>
                                            <?php
                                                    if ($row["payment_method"] == "cod") {
                                                        echo 'COD';
                                                    } else {
                                                        echo 'EasyPaisa';
                                                    }
                                                    ?>

                                        </td>
                                        <td>
                                            <?php
                                                    if ($row["payment_status"] == 1) {
                                                        echo 'Success';
                                                    } else {
                                                        echo 'Pending';
                                                    }
                                                    ?>

                                        </td>


                                        <td>
                                            <a href="manage-orders?id=<?php echo $row["id"] ?>"
                                                class="btn btn-sm btn-primary"><span class="fas fa-file-alt"></span></a>

                                        </td>

                                    </tr>
                                    <?php
                                            $sr++;
                                        }
                                    }
                                    ?>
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