<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('class/client.class.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$users = new clientData();
$clientCategories = $users->getCategories();
$contactInfo = $users->getLatestContact();
$userRows = $users->selectidclient((int)$_SESSION['user_id']);
$billing = array(
    'user_id' => (int)$_SESSION['user_id'],
    'user_first_name' => '',
    'user_last_name' => '',
    'user_email' => isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '',
    'user_telephone' => '',
    'user_address' => '',
    'user_city' => 'Beirut',
    'user_zip' => ''
);
if (!empty($userRows) && isset($userRows[0]) && is_array($userRows[0])) {
    $billing = array_merge($billing, $userRows[0]);
}
$pageTitle = 'Checkout - Digital Hub';
$couponAlert = '';
$couponAlertType = 'success';
$checkoutNotice = '';
$checkoutNoticeType = 'info';

if (isset($_SESSION['checkout_notice'])) {
    $checkoutNotice = isset($_SESSION['checkout_notice']['message']) ? (string)$_SESSION['checkout_notice']['message'] : '';
    $checkoutNoticeType = isset($_SESSION['checkout_notice']['type']) ? (string)$_SESSION['checkout_notice']['type'] : 'info';
    unset($_SESSION['checkout_notice']);
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

if (isset($_GET['buy_now'])) {
    $buyNowId = (int)$_GET['buy_now'];
    if ($buyNowId > 0) {
        $buyNowProduct = $users->selectProductById($buyNowId);
        if ($buyNowProduct) {
            $available = isset($buyNowProduct['StockQuantity']) ? (int)$buyNowProduct['StockQuantity'] : 0;
            if ($available > 0) {
                $name = isset($buyNowProduct['Name']) ? $buyNowProduct['Name'] : 'Product';
                $price = isset($buyNowProduct['Price']) ? round((float)$buyNowProduct['Price'], 2) : 0;
                $inCart = isset($_SESSION['cart'][$buyNowId]) ? (int)$_SESSION['cart'][$buyNowId]['quantity'] : 0;

                if ($inCart < $available) {
                    $newQty = $inCart + 1;
                    $_SESSION['cart'][$buyNowId] = array(
                        'id' => $buyNowId,
                        'name' => $name,
                        'quantity' => $newQty,
                        'itemprice' => $price,
                        'itemTotal' => round($newQty * $price, 2)
                    );
                    $_SESSION['checkout_notice'] = array(
                        'type' => 'success',
                        'message' => 'Product added and ready for checkout.'
                    );
                } else {
                    $_SESSION['checkout_notice'] = array(
                        'type' => 'warning',
                        'message' => 'Maximum available quantity already in cart.'
                    );
                }
            } else {
                $_SESSION['checkout_notice'] = array(
                    'type' => 'warning',
                    'message' => 'This product is out of stock.'
                );
            }
        } else {
            $_SESSION['checkout_notice'] = array(
                'type' => 'warning',
                'message' => 'Product not found.'
            );
        }
    }
    header('Location: checkout.php');
    exit;
}

$cart = $_SESSION['cart'];
$hasCart = !empty($cart);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['coupon_action'])) {
    $couponAction = trim((string)$_POST['coupon_action']);

    if ($couponAction === 'remove') {
        unset($_SESSION['coupon_discount'], $_SESSION['coupon_id'], $_SESSION['coupon_code']);
        $couponAlert = 'Coupon removed.';
        $couponAlertType = 'success';
    } elseif ($couponAction === 'apply') {
        $couponCode = isset($_POST['coupon_code']) ? trim((string)$_POST['coupon_code']) : '';
        $validation = $users->validateCouponForCart($couponCode, $cart);
        if (!empty($validation['valid'])) {
            $_SESSION['coupon_discount'] = (float)$validation['coupon']['DiscountPercentage'];
            $_SESSION['coupon_id'] = (int)$validation['coupon']['CouponID'];
            $_SESSION['coupon_code'] = (string)$validation['coupon']['CouponCode'];
            $couponAlert = $validation['message'];
            $couponAlertType = 'success';
        } else {
            unset($_SESSION['coupon_discount'], $_SESSION['coupon_id'], $_SESSION['coupon_code']);
            $couponAlert = isset($validation['message']) ? $validation['message'] : 'Invalid coupon.';
            $couponAlertType = 'danger';
        }
    }
}

