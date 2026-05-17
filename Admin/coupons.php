<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Check if user is logged in
if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
    header('Location: login.php');
    exit;
}

require_once('class/coupons.class.php');
$coupons = new coupons;
$allcoupons = $coupons->getallcoupons();
$allproducts = $coupons->getallproducts();
?>

<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Coupon</h5>
                <button type="button" class="btn close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="actions/add_coupons.php" id="addForm" method="POST">
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Coupon Code</span>
                        </div>
                        <input type="text" class="form-control input-control" placeholder="Coupon Code" name="coupon_code" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Discount Percentage</span>
                        </div>
                        <input type="number" step="0.01" class="form-control input-control" placeholder="Discount %" name="discount_percentage" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Expiry Date</span>
                        </div>
                        <input type="date" class="form-control input-control" name="expiry_date" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Usage Limit</span>
                        </div>
                        <input type="number" min="0" class="form-control input-control" placeholder="Usage Limit" name="usage_limit" value="0" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Is Active</span>
                        </div>
                        <select name="is_active" class="form-control input-control" required>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <label class="input-group-text">Product</label>
                        </div>
                        <select name="product_id" class="form-control input-control">
                            <option value="">Select Product (Optional)</option>
                            <?php foreach ($allproducts as $item) { ?>
                            <option value="<?php echo $item["ProductID"] ?>"><?php echo htmlspecialchars($item["Name"]) ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-danger">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update Coupon</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="updateForm" action="actions/update_coupons.php" method="POST">
                    <input type="hidden" name="coupon_id" id="coupon_id" required>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Coupon Code</span>
                        </div>
                        <input type="text" class="form-control input-control" id="coupon_code" name="coupon_code" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Discount Percentage</span>
                        </div>
                        <input type="number" step="0.01" class="form-control input-control" id="discount_percentage" name="discount_percentage" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Expiry Date</span>
                        </div>
                        <input type="date" class="form-control input-control" id="expiry_date" name="expiry_date" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Usage Limit</span>
                        </div>
                        <input type="number" min="0" class="form-control input-control" id="usage_limit" name="usage_limit" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Is Active</span>
                        </div>
                        <select name="is_active" id="is_active" class="form-control input-control" required>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <label class="input-group-text">Product</label>
                        </div>
                        <select name="product_id" id="product_id" class="form-control input-control">
                            <option value="">Select Product (Optional)</option>
                            <?php foreach ($allproducts as $item) { ?>
                            <option value="<?php echo $item["ProductID"] ?>"><?php echo htmlspecialchars($item["Name"]) ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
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
                    <h1 class="mt-4">Coupons</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"> <a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Coupons</li>
                    </ol>

                    <div align="right" class="mb-4">
                        <button type="button" class="btn btn-primary close" data-bs-toggle="modal" data-bs-target="#addModal">Add Coupon</button>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-table me-1"></i>
                            DataTable Example
                        </div>
                        <div class="card-body">
                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th>Coupon Code</th>
                                        <th>Discount %</th>
                                        <th>Expiry Date</th>
                                        <th>Usage Limit</th>
                                        <th>Is Active</th>
                                        <th>Product</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($allcoupons as $coupon) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($coupon['CouponCode']) ?></td>
                                        <td><?php echo htmlspecialchars($coupon['DiscountPercentage']) ?>%</td>
                                        <td><?php echo htmlspecialchars($coupon['ExpiryDate']) ?></td>
                                        <td><?php echo isset($coupon['UsageLimit']) ? htmlspecialchars($coupon['UsageLimit']) : '0' ?></td>
                                        <td><?php echo $coupon['IsActive'] == 1 ? 'Yes' : 'No' ?></td>
                                        <td><?php echo isset($coupon['ProductName']) ? htmlspecialchars($coupon['ProductName']) : 'N/A' ?></td>
                                        <td>
                                            <a href="#" data-id="<?php echo $coupon['CouponID'] ?>" class="delete"><i class="fa fa-trash text-danger"></i></a>
                                            <a href="#" class="edit" data-id="<?php echo $coupon['CouponID'] ?>" 
                                               code="<?php echo htmlspecialchars($coupon['CouponCode']) ?>" 
                                               discount="<?php echo $coupon['DiscountPercentage'] ?>" 
                                               expiry="<?php echo $coupon['ExpiryDate'] ?>" 
                                               usage_limit="<?php echo isset($coupon['UsageLimit']) ? $coupon['UsageLimit'] : '0' ?>"
                                               is_active="<?php echo $coupon['IsActive'] ?>" 
                                               product_id="<?php echo isset($coupon['ProductID']) ? $coupon['ProductID'] : '' ?>">
                                                <i class="fa-solid fa-pen-to-square text-success"></i>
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
    $('#addForm').submit(function(e) {
        e.preventDefault();
        var form = $(this).serialize();
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            dataType: 'json',
            data: form,
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: true
                    }).then(function() {
                        window.location.href = 'coupons.php';
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: response.message,
                        showConfirmButton: true
                    });
                }
            }
        });
    });

    $('#datatablesSimple').on('click', '.delete', function() {
        var coupon_id = $(this).attr('data-id');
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
                    url: 'actions/delete_coupons.php',
                    type: 'POST',
                    dataType: 'json',
                    data: { coupon_id: coupon_id },
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire('Deleted!', 'Your file has been deleted.', 'success').then(function() {
                                window.location.href = "coupons.php";
                            });
                        } else {
                            Swal.fire('You can not delete this coupon');
                        }
                    }
                });
            }
        });
    });

    $('#datatablesSimple').on('click', '.edit', function(e) {
        e.preventDefault();
        $('#coupon_id').val($(this).attr('data-id'));
        $('#coupon_code').val($(this).attr('code'));
        $('#discount_percentage').val($(this).attr('discount'));
        $('#expiry_date').val($(this).attr('expiry'));
        $('#usage_limit').val($(this).attr('usage_limit') || 0);
        $('#is_active').val($(this).attr('is_active'));
        $('#product_id').val($(this).attr('product_id') || '');
        $('#updateModal').modal('show');
    });

    $('#updateForm').submit(function(e) {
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
                        window.location.href = 'coupons.php';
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
});
</script>

