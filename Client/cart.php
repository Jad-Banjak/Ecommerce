<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('class/client.class.php');

$client = new clientData();
$clientCategories = $client->getCategories();
$contactInfo = $client->getLatestContact();
$pageTitle = 'Cart - Digital Hub';

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? trim($_POST['action']) : '';
    $cartKey = isset($_POST['cart_key']) ? trim((string)$_POST['cart_key']) : '';
    if ($cartKey === '' && isset($_POST['product_id'])) {
        $cartKey = (string)((int)$_POST['product_id']);
    }

    if ($action === 'remove' && $cartKey !== '' && isset($_SESSION['cart'][$cartKey])) {
        unset($_SESSION['cart'][$cartKey]);
        $_SESSION['cart_notice'] = array('type' => 'success', 'title' => 'Removed', 'message' => 'Product removed from cart.');
        header('Location: cart.php');
        exit;
    }

    if ($action === 'clear') {
        $_SESSION['cart'] = array();
        $_SESSION['cart_notice'] = array('type' => 'success', 'title' => 'Cart cleared', 'message' => 'All products were removed from cart.');
        header('Location: cart.php');
        exit;
    }

    if ($action === 'update' && $cartKey !== '' && isset($_SESSION['cart'][$cartKey])) {
        $requestedQty = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        if ($requestedQty <= 0) {
            unset($_SESSION['cart'][$cartKey]);
            header('Location: cart.php');
            exit;
        }

        $cartItem = $_SESSION['cart'][$cartKey];
        $isBundle = isset($cartItem['type']) && $cartItem['type'] === 'bundle';

        if ($isBundle) {
            $bundleItems = isset($cartItem['bundle_items']) && is_array($cartItem['bundle_items']) ? $cartItem['bundle_items'] : array();
            $maxAllowedQty = $requestedQty;
            foreach ($bundleItems as $bundleItem) {
                $productId = isset($bundleItem['ProductID']) ? (int)$bundleItem['ProductID'] : 0;
                $bundleQty = isset($bundleItem['Quantity']) ? max(1, (int)$bundleItem['Quantity']) : 1;
                if ($productId <= 0) {
                    continue;
                }
                $product = $client->selectProductById($productId);
                $available = $product ? (int)$product['StockQuantity'] : 0;
                if ($available <= 0) {
                    $maxAllowedQty = 0;
                    break;
                }
                $allowedForThisItem = (int)floor($available / $bundleQty);
                if ($allowedForThisItem < $maxAllowedQty) {
                    $maxAllowedQty = $allowedForThisItem;
                }
            }

            if ($maxAllowedQty <= 0) {
                unset($_SESSION['cart'][$cartKey]);
                header('Location: cart.php');
                exit;
            }

            $newQty = min($requestedQty, $maxAllowedQty);
            $_SESSION['cart'][$cartKey]['quantity'] = $newQty;
            $_SESSION['cart'][$cartKey]['itemTotal'] = round($newQty * (float)$_SESSION['cart'][$cartKey]['itemprice'], 2);
        } else {
            $productId = isset($cartItem['id']) ? (int)$cartItem['id'] : 0;
            $product = $client->selectProductById($productId);
            $available = $product ? (int)$product['StockQuantity'] : 0;

            if ($available <= 0) {
                unset($_SESSION['cart'][$cartKey]);
                header('Location: cart.php');
                exit;
            }

            $newQty = min($requestedQty, $available);
            $_SESSION['cart'][$cartKey]['quantity'] = $newQty;
            $_SESSION['cart'][$cartKey]['itemTotal'] = round($newQty * (float)$_SESSION['cart'][$cartKey]['itemprice'], 2);
        }

        header('Location: cart.php');
        exit;
    }
}

$cart = $_SESSION['cart'];
$subtotal = 0.0;
foreach ($cart as $item) {
    $subtotal += isset($item['itemTotal']) ? (float)$item['itemTotal'] : 0.0;
}
?>
<?php include('common/head.php'); ?>
<body class="d-flex flex-column min-vh-100">
<?php include('common/navbar.php'); ?>

<main class="container py-4 flex-fill">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title mb-0">Your Cart</h2>
        <?php if (!empty($cart)) { ?>
            <form method="post" action="">
                <input type="hidden" name="action" value="clear">
                <button type="submit" class="btn btn-outline-danger btn-sm">Clear Cart</button>
            </form>
        <?php } ?>
    </div>

    <?php if (empty($cart)) { ?>
        <div class="alert alert-info">
            Your cart is empty. <a href="shop.php">Go to shop</a>.
        </div>
    <?php } else { ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card card-modern p-0 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th class="text-center">Price</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-center">Subtotal</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart as $item) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                                        <td class="text-center">$<?php echo number_format((float)$item['itemprice'], 2); ?></td>
                                        <td class="text-center">
                                            <form method="post" action="" class="d-inline-flex align-items-center gap-2">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="cart_key" value="<?php echo htmlspecialchars((string)$item['id']); ?>">
                                                <input type="number" min="1" class="form-control form-control-sm cart-qty-input" style="width:88px;" name="quantity" value="<?php echo (int)$item['quantity']; ?>" onchange="this.form.submit()" onkeydown="return false;" title="Use arrows to change quantity">
                                            </form>
                                        </td>
                                        <td class="text-center">$<?php echo number_format((float)$item['itemTotal'], 2); ?></td>
                                        <td class="text-center">
                                            <form method="post" action="" class="d-inline">
                                                <input type="hidden" name="action" value="remove">
                                                <input type="hidden" name="cart_key" value="<?php echo htmlspecialchars((string)$item['id']); ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card checkout-card">
                    <div class="card-header bg-transparent border-0">
                        <h4 class="m-0">Cart Summary</h4>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Items</span>
                            <strong><?php echo count($cart); ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal</span>
                            <strong>$<?php echo number_format($subtotal, 2); ?></strong>
                        </div>
                        <a href="shop.php" class="btn btn-outline-secondary w-100 mb-2">Continue Shopping</a>
                        <?php if (isset($_SESSION['user_id'])) { ?>
                            <a href="checkout.php" class="btn btn-primary w-100">Proceed to Checkout</a>
                        <?php } else { ?>
                            <a href="login.php" class="btn btn-primary w-100">Login to Proceed to Checkout</a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</main>

<?php include('common/footer.php'); ?>
<?php include('common/script.php'); ?>
<?php
$notice = null;
if (isset($_SESSION['cart_notice'])) {
    $notice = $_SESSION['cart_notice'];
    unset($_SESSION['cart_notice']);
}
?>
<?php if ($notice) { ?>
<script>
Swal.fire({
    icon: '<?php echo $notice['type']; ?>',
    title: '<?php echo htmlspecialchars($notice['title'], ENT_QUOTES); ?>',
    text: '<?php echo htmlspecialchars($notice['message'], ENT_QUOTES); ?>',
    showConfirmButton: true,
    customClass: {
        confirmButton: 'button btn btn-primary'
    }
});
</script>
<?php } ?>
</body>
</html>