$subtotal = 0.0;
foreach ($cart as $row) {
    $price = isset($row['itemprice']) ? (float)$row['itemprice'] : 0.0;
    $qty = isset($row['quantity']) ? (int)$row['quantity'] : 0;
    $subtotal += ($price * $qty);
}

$ship = $users->selectallconf();
$shipping = isset($ship[0]['shipping']) ? (float)$ship[0]['shipping'] : 0.0;

$discountSession = isset($_SESSION['coupon_discount']) ? (float)$_SESSION['coupon_discount'] : 0.0;
$discountValue = ($discountSession > 1) ? (($subtotal * $discountSession) / 100) : ($subtotal * $discountSession);
$total = max(0, $subtotal - $discountValue + $shipping);

$_SESSION['theordertotal'] = $total;
$_SESSION['thesubtotal'] = $subtotal;
$_SESSION['thediscount'] = $discountValue;
$_SESSION['theshipping'] = $shipping;
?>
<?php include('common/head.php'); ?>
<body>
<?php include('common/navbar.php'); ?>

<main class="container py-4">
    <h2 class="section-title">Checkout</h2>
    <?php if ($checkoutNotice !== '') { ?>
        <div class="alert alert-<?php echo $checkoutNoticeType; ?>"><?php echo htmlspecialchars($checkoutNotice); ?></div>
    <?php } ?>

    <?php if (!$hasCart) { ?>
        <div class="alert alert-info mb-0">Your cart is empty. <a href="shop.php">Start shopping</a>.</div>
    <?php } else { ?>
        <form method="post" id="couponForm" action=""></form>
        <form method="post" id="addForm" action="placeorder.php">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card card-modern checkout-card">
                        <div class="card-header bg-transparent border-0 pt-3">
                            <h4 class="font-weight-semi-bold m-0">Billing Address</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <input type="hidden" name="id" value="<?php echo (int)$billing['user_id']; ?>">

                                    <div class="col-md-6 form-group mb-3">
                                        <label>First Name</label>
                                        <input required class="form-control" name="fname" autocomplete="off" value="<?php echo htmlspecialchars($billing['user_first_name']); ?>" type="text" placeholder="John">
                                    </div>
                                    <div class="col-md-6 form-group mb-3">
                                        <label>Last Name</label>
                                        <input required class="form-control" name="lname" autocomplete="off" value="<?php echo htmlspecialchars($billing['user_last_name']); ?>" type="text" placeholder="Doe">
                                    </div>
                                    <div class="col-md-6 form-group mb-3">
                                        <label>E-mail</label>
                                        <input required class="form-control" name="email" autocomplete="off" type="email" value="<?php echo htmlspecialchars($billing['user_email']); ?>" placeholder="example@email.com">
                                    </div>
                                    <div class="col-md-6 form-group mb-3">
                                        <label>Mobile No <span class="text-muted">(optional)</span></label>
                                        <input class="form-control" name="phone" autocomplete="off" value="<?php echo htmlspecialchars($billing['user_telephone']); ?>" type="text" placeholder="+961 71 234 567">
                                    </div>
                                    <div class="col-md-6 form-group mb-3">
                                        <label>Address Line 1</label>
                                        <input required class="form-control" type="text" autocomplete="off" value="<?php echo htmlspecialchars($billing['user_address']); ?>" name="address" placeholder="123 Street">
                                    </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label>Country</label>
                                    <input type="text" class="form-control" value="Lebanon" readonly>
                                    <input type="hidden" name="country" value="Lebanon">
                                </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label>City</label>
                                    <input name="city" required class="form-control" autocomplete="off" type="text" value="<?php echo htmlspecialchars($billing['user_city']); ?>" placeholder="Beirut">
                                </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label>ZIP Code</label>
                                    <input name="zipcode" required class="form-control" autocomplete="off" type="text" value="<?php echo htmlspecialchars($billing['user_zip']); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-secondary mb-4 checkout-card">
                        <div class="card-header bg-transparent border-0">
                            <h4 class="font-weight-semi-bold m-0">Order Total</h4>
                        </div>
                        <div class="card-body">
                            <?php if ($couponAlert !== '') { ?>
                                <div class="alert alert-<?php echo $couponAlertType; ?> py-2 mb-3"><?php echo htmlspecialchars($couponAlert); ?></div>
                            <?php } ?>

                            <label class="form-label mb-1">Coupon Code</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="coupon_code" form="couponForm" value="<?php echo htmlspecialchars($_SESSION['coupon_code'] ?? ''); ?>" placeholder="Enter coupon code">
                                <button type="submit" class="btn btn-outline-primary" form="couponForm" name="coupon_action" value="apply">Apply</button>
                            </div>

                            <?php if (isset($_SESSION['coupon_code']) && $_SESSION['coupon_code'] !== '') { ?>
                                <div class="d-flex justify-content-between align-items-center bg-light rounded p-2 mb-3">
                                    <small>Applied: <strong><?php echo htmlspecialchars($_SESSION['coupon_code']); ?></strong></small>
                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0" form="couponForm" name="coupon_action" value="remove">Remove</button>
                                </div>
                            <?php } ?>

                            <h5 class="font-weight-medium mb-3">Products</h5>
                            <?php foreach ($cart as $item) { ?>
                                <div class="d-flex justify-content-between">
                                    <p class="mb-2"><?= htmlspecialchars($item['name']); ?> (x<?= (int)$item['quantity']; ?>)</p>
                                    <p class="mb-2">$<?= number_format((float)$item['itemTotal'], 2); ?></p>
                                </div>
                            <?php } ?>
                            <hr class="mt-2">
                            <div class="d-flex justify-content-between mb-2 pt-1">
                                <h6 class="font-weight-medium">Subtotal</h6>
                                <h6 class="font-weight-medium">$<?php echo number_format($subtotal, 2); ?></h6>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <h6 class="font-weight-medium">Discount</h6>
                                <h6 class="font-weight-medium text-success">- $<span id="checkout-discount"><?php echo number_format($discountValue, 2); ?></span></h6>
                            </div>
                            <div class="d-flex justify-content-between">
                                <h6 class="font-weight-medium">Shipping</h6>
                                <h6 class="font-weight-medium">$<span id="checkout-shipping"><?php echo number_format($shipping, 2); ?></span></h6>
                            </div>
                        </div>
                        <div class="card-footer border-secondary bg-transparent">
                            <div class="d-flex justify-content-between mt-2">
                                <h5 class="font-weight-bold">Total</h5>
                                <h5 class="font-weight-bold">$<span id="checkout-total"><?php echo number_format($total, 2); ?></span></h5>
                            </div>
                        </div>
                    </div>

                    <div class="card border-secondary mb-3 checkout-card">
                        <div class="card-header bg-transparent border-0">
                            <h4 class="font-weight-semi-bold m-0">Payment</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="radio" required class="form-check-input" name="payment" value="Direct Check" id="directcheck">
                                    <label class="form-check-label" for="directcheck">Direct Check</label>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer border-secondary bg-transparent">
                            <button type="submit" class="btn btn-lg btn-primary w-100 font-weight-bold my-2 py-2" <?php if (!$hasCart) echo 'disabled'; ?>>Place Order</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    <?php } ?>
