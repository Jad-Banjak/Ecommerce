<div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-light" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav mt-5">
                            
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>" href="index.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>

                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='categories.php'?'active':'' ?>" href="categories.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Categories
                            </a>

                             <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='products.php'?'active':'' ?>" href="products.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Products
                            </a>

                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='deals.php'?'active':'' ?>" href="deals.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Deals
                            </a>

                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='bundles.php'?'active':'' ?>" href="bundles.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Bundles
                            </a>

                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='bundleitems.php'?'active':'' ?>" href="bundleitems.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Bundle Items
                            </a>

                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='coupons.php'?'active':'' ?>" href="coupons.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Coupons
                            </a>

                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='contacts.php'?'active':'' ?>" href="contacts.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Contacts
                            </a>

                            <?php if(isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin') { ?>
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='users.php'?'active':'' ?>" href="users.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Users
                            </a>
                            <?php } ?>

                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='orders.php'?'active':'' ?>" href="orders.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Orders
                            </a>
                           
                           
                     
                
                           
                        
                        </div>
                    </div>
                </nav>
            </div>