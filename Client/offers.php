<?php
require_once('class/client.class.php');
$client = new clientData();
$clientCategories = $client->getCategories();
$contactInfo = $client->getLatestContact();
$offers = $client->getActiveDeals();
$pageTitle = 'Offers - Digital Hub';
?>
<?php include('common/head.php'); ?>
<body>
<?php include('common/navbar.php'); ?>
<main class="container py-4">
    <h2 class="section-title">Offers</h2>
    <div class="row g-4">
        <?php if (!empty($offers)) { ?>
            <?php foreach ($offers as $offer) { ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card card-modern h-100">
                        <img class="card-img-top offer-list-img" src="<?php echo !empty($offer['ImageName']) ? '../Admin/assets/img/' . htmlspecialchars($offer['ImageName']) : 'https://via.placeholder.com/500x320/eaf5ff/2e4f73?text=Offer'; ?>" alt="<?php echo htmlspecialchars($offer['ProductName']); ?>">
                        <div class="card-body">
                            <h6><?php echo htmlspecialchars($offer['ProductName']); ?></h6>
                            <p class="mb-1"><?php echo htmlspecialchars($offer['DiscountPercentage']); ?>% Off</p>
                            <p class="mb-2">
                                <span class="offer-price-old me-2">$<?php echo number_format((float)$offer['Price'], 2); ?></span>
                                <span class="offer-price-new">$<?php echo number_format((float)$offer['DiscountedPrice'], 2); ?></span>
                            </p>
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <div class="d-flex gap-2">
                                    <form action="" method="post" class="addtocart text-center flex-grow-1">
                                        <input type="hidden" value="<?php echo (int)$offer['ProductID']; ?>" name="pro_id">
                                        <button type="submit" class="btn btn-sm btn-outline-primary w-100" <?php if ((int)$offer['StockQuantity'] == 0) echo 'disabled'; ?>>
                                            <i class="fas fa-shopping-cart text-primary me-1"></i>
                                            <?php echo ((int)$offer['StockQuantity'] == 0) ? 'Out of Stock' : 'Add To Cart'; ?>
                                        </button>
                                    </form>
                                    <a href="view_details.php?product_id=<?php echo (int)$offer['ProductID']; ?>" class="btn btn-sm btn-primary flex-grow-1">View Details</a>
                                </div>
                            <?php else: ?>
                                <div class="d-flex gap-2">
                                    <a href="login.php" class="btn btn-sm btn-warning flex-grow-1">
                                        <i class="fas fa-sign-in-alt me-1"></i> Login to Add to Cart
                                    </a>
                                    <a href="view_details.php?product_id=<?php echo (int)$offer['ProductID']; ?>" class="btn btn-sm btn-primary flex-grow-1">View Details</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <p>No active offers right now.</p>
        <?php } ?>
    </div>
</main>
<?php include('common/footer.php'); ?>
<?php include('common/script.php'); ?>
</body>
</html>
