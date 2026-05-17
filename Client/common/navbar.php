<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$cartCount = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += isset($item['quantity']) ? (int)$item['quantity'] : 0;
    }
}
?>
<nav class="navbar navbar-expand-lg client-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Digital Hub</a>
        <button class="navbar-toggler border-0 bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#clientNav" aria-controls="clientNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="clientNav">
            <ul class="navbar-nav client-main-nav me-lg-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Shop</a>
                    <ul class="dropdown-menu">
                        <?php if (!empty($clientCategories)) { ?>
                            <?php foreach ($clientCategories as $cat) { ?>
                                <li><a class="dropdown-item" href="shop.php?category_id=<?php echo (int)$cat['CategoryID']; ?>"><?php echo htmlspecialchars($cat['Name']); ?></a></li>
                            <?php } ?>
                        <?php } ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item fw-semibold" href="shop.php">All Products</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="index.php#offers-section">Offers</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#bundles-section">Bundles</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#about-section">About Us</a></li>
            </ul>

            <ul class="navbar-nav client-actions-nav align-items-lg-center gap-lg-2">
                <?php if (isset($_SESSION['user_id'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-1" href="cart.php">
                            <i class="fas fa-shopping-cart"></i>
                            <span id="cart-count" class="badge bg-light text-primary"><?php echo $cartCount; ?></span>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link profile-icon-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Profile">
                            <i class="fas fa-user-circle"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header"><?php echo htmlspecialchars(isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'My Account'); ?></h6></li>
                            <li><a class="dropdown-item" href="profile.php"><i class="fas fa-id-badge me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="cart.php"><i class="fas fa-shopping-cart me-2"></i>My Cart</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                <?php } else { ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="signup.php">Sign Up</a></li>
                <?php } ?>
            </ul>
        </div>
    </div>
</nav>
