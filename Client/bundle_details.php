<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('class/client.class.php');

$client = new clientData();
$clientCategories = $client->getCategories();
$contactInfo = $client->getLatestContact();

$bundleId = isset($_GET['bundle_id']) ? (int)$_GET['bundle_id'] : 0;
$bundle = $bundleId > 0 ? $client->getBundleDetailsById($bundleId) : null;
$bundleItems = $bundleId > 0 ? $client->getBundleItems($bundleId) : array();
$pageTitle = !empty($bundle['Name']) ? ('Bundle Details - ' . $bundle['Name']) : 'Bundle Details - Digital Hub';
?>
<?php include('common/head.php'); ?>
<body>
<?php include('common/navbar.php'); ?>

<main class="container py-4">
    <h2 class="section-title">Bundle Details</h2>

    <?php if (!$bundle) { ?>
        <div class="alert alert-warning">Bundle not found. <a href="bundles.php">Back to bundles</a>.</div>
    <?php } else { ?>
        <div class="card card-modern p-3 p-lg-4">
            <div class="row g-4">
                <div class="col-lg-5">
                    <img class="w-100 rounded-3 bundle-detail-image" src="<?php echo !empty($bundle['BundleImage']) ? '../Admin/assets/img/' . htmlspecialchars($bundle['BundleImage']) : 'https://via.placeholder.com/700x520/eaf5ff/2e4f73?text=Bundle'; ?>" alt="<?php echo htmlspecialchars($bundle['Name']); ?>">
                </div>
                <div class="col-lg-7">
                    <h3 class="mb-2"><?php echo htmlspecialchars($bundle['Name']); ?></h3>
                    <p class="mb-2">Bundle Price: <strong>$<?php echo number_format((float)$bundle['BundlePrice'], 2); ?></strong></p>
                    <p class="mb-3 text-muted"><?php echo (int)$bundle['ProductCount']; ?> products included</p>

                    <h5 class="mb-2">Products inside this bundle</h5>
                    <div class="table-responsive mb-3">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th class="text-end">Quantity</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($bundleItems)) { ?>
                                    <?php foreach ($bundleItems as $item) { ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($item['ProductName']); ?></td>
                                            <td class="text-end">x<?php echo (int)$item['Quantity']; ?></td>
                                        </tr>
                                    <?php } ?>
                                <?php } else { ?>
                                    <tr><td colspan="2" class="text-center text-muted">No products listed.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <form action="" method="post" class="addbundletocart">
                                <input type="hidden" name="bundle_id" value="<?php echo (int)$bundle['BundleID']; ?>">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-shopping-cart me-1"></i>Add Bundle To Cart
                                </button>
                            </form>
                            <a href="checkout.php" class="btn btn-outline-primary">Proceed to Checkout</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-warning">Login to Add Bundle</a>
                            <a href="login.php" class="btn btn-outline-primary">Login to Proceed to Checkout</a>
                        <?php endif; ?>
                        <a href="bundles.php" class="btn btn-outline-secondary">Back to Bundles</a>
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
