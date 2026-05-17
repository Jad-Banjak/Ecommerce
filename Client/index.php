<?php
require_once('common/bootstrap_client.php');

try {
    $clientCategories = $client->getCategories();
    $offerProducts = $client->getActiveDeals();
    $activeBundles = $client->getActiveBundles();
    $contactInfo = $client->getLatestContact();
} catch (Exception $e) {
    if (class_exists('DAL') && DAL::isConnectionException($e)) {
        $dbErrorMessage = $e->getMessage();
        include 'common/db_error.php';
        exit;
    }
    throw $e;
}

$pageTitle = 'Home - Digital Hub';
?>
<?php include('common/head.php'); ?>
<body>
<?php include('common/navbar.php'); ?>

<main class="container py-4">
    <section class="home-hero-wrap mb-5">
        <?php if (!empty($clientCategories)) { ?>
            <div id="categoriesCarousel" class="carousel slide home-hero-carousel" data-bs-ride="carousel">
                <div class="carousel-indicators hero-indicators">
                    <?php foreach ($clientCategories as $index => $cat) { ?>
                        <button type="button" data-bs-target="#categoriesCarousel" data-bs-slide-to="<?php echo $index; ?>" class="<?php echo $index === 0 ? 'active' : ''; ?>" aria-current="<?php echo $index === 0 ? 'true' : 'false'; ?>"></button>
                    <?php } ?>
                </div>
                <div class="carousel-inner">
                    <?php foreach ($clientCategories as $index => $cat) { ?>
                        <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                            <div class="home-hero-card">
                                <a href="shop.php?category_id=<?php echo (int)$cat['CategoryID']; ?>" class="home-hero-image-wrap">
                                    <img src="<?php echo !empty($cat['ImageName']) ? '../Admin/assets/img/' . htmlspecialchars($cat['ImageName']) : 'https://via.placeholder.com/1000x700/eaf5ff/2e4f73?text=' . urlencode($cat['Name']); ?>" class="home-hero-image" alt="<?php echo htmlspecialchars($cat['Name']); ?>">
                                    <span class="home-hero-category-name"><?php echo htmlspecialchars($cat['Name']); ?></span>
                                </a>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        <?php } else { ?>
            <div class="alert alert-info mb-0">No categories found.</div>
        <?php } ?>
    </section>

    <section class="mb-5" id="offers-section">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="section-title mb-0">Best Offers</h2>
            <a href="offers.php" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <?php if (!empty($offerProducts)) { ?>
            <?php $offerSlides = array_chunk($offerProducts, 4); ?>
            <div id="offersCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4500">
                <div class="carousel-inner">
                    <?php foreach ($offerSlides as $slideIndex => $offerSlide) { ?>
                        <div class="carousel-item <?php echo $slideIndex === 0 ? 'active' : ''; ?>">
                            <div class="row g-3">
                                <?php foreach ($offerSlide as $offer) { ?>
                                    <div class="col-sm-6 col-lg-4 col-xl-3">
                                        <div class="card card-modern h-100 home-offer-card">
                                            <div class="home-offer-media">
                                                <img class="card-img-top home-offer-img" src="<?php echo !empty($offer['ImageName']) ? '../Admin/assets/img/' . htmlspecialchars($offer['ImageName']) : 'https://via.placeholder.com/500x320/eaf5ff/2e4f73?text=Offer'; ?>" alt="<?php echo htmlspecialchars($offer['ProductName']); ?>">
                                                <span class="home-offer-sale-badge">SALE</span>
                                                <?php if (isset($_SESSION['user_id'])): ?>
                                                    <form action="" method="post" class="addtocart home-offer-hover-action">
                                                        <input type="hidden" value="<?php echo (int)$offer['ProductID']; ?>" name="pro_id">
                                                        <button type="submit" class="btn btn-sm btn-dark w-100" <?php if ((int)$offer['StockQuantity'] == 0) echo 'disabled'; ?>>
                                                            <?php echo ((int)$offer['StockQuantity'] == 0) ? 'Out of Stock' : 'Add To Cart'; ?>
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <a href="login.php" class="btn btn-sm btn-dark w-100 home-offer-hover-action">Add To Cart</a>
                                                <?php endif; ?>
                                            </div>
                                            <div class="card-body">
                                                <h6 class="mb-1"><?php echo htmlspecialchars($offer['ProductName']); ?></h6>
                                                <p class="mb-2 small">
                                                    <span class="offer-price-old me-1">$<?php echo number_format((float)$offer['Price'], 2); ?></span>
                                                    <span class="offer-price-new">$<?php echo number_format((float)$offer['DiscountedPrice'], 2); ?></span>
                                                </p>
                                                <a href="view_details.php?product_id=<?php echo (int)$offer['ProductID']; ?>" class="btn btn-sm btn-outline-primary w-100">View Details</a>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <?php if (count($offerSlides) > 1) { ?>
                    <button class="carousel-control-prev" type="button" data-bs-target="#offersCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#offersCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                <?php } ?>
            </div>
        <?php } else { ?>
            <p class="text-muted mb-0">No active offers right now.</p>
        <?php } ?>
    </section>

    <section class="mb-5" id="bundles-section">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="section-title mb-0">Featured Bundles</h2>
            <a href="bundles.php" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <?php if (!empty($activeBundles)) { ?>
            <?php $bundleSlides = array_chunk($activeBundles, 3); ?>
            <div id="bundlesCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
                <div class="carousel-inner">
                    <?php foreach ($bundleSlides as $slideIndex => $bundleSlide) { ?>
                        <div class="carousel-item <?php echo $slideIndex === 0 ? 'active' : ''; ?>">
                            <div class="row g-3">
                                <?php foreach ($bundleSlide as $bundle) { ?>
                                    <div class="col-md-6 col-xl-4">
                                        <div class="card card-modern h-100 home-bundle-card">
                                            <div class="home-bundle-media">
                                                <img class="card-img-top home-bundle-img" src="<?php echo !empty($bundle['BundleImage']) ? '../Admin/assets/img/' . htmlspecialchars($bundle['BundleImage']) : 'https://via.placeholder.com/500x320/eaf5ff/2e4f73?text=Bundle'; ?>" alt="<?php echo htmlspecialchars($bundle['Name']); ?>">
                                            </div>
                                            <div class="card-body">
                                                <h5 class="card-title mb-1"><?php echo htmlspecialchars($bundle['Name']); ?></h5>
                                                <p class="mb-1">Bundle Price: <strong>$<?php echo number_format((float)$bundle['BundlePrice'], 2); ?></strong></p>
                                                <p class="mb-0 text-muted"><?php echo (int)$bundle['ProductCount']; ?> products included</p>
                                                <div class="mt-3">
                                                    <?php if (isset($_SESSION['user_id'])): ?>
                                                        <div class="d-grid gap-2">
                                                            <form action="" method="post" class="addbundletocart">
                                                                <input type="hidden" name="bundle_id" value="<?php echo (int)$bundle['BundleID']; ?>">
                                                                <button type="submit" class="btn btn-sm btn-outline-primary w-100">
                                                                    <i class="fas fa-shopping-cart me-1"></i>Add Bundle To Cart
                                                                </button>
                                                            </form>
                                                            <a href="bundle_details.php?bundle_id=<?php echo (int)$bundle['BundleID']; ?>" class="btn btn-sm btn-primary w-100">View Details</a>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="d-grid gap-2">
                                                            <a href="login.php" class="btn btn-sm btn-warning w-100">Login to Add Bundle</a>
                                                            <a href="bundle_details.php?bundle_id=<?php echo (int)$bundle['BundleID']; ?>" class="btn btn-sm btn-primary w-100">View Details</a>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <?php if (count($bundleSlides) > 1) { ?>
                    <button class="carousel-control-prev" type="button" data-bs-target="#bundlesCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#bundlesCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                <?php } ?>
            </div>
        <?php } else { ?>
            <p class="text-muted mb-0">No active bundles.</p>
        <?php } ?>
    </section>

    <section class="mb-4" id="about-section">
        <h2 class="section-title">About Us</h2>
        <div class="about-box home-about-box">
            <div class="row g-4 align-items-center">
                <div class="col-md-4">
                    <img class="w-100 rounded-3 home-about-img" src="<?php echo !empty($contactInfo['AboutImage']) ? '../Admin/assets/img/' . htmlspecialchars($contactInfo['AboutImage']) : 'https://via.placeholder.com/500x320/eaf5ff/2e4f73?text=About+Us'; ?>" alt="About us">
                </div>
                <div class="col-md-8">
                    <p class="mb-2"><?php echo !empty($contactInfo['About']) ? nl2br(htmlspecialchars($contactInfo['About'])) : 'We provide quality products, trusted offers, and curated bundles for your daily needs.'; ?></p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include('common/footer.php'); ?>
<?php include('common/script.php'); ?>
</body>
</html>