</main>

<?php include('common/footer.php'); ?>
<?php include('common/script.php'); ?>
<script>
$(document).ready(function() {
    var subtotalValue = <?php echo json_encode((float)$subtotal); ?>;
    var discountValue = <?php echo json_encode((float)$discountValue); ?>;
    var fixedShippingValue = <?php echo json_encode((float)$shipping); ?>;

    function refreshTotals() {
        var totalValue = Math.max(0, subtotalValue - discountValue + fixedShippingValue);
        $('#checkout-shipping').text(fixedShippingValue.toFixed(2));
        $('#checkout-total').text(totalValue.toFixed(2));
    }
    refreshTotals();

    $('#addForm').on('submit', function(e) {
        e.preventDefault();
        var form = new FormData(this);

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            processData: false,
            contentType: false,
            dataType: 'json',
            data: form,
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Order placed',
                        text: response.message,
                        showConfirmButton: true,
                        customClass: {
                            confirmButton: 'button btn btn-primary'
                        }
                    }).then(function() {
                        window.location.href = 'index.php';
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Checkout failed',
                        text: response.message,
                        showConfirmButton: true,
                        customClass: {
                            confirmButton: 'button btn btn-primary'
                        }
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Something went wrong. Please try again.',
                    showConfirmButton: true,
                    customClass: {
                        confirmButton: 'button btn btn-primary'
                    }
                });
            }
        });
    });
});
</script>
</body>
</html>
