<?php
require_once ("../components/admin-top.php");

require_once ("../components/getData.php");

?>

<body class="sb-nav-fixed">

    <?php
    require_once ("../components/admin-navbar.php");
    ?>

    <div id="layoutSidenav">
        <?php
        require_once ("../components/admin-sidebar.php");
        ?>


        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">
                        <?php echo $fullPageName; ?>
                    </h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index">Dashboard</a></li>
                        <li class="breadcrumb-item active">
                            <?php echo $fullPageName; ?>
                        </li>
                    </ol>

                    <div class="card mb-4">
                        <div class="card-header text-end">

                            <a href="manage-categories" class="btn btn-sm btn-primary"><i class="fas fa-plus me-1"></i>
                                Add
                                <?php echo $fullPageName; ?>
                            </a>
                        </div>
                        <div class="card-body">
                            <table id="datatablesSimple"
                                class="table table-hover table-striped text-capitalize text-center">
                                <thead class="text-uppercase text-center">
                                    <tr>
                                        <th>#Sr No.</th>
                                        <th>Id</th>
                                        <th>Title</th>
                                        <th>Image</th>
                                        <th>status</th>
                                        <th>created at</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    if (mysqli_num_rows($res) > 0) {
                                        $sr = 1;
                                        while ($row = mysqli_fetch_array($res)) {
                                            ?>
                                            <tr>
                                                <td>
                                                    <?php echo $sr ?>
                                                </td>
                                                <td>
                                                    <?php echo $row["id"] ?>
                                                </td>
                                                <td>
                                                    <?php echo $row["title"] ?>
                                                </td>
                                                <td>
                                                    <a href="../assets/img/categories/<?php if (!empty($row["image"])) {
                                                        echo $row["image"];
                                                    } else {
                                                        echo "dummy.jpg";
                                                    } ?>"
                                                        target="_blank">
                                                        <img src="../assets/img/categories/<?php if (!empty($row["image"])) {
                                                            echo $row["image"];
                                                        } else {
                                                            echo "dummy.jpg";
                                                        } ?>"
                                                            class="img-icon">
                                                    </a>
                                                </td>
                                                <td>
                                                    <?php
                                                    if ($row["status"] == 1) {
                                                        echo '<a href="?action=deactivated&id=' . $row["id"] . '" class="btn btn-sm btn-success">Active</a>';
                                                    } else {
                                                        echo '<a href="?action=active&id=' . $row["id"] . '" class="btn btn-sm btn-warning">Deactivated</a>';
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php echo date("D d-M-y", strtotime($row["created_at"])) ?>
                                                </td>
                                                <td>
                                                    <a href="manage-categories?id=<?php echo $row["id"] ?>"
                                                        class="btn btn-sm btn-primary"><span class="fas fa-pen"></span></a>

                                                    <a href="?action=delete&id=<?php echo $row["id"] ?>"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Are You Sure');"><span
                                                            class="fas fa-trash"></span></a>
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
    require_once ("../components/admin-footer.php");
    ?>