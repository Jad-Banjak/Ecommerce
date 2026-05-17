<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Check if user is logged in
if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
    header('Location: login.php');
    exit;
}

require_once('class/orders.class.php');
$orders = new orders;
$allorders = $orders->getallorders();
$shipping_methods = $orders->getshippingmethods();
?>

<div class="modal fade" id="orderDetailsModal" tabindex="-1" role="dialog" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="orderDetailsModalLabel">Order Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="orderDetailsContent">
                <!-- Content will be loaded via AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="orderProductsModal" tabindex="-1" role="dialog" aria-labelledby="orderProductsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="orderProductsModalLabel">Order Products</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="orderProductsContent">
                <!-- Content will be loaded via AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="updateStatusModal" tabindex="-1" role="dialog" aria-labelledby="updateStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateStatusModalLabel">Update Order Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="updateStatusForm" action="actions/update_order_status.php" method="POST">
                    <input type="hidden" name="order_id" id="status_order_id" required>
                    
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="width: 150px;">Status</span>
                        </div>
                        <select name="status" id="status_select" class="form-control" required>
                            <option value="pending">Pending</option>
                            <option value="preparing">Preparing</option>
                            <option value="out for delivery">Out for Delivery</option>
                            <option value="delivered">Delivered</option>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="updateShippingModal" tabindex="-1" role="dialog" aria-labelledby="updateShippingModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateShippingModalLabel">Assign Shipping Method</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="updateShippingForm" action="actions/update_order_shipping.php" method="POST">
                    <input type="hidden" name="order_id" id="shipping_order_id" required>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="width: 150px;">Shipping Method</span>
                        </div>
                        <select name="shipping_method_id" id="shipping_method_select" class="form-control" required>
                            <?php foreach ($shipping_methods as $method) { ?>
                                <option value="<?php echo (int)$method['ShippingMethodID']; ?>">
                                    <?php echo htmlspecialchars($method['Name']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Shipping</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('common/head.php') ?>

<body class="sb-nav-fixed">
    <?php include('common/navbar.php') ?>
    <div id="layoutSidenav">
        <?php include('common/sidebar.php') ?>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Orders</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"> <a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Orders</li>
                    </ol>

                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-table me-1"></i>
                            DataTable Example
                        </div>
                        <div class="card-body">
                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th>Client Name</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($allorders as $order) { 
                                        $current_status = isset($order['Status']) ? $order['Status'] : (isset($order['status']) ? $order['status'] : '');
                                        $status_lower = strtolower($current_status);
                                    ?>
                                    <tr>
                                        <td><?php echo isset($order['client_name']) ? htmlspecialchars($order['client_name']) : 'N/A' ?></td>
                                        <td><?php echo isset($order['OrderDate']) ? htmlspecialchars($order['OrderDate']) : 'N/A' ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                if($status_lower == 'delivered') echo 'success';
                                                elseif($status_lower == 'out for delivery') echo 'info';
                                                elseif($status_lower == 'preparing') echo 'warning';
                                                else echo 'secondary';
                                            ?>">
                                                <?php echo htmlspecialchars($current_status ? $current_status : 'N/A') ?>
                                            </span>
                                        </td>
                                        <td>$<?php echo isset($order['TotalAmount']) ? number_format($order['TotalAmount'], 2) : '0.00' ?></td>
                                        <td>
                                            <a href="#" class="view-details" data-order-id="<?php echo $order['OrderID'] ?>" title="View Order Details">
                                                <i class="fa-solid fa-info-circle text-info"></i>
                                            </a>
                                            <a href="#" class="view-products" data-order-id="<?php echo $order['OrderID'] ?>" title="View Products">
                                                <i class="fa-solid fa-box text-primary"></i>
                                            </a>
                                            <a href="#" class="update-status" data-order-id="<?php echo $order['OrderID'] ?>" data-status="<?php echo htmlspecialchars($current_status) ?>" title="Update Status">
                                                <i class="fa-solid fa-edit text-success"></i>
                                            </a>
                                            <a href="#" class="update-shipping" data-order-id="<?php echo $order['OrderID'] ?>" title="Assign Shipping">
                                                <i class="fa-solid fa-truck text-primary"></i>
                                            </a>
                                            <a href="#" data-order-id="<?php echo $order['OrderID'] ?>" class="delete" title="Delete Order">
                                                <i class="fa fa-trash text-danger"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
            <?php include('common/footer.php') ?>
        </div>
    </div>
    <?php include('common/script.php') ?>
</body>

</html>
<script>
$(document).ready(function() {
    // View Order Details
    $('.view-details').on('click', function(e) {
        e.preventDefault();
        var order_id = $(this).data('order-id');
        
        $.ajax({
            url: 'actions/get_order_details.php',
            type: 'POST',
            dataType: 'json',
            data: { order_id: order_id },
            success: function(response) {
                if (response.status === 'success') {
                    var details = response.data;
                    var html = '<div class="row">';
                    html += '<div class="col-md-6"><strong>Customer Name:</strong> ' + (details.customer_name || 'N/A') + '</div>';
                    html += '<div class="col-md-6"><strong>Email:</strong> ' + (details.email || 'N/A') + '</div>';
                    html += '<div class="col-md-6"><strong>Phone:</strong> ' + (details.phone || 'N/A') + '</div>';
                    html += '<div class="col-md-6"><strong>Shipping Method:</strong> ' + (details.shipping_method || 'N/A') + '</div>';
                    html += '<div class="col-md-12"><strong>Address:</strong> ' + (details.address || 'N/A') + '</div>';
                    html += '<div class="col-md-6"><strong>City:</strong> ' + (details.city || 'N/A') + '</div>';
                    html += '<div class="col-md-6"><strong>Zip Code:</strong> ' + (details.zipcode || 'N/A') + '</div>';
                    html += '<div class="col-md-6"><strong>Shipping Cost:</strong> $' + (parseFloat(details.shipping_cost || 0).toFixed(2)) + '</div>';
                    html += '</div>';
                    
                    $('#orderDetailsContent').html(html);
                    $('#orderDetailsModal').modal('show');
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message || 'Failed to load order details'
                    });
                }
            }
        });
    });

    // View Order Products
    $('.view-products').on('click', function(e) {
        e.preventDefault();
        var order_id = $(this).data('order-id');
        
        $.ajax({
            url: 'actions/get_order_items.php',
            type: 'POST',
            dataType: 'json',
            data: { order_id: order_id },
            success: function(response) {
                if (response.status === 'success') {
                    var items = response.data;
                    var html = '<table class="table table-bordered">';
                    html += '<thead><tr><th>Product</th><th>Price</th><th>Quantity</th><th>Total</th></tr></thead>';
                    html += '<tbody>';
                    
                    var grandTotal = 0;
                    if(items && items.length > 0) {
                        items.forEach(function(item) {
                            // Handle both normalized aliases and legacy column names
                            var price = parseFloat(item.Price || item.price || 0);
                            var qty = parseInt(item.Quantity || item.quantity || 0);
                            var total = parseFloat(item.SubTotal || item.sub_total || (price * qty));
                            grandTotal += total;
                            html += '<tr>';
                            html += '<td>' + (item.ProductName || item.productName || 'N/A') + '</td>';
                            html += '<td>$' + price.toFixed(2) + '</td>';
                            html += '<td>' + qty + '</td>';
                            html += '<td>$' + total.toFixed(2) + '</td>';
                            html += '</tr>';
                        });
                    } else {
                        html += '<tr><td colspan="4" class="text-center">No products found</td></tr>';
                    }
                    
                    html += '<tr><td colspan="3" class="text-end"><strong>Grand Total:</strong></td><td><strong>$' + grandTotal.toFixed(2) + '</strong></td></tr>';
                    html += '</tbody></table>';
                    
                    $('#orderProductsContent').html(html);
                    $('#orderProductsModal').modal('show');
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message || 'Failed to load order products'
                    });
                }
            }
        });
    });

    // Update Status
    $('.update-status').on('click', function(e) {
        e.preventDefault();
        var order_id = $(this).data('order-id');
        var current_status = $(this).data('status');
        
        $('#status_order_id').val(order_id);
        // Set the status value, handling case sensitivity
        var statusLower = current_status.toLowerCase();
        if(statusLower == 'out for delivery') {
            $('#status_select').val('out for delivery');
        } else {
            $('#status_select').val(statusLower);
        }
        $('#updateStatusModal').modal('show');
    });

    $('#updateStatusForm').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            dataType: 'json',
            data: formData,
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: true
                    }).then(function() {
                        window.location.href = 'orders.php';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: response.message || 'Update failed'
                    });
                }
            }
        });
    });

    // Assign Shipping
    $('.update-shipping').on('click', function(e) {
        e.preventDefault();
        var order_id = $(this).data('order-id');
        $('#shipping_order_id').val(order_id);
        $('#updateShippingModal').modal('show');
    });

    $('#updateShippingForm').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            dataType: 'json',
            data: formData,
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: true
                    }).then(function() {
                        window.location.href = 'orders.php';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: response.message || 'Update failed'
                    });
                }
            }
        });
    });

    // Delete Order
    $('#datatablesSimple').on('click', '.delete', function() {
        var order_id = $(this).data('order-id');
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to delete this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'actions/delete_orders.php',
                    type: 'POST',
                    dataType: 'json',
                    data: { order_id: order_id },
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire('Deleted!', 'Order has been deleted.', 'success').then(function() {
                                window.location.href = "orders.php";
                            });
                        } else {
                            Swal.fire('You can not delete this order');
                        }
                    }
                });
            }
        });
    });
});
</script>

