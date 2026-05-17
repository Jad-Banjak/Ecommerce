<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('class/client.class.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$client = new clientData();
$clientCategories = $client->getCategories();
$contactInfo = $client->getLatestContact();
$pageTitle = 'Profile - Digital Hub';
$message = '';
$messageType = 'success';

$userId = (int)$_SESSION['user_id'];
$customer = $client->getCustomerById($userId);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    $firstName = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
    $lastName = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';

    if ($firstName === '' || $lastName === '' || $email === '') {
        $message = 'First name, last name, and email are required.';
        $messageType = 'danger';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $messageType = 'danger';
    } else {
        $existing = $client->getCustomerByEmail($email);
        if ($existing && isset($existing['CustomerID']) && (int)$existing['CustomerID'] !== $userId) {
            $message = 'This email is already used by another account.';
            $messageType = 'danger';
        } else {
            $updated = $client->updateCustomerProfile($userId, $firstName, $lastName, $email, $phone, $address);
            if ($updated) {
                $_SESSION['user_name'] = trim($firstName . ' ' . $lastName);
                $_SESSION['user_email'] = $email;
                $message = 'Profile updated successfully.';
                $messageType = 'success';
            } else {
                $message = 'Could not update profile. Please try again.';
                $messageType = 'danger';
            }
        }
    }

    $customer = $client->getCustomerById($userId);
}

$ordersRaw = $client->getCustomerOrders($userId);
$orders = array();
foreach ($ordersRaw as $order) {
    $normalized = $client->normalizeOrderRow($order);
    $normalized['items'] = $normalized['id'] !== 'N/A' ? $client->getCustomerOrderItems((int)$normalized['id']) : array();
    $orders[] = $normalized;
}
?>
<?php include('common/head.php'); ?>
<body>
<?php include('common/navbar.php'); ?>

<main class="container py-4">
    <h2 class="section-title">My Profile</h2>

    <?php if ($message !== '') { ?>
        <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php } ?>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card checkout-card h-100">
                <div class="card-header bg-transparent border-0">
                    <h5 class="mb-0">Edit Information</h5>
                </div>
                <div class="card-body">
                    <form method="post" action="">
                        <input type="hidden" name="action" value="update_profile">
                        <div class="mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control" name="first_name" value="<?php echo htmlspecialchars($customer['FirstName'] ?? ''); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" name="last_name" value="<?php echo htmlspecialchars($customer['LastName'] ?? ''); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($customer['Email'] ?? ''); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars($customer['Phone'] ?? ($customer['phone'] ?? '')); ?>" placeholder="+961 71 234 567">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address" value="<?php echo htmlspecialchars($customer['Address'] ?? ($customer['address'] ?? '')); ?>" placeholder="Your address">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card checkout-card h-100">
                <div class="card-header bg-transparent border-0">
                    <h5 class="mb-0">My Orders (Past & New)</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($orders)) { ?>
                        <div class="alert alert-info mb-0">No orders found yet.</div>
                    <?php } else { ?>
                        <div class="accordion" id="ordersAccordion">
                            <?php foreach ($orders as $idx => $order) { ?>
                                <?php $collapseId = 'orderCollapse' . $idx; ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading<?php echo $idx; ?>">
                                        <button class="accordion-button <?php echo $idx === 0 ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo $collapseId; ?>" aria-expanded="<?php echo $idx === 0 ? 'true' : 'false'; ?>">
                                            <span class="me-3">#<?php echo htmlspecialchars((string)$order['id']); ?></span>
                                            <span class="me-3"><?php echo htmlspecialchars((string)$order['date']); ?></span>
                                            <span class="badge bg-primary me-3"><?php echo htmlspecialchars((string)$order['status']); ?></span>
                                            <strong>$<?php echo number_format((float)$order['total'], 2); ?></strong>
                                        </button>
                                    </h2>
                                    <div id="<?php echo $collapseId; ?>" class="accordion-collapse collapse <?php echo $idx === 0 ? 'show' : ''; ?>" data-bs-parent="#ordersAccordion">
                                        <div class="accordion-body">
                                            <?php if (empty($order['items'])) { ?>
                                                <p class="mb-0 text-muted">No products found for this order.</p>
                                            <?php } else { ?>
                                                <div class="table-responsive">
                                                    <table class="table table-sm">
                                                        <thead>
                                                            <tr>
                                                                <th>Product</th>
                                                                <th>Price</th>
                                                                <th>Qty</th>
                                                                <th>Subtotal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($order['items'] as $item) { ?>
                                                                <tr>
                                                                    <td><?php echo htmlspecialchars($item['ProductName'] ?? 'Product'); ?></td>
                                                                    <td>$<?php echo number_format((float)($item['Price'] ?? 0), 2); ?></td>
                                                                    <td><?php echo (int)($item['Quantity'] ?? 0); ?></td>
                                                                    <td>$<?php echo number_format((float)($item['SubTotal'] ?? 0), 2); ?></td>
                                                                </tr>
                                                            <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include('common/footer.php'); ?>
<?php include('common/script.php'); ?>
</body>
</html>
