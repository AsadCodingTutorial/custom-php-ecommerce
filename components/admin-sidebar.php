<div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Core</div>

                            <a class="nav-link <?php if($pageName == "dashboard"){echo "active-admin-menus";}else{"";}?>" href="dashboard">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <a class="nav-link <?php if($pageName == "orders"){echo "active-admin-menus";}else{"";}?>" href="orders">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Orders
                            </a>
                            <a class="nav-link <?php if($pageName == "categories" || $pageName == "manage-categories"){echo "active-admin-menus";}else{"";}?>" href="categories">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Categories
                            </a>
                            <a class="nav-link <?php if($pageName == "products" || $pageName == "manage-products"){echo "active-admin-menus";}else{"";}?>" href="products">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Products
                            </a>
                            <a class="nav-link <?php if($pageName == "reviews" || $pageName == "manage-reviews"){echo "active-admin-menus";}else{"";}?>" href="reviews">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Reviews
                            </a>
                            <div class="sb-sidenav-menu-heading">Extra</div>
                            <a class="nav-link <?php if($pageName == "sliders" || $pageName == "manage-sliders"){echo "active-admin-menus";}else{"";}?>" href="sliders">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Sliders
                            </a>
                            <a class="nav-link <?php if($pageName == "users" || $pageName == "manage-users"){echo "active-admin-menus";}else{"";}?>" href="users">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Users
                            </a>
                            <?php
                            if($_SESSION["ROLE"]==1){
                            ?>
                            <a class="nav-link <?php if($pageName == "profile" || $pageName == "manage-profile"){echo "active-admin-menus";}else{"";}?>" href="profile">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Profile
                            </a>
                            <?php }?>
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        <?php
                        if($_SESSION["ROLE"]==1){
                            echo "Admin";
                        }else{
                            echo "Editor";
                        }
                        ?>/<?php echo ucwords($_SESSION["NAME"])?>
                    </div>
                </nav>
            </div>
