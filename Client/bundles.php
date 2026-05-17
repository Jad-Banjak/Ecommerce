<?php
require_once('class/client.class.php');
$client = new clientData();
$clientCategories = $client->getCategories();
$contactInfo = $client->getLatestContact();
$bundles = $client->getActiveBundles();
$pageTitle = 'Bundles - Digital Hub';
?>
<?php include('common/head.php'); ?>
<body>
<?php include('common/navbar.php'); ?>
<main class="container py-4">
    <h2 class="section-title">Bundles</h2>
    <div class="row g-4">
        <?php if (!empty($bundles)) { ?>
            <?php foreach ($bundles as $bundle) { ?>
                <?php $items = $client->getBundleItems($bundle['BundleID']); ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card card-modern h-100">
                        <img class="card-img-top bundle-list-img" src="<?php echo !empty($bundle['BundleImage']) ? '../Admin/assets/img/' . htmlspecialchars($bundle['BundleImage']) : 'https://via.placeholder.com/500x320/eaf5ff/2e4f73?text=Bundle'; ?>" alt="<?php echo htmlspecialchars($bundle['Name']); ?>">
                        <div class="card-body">
                            <h6><?php echo htmlspecialchars($bundle['Name']); ?></h6>
                            <p class="mb-2 fw-semibold">$<?php echo number_format((float)$bundle['BundlePrice'], 2); ?></p>
                            <ul class="bundle-items-list ps-3 mb-0">
                                <?php if (!empty($items)) { ?>
                                    <?php foreach ($items as $it) { ?>
                                        <li><?php echo htmlspecialchars($it['ProductName']); ?> (x<?php echo (int)$it['Quantity']; ?>)</li>
                                    <?php } ?>
                                <?php } else { ?>
                                    <li>No items listed</li>
                                <?php } ?>
                            </ul>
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
        <?php } else { ?>
            <p>No active bundles right now.</p>
        <?php } ?>
    </div>
</main>
<?php include('common/footer.php'); ?>
<?php include('common/script.php'); ?>
</body>
</html>
