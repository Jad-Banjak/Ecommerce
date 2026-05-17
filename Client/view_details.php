<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('class/client.class.php');

$client = new clientData();
$clientCategories = $client->getCategories();
$contactInfo = $client->getLatestContact();

$productId = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
$product = $productId > 0 ? $client->getProductDetailsById($productId) : null;
$images = $productId > 0 ? $client->getProductImagesById($productId) : array();
$pageTitle = !empty($product['Name']) ? ('Details - ' . $product['Name']) : 'Product Details - Digital Hub';
?>
<?php include('common/head.php'); ?>
<body>
<?php include('common/navbar.php'); ?>

<main class="container py-4">
    <h2 class="section-title">Product Details</h2>

    <?php if (!$product) { ?>
        <div class="alert alert-warning">Product not found. <a href="shop.php">Back to shop</a>.</div>
    <?php } else { ?>
        <div class="card card-modern p-3 p-lg-4">
            <div class="row g-4 align-items-start">
                <div class="col-lg-6">
                    <?php if (!empty($images)) { ?>
                        <div id="productImagesCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                <?php foreach ($images as $idx => $img) { ?>
                                    <button type="button" data-bs-target="#productImagesCarousel" data-bs-slide-to="<?php echo $idx; ?>" class="<?php echo $idx === 0 ? 'active' : ''; ?>" aria-current="<?php echo $idx === 0 ? 'true' : 'false'; ?>"></button>
                                <?php } ?>
                            </div>
                            <div class="carousel-inner rounded-3">
                                <?php foreach ($images as $idx => $img) { ?>
                                    <div class="carousel-item <?php echo $idx === 0 ? 'active' : ''; ?>">
                                        <img src="<?php echo '../Admin/assets/img/' . htmlspecialchars($img['ImageName']); ?>" class="d-block w-100 detail-main-image" alt="<?php echo htmlspecialchars($product['Name']); ?>">
                                    </div>
                                <?php } ?>
                            </div>
                            <?php if (count($images) > 1) { ?>
                                <button class="carousel-control-prev" type="button" data-bs-target="#productImagesCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#productImagesCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                </button>
                            <?php } ?>
                        </div>
                    <?php } else { ?>
                        <img src="https://via.placeholder.com/900x620/eaf5ff/2e4f73?text=Product" class="w-100 rounded-3 detail-main-image" alt="<?php echo htmlspecialchars($product['Name']); ?>">
                    <?php } ?>
                </div>

                <div class="col-lg-6">
                    <h3 class="mb-2"><?php echo htmlspecialchars($product['Name']); ?></h3>
                    <p class="text-muted mb-2">
                        <?php echo htmlspecialchars($product['CategoryName'] ?? ''); ?>
                        <?php if (!empty($product['SubcategoryName'])) { ?>
                            • <?php echo htmlspecialchars($product['SubcategoryName']); ?>
                        <?php } ?>
                    </p>
                    <h4 class="mb-3">$<?php echo number_format((float)$product['Price'], 2); ?></h4>

                    <p class="mb-2 <?php echo ((int)$product['StockQuantity'] > 0) ? 'text-success' : 'text-danger'; ?>">
                        <?php echo ((int)$product['StockQuantity'] > 0) ? 'In Stock' : 'Out of Stock'; ?>
                    </p>

                    <p class="mb-4"><?php echo !empty($product['Description']) ? nl2br(htmlspecialchars($product['Description'])) : 'No description available.'; ?></p>

                    <div class="d-flex flex-wrap gap-2">
                        <?php if (isset($_SESSION['user_id'])) { ?>
                            <form action="" method="post" class="addtocart">
                                <input type="hidden" value="<?php echo (int)$product['ProductID']; ?>" name="pro_id">
                                <button type="submit" class="btn btn-primary" <?php if ((int)$product['StockQuantity'] <= 0) echo 'disabled'; ?>>
                                    <i class="fas fa-shopping-cart me-1"></i>
                                    <?php echo ((int)$product['StockQuantity'] <= 0) ? 'Out of Stock' : 'Add To Cart'; ?>
                                </button>
                            </form>
                            <a href="checkout.php?buy_now=<?php echo (int)$product['ProductID']; ?>" class="btn btn-outline-primary">Proceed to Checkout</a>
                        <?php } else { ?>
                            <a href="login.php" class="btn btn-warning">Login to Add to Cart</a>
                            <a href="login.php" class="btn btn-outline-primary">Login to Proceed to Checkout</a>
                        <?php } ?>
                        <a href="shop.php" class="btn btn-outline-secondary">Back to Shop</a>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</main>

<?php include('common/footer.php'); ?>
<?php include('common/script.php'); ?>
</body>
</html>
