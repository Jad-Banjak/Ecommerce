<?php
require_once('class/client.class.php');
$client = new clientData();
$clientCategories = $client->getCategories();
$contactInfo = $client->getLatestContact();

$selectedCategory = isset($_GET['category_id']) ? trim($_GET['category_id']) : '';
$selectedSubcategory = isset($_GET['subcategory_id']) ? trim($_GET['subcategory_id']) : '';
$priceRange = isset($_GET['price_range']) ? trim($_GET['price_range']) : '';
$stockFilter = isset($_GET['stock']) ? trim($_GET['stock']) : '';

$minPrice = '';
$maxPrice = '';
switch ($priceRange) {
    case '0-99':
        $minPrice = '0';
        $maxPrice = '99';
        break;
    case '100-299':
        $minPrice = '100';
        $maxPrice = '299';
        break;
    case '300-699':
        $minPrice = '300';
        $maxPrice = '699';
        break;
    case '700-999':
        $minPrice = '700';
        $maxPrice = '999';
        break;
    case '1000+':
        $minPrice = '1000';
        $maxPrice = '';
        break;
    default:
        $priceRange = '';
        break;
}

$subcategories = $client->getSubcategories($selectedCategory !== '' ? $selectedCategory : null);

$products = $client->getProductsFiltered(array(
    'category_id' => $selectedCategory,
    'subcategory_id' => $selectedSubcategory,
    'min_price' => $minPrice,
    'max_price' => $maxPrice,
    'stock' => $stockFilter
));
$pageTitle = 'Shop - Digital Hub';
?>
<?php include('common/head.php'); ?>
<body>
<?php include('common/navbar.php'); ?>
<main class="container py-4">
    <h2 class="section-title">Shop</h2>
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="shop-filter-card card-modern">
                <div class="p-3 border-bottom">
                    <h5 class="mb-0">Filters</h5>
                </div>
                <div class="p-3">
                    <form method="get" action="" id="shopFilterForm">
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category_id">
                                <option value="">All Categories</option>
                                <?php foreach ($clientCategories as $cat) { ?>
                                    <option value="<?php echo (int)$cat['CategoryID']; ?>" <?php echo ($selectedCategory !== '' && (int)$selectedCategory === (int)$cat['CategoryID']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['Name']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Brand</label>
                            <select class="form-select" name="subcategory_id">
                                <option value="">All Brands</option>
                                <?php foreach ($subcategories as $subcat) { ?>
                                    <option value="<?php echo (int)$subcat['SubcategoryID']; ?>" <?php echo ($selectedSubcategory !== '' && (int)$selectedSubcategory === (int)$subcat['SubcategoryID']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($subcat['Name']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block mb-2">Price Range</label>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="radio" name="price_range" id="price_all" value="" <?php echo $priceRange === '' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="price_all">All Prices</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="radio" name="price_range" id="price_0_99" value="0-99" <?php echo $priceRange === '0-99' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="price_0_99">$0 - $99</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="radio" name="price_range" id="price_100_299" value="100-299" <?php echo $priceRange === '100-299' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="price_100_299">$100 - $299</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="radio" name="price_range" id="price_300_699" value="300-699" <?php echo $priceRange === '300-699' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="price_300_699">$300 - $699</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="radio" name="price_range" id="price_700_999" value="700-999" <?php echo $priceRange === '700-999' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="price_700_999">$700 - $999</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="price_range" id="price_1000_plus" value="1000+" <?php echo $priceRange === '1000+' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="price_1000_plus">$1000+</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Stock</label>
                            <select class="form-select" name="stock">
                                <option value="">All</option>
                                <option value="in" <?php echo $stockFilter === 'in' ? 'selected' : ''; ?>>In Stock</option>
                                <option value="out" <?php echo $stockFilter === 'out' ? 'selected' : ''; ?>>Out of Stock</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="shop.php" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="mb-0 text-muted"><?php echo count($products); ?> product(s) found</p>
            </div>
            <div class="row g-4">
                <?php if (!empty($products)) { ?>
                    <?php foreach ($products as $prod) { ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="card card-modern h-100 home-offer-card shop-product-card">
                                <div class="home-offer-media">
                                    <img class="card-img-top home-offer-img shop-product-img" src="<?php echo !empty($prod['ImageName']) ? '../Admin/assets/img/' . htmlspecialchars($prod['ImageName']) : 'https://via.placeholder.com/500x320/eaf5ff/2e4f73?text=Product'; ?>" alt="<?php echo htmlspecialchars($prod['Name']); ?>">
                                </div>
                                <div class="card-body">
                                    <h6 class="mb-1"><?php echo htmlspecialchars($prod['Name']); ?></h6>
                                    <p class="small text-muted mb-1"><?php echo htmlspecialchars($prod['CategoryName']); ?><?php echo !empty($prod['SubcategoryName']) ? ' • ' . htmlspecialchars($prod['SubcategoryName']) : ''; ?></p>
                                    <p class="mb-2 fw-semibold">$<?php echo number_format((float)$prod['Price'], 2); ?></p>
                                    <p class="mb-2 small <?php echo ((int)$prod['StockQuantity'] > 0) ? 'text-success' : 'text-danger'; ?>">
                                        <?php echo ((int)$prod['StockQuantity'] > 0) ? 'In Stock' : 'Out of Stock'; ?>
                                    </p>
                                    <?php if (isset($_SESSION['user_id'])): ?>
                                        <div class="d-flex gap-2">
                                            <form action="" method="post" class="addtocart flex-grow-1 text-center">
                                                <input type="hidden" value="<?php echo (int)$prod['ProductID']; ?>" name="pro_id">
                                                <button type="submit" class="btn btn-sm btn-outline-primary w-100" <?php if ((int)$prod['StockQuantity'] == 0) echo 'disabled'; ?>>
                                                    <i class="fas fa-shopping-cart text-primary me-1"></i>
                                                    <?php echo ((int)$prod['StockQuantity'] == 0) ? 'Out of Stock' : 'Add To Cart'; ?>
                                                </button>
                                            </form>
                                            <a href="view_details.php?product_id=<?php echo (int)$prod['ProductID']; ?>" class="btn btn-sm btn-primary flex-grow-1">View Details</a>
                                        </div>
                                    <?php else: ?>
                                        <div class="d-flex gap-2">
                                            <a href="login.php" class="btn btn-sm btn-warning flex-grow-1">
                                                <i class="fas fa-sign-in-alt me-1"></i> Login to Add to Cart
                                            </a>
                                            <a href="view_details.php?product_id=<?php echo (int)$prod['ProductID']; ?>" class="btn btn-sm btn-primary flex-grow-1">View Details</a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                <?php } else { ?>
                    <div class="col-12">
                        <div class="alert alert-info mb-0">No products found with selected filters.</div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</main>
<?php include('common/footer.php'); ?>
<?php include('common/script.php'); ?>
<script>
$(document).ready(function() {
    var $form = $('#shopFilterForm');

    $form.on('change', 'select, input[type="radio"]', function() {
        $form.trigger('submit');
    });
});
</script>
</body>
</html>
