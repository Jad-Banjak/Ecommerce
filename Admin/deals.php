<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Check if user is logged in
if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
    header('Location: login.php');
    exit;
}

require_once('class/deals.class.php');
$deals = new deals;
$alldeals = $deals->getalldeals();
$allproducts = $deals->getallproducts();
?>

<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Deal</h5>
                <button type="button" class="btn close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="actions/add_deals.php" id="addForm" method="POST" enctype="multipart/form-data">
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <label class="input-group-text">Product</label>
                        </div>
                        <select name="product_id" class="form-control input-control" required>
                            <?php foreach ($allproducts as $item) { ?>
                            <option value="<?php echo $item["ProductID"] ?>"><?php echo htmlspecialchars($item["Name"]) ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Discount Percentage</span>
                        </div>
                        <input type="number" step="0.01" class="form-control input-control" placeholder="Discount %" name="discount_percentage" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Start Date</span>
                        </div>
                        <input type="date" class="form-control input-control" name="start_date" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">End Date</span>
                        </div>
                        <input type="date" class="form-control input-control" name="end_date" required>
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
                            <span class="input-group-text">Images</span>
                        </div>
                        <input type="file" class="form-control input-control" name="images[]" multiple>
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
                <h5 class="modal-title" id="exampleModalLabel">Update Deal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="updateForm" action="actions/update_deals.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="deal_id" id="deal_id" required>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <label class="input-group-text">Product</label>
                        </div>
                        <select name="product_id" id="product_id" class="form-control input-control" required>
                            <?php foreach ($allproducts as $item) { ?>
                            <option value="<?php echo $item["ProductID"] ?>"><?php echo htmlspecialchars($item["Name"]) ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Discount Percentage</span>
                        </div>
                        <input type="number" step="0.01" class="form-control input-control" id="discount_percentage" name="discount_percentage" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Start Date</span>
                        </div>
                        <input type="date" class="form-control input-control" id="start_date" name="start_date" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">End Date</span>
                        </div>
                        <input type="date" class="form-control input-control" id="end_date" name="end_date" required>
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
                            <span class="input-group-text">Add Images</span>
                        </div>
                        <input type="file" class="form-control input-control" name="images[]" multiple>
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
                    <h1 class="mt-4">Deals</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"> <a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Deals</li>
                    </ol>

                    <div align="right" class="mb-4">
                        <button type="button" class="btn btn-primary close" data-bs-toggle="modal" data-bs-target="#addModal">Add Deal</button>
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
                                        <th>Product</th>
                                        <th>Image</th>
                                        <th>Discount %</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Is Active</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($alldeals as $deal) { ?>
                                    <tr>
                                        <td><?php echo isset($deal['ProductName']) ? htmlspecialchars($deal['ProductName']) : '' ?></td>
                                        <td>
                                            <?php if(isset($deal['ProductImage']) && !empty($deal['ProductImage'])) { ?>
                                                <img src="assets/img/<?php echo htmlspecialchars($deal['ProductImage']) ?>" height="60" width="60" style="object-fit: cover; border-radius: 6px;">
                                            <?php } else { ?>
                                                No Image
                                            <?php } ?>
                                        </td>
                                        <td><?php echo isset($deal['DiscountPercentage']) ? htmlspecialchars($deal['DiscountPercentage']) : '' ?>%</td>
                                        <td><?php echo isset($deal['StartDate']) ? htmlspecialchars($deal['StartDate']) : '' ?></td>
                                        <td><?php echo isset($deal['EndDate']) ? htmlspecialchars($deal['EndDate']) : '' ?></td>
                                        <td><?php echo isset($deal['IsActive']) && $deal['IsActive'] == 1 ? 'Yes' : 'No' ?></td>
                                        <td>
                                            <a href="#" data-id="<?php echo $deal['DealID'] ?>" class="delete"><i class="fa fa-trash text-danger"></i></a>
                                            <a href="#" class="edit" data-id="<?php echo $deal['DealID'] ?>" 
                                               product_id="<?php echo $deal['ProductID'] ?>" 
                                               discount="<?php echo $deal['DiscountPercentage'] ?>" 
                                               start_date="<?php echo $deal['StartDate'] ?>" 
                                               end_date="<?php echo $deal['EndDate'] ?>" 
                                               is_active="<?php echo $deal['IsActive'] ?>">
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
                        title: response.message,
                        showConfirmButton: true
                    }).then(function() {
                        window.location.href = 'deals.php';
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
        var deal_id = $(this).attr('data-id');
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
                    url: 'actions/delete_deals.php',
                    type: 'POST',
                    dataType: 'json',
                    data: { deal_id: deal_id },
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire('Deleted!', 'Your file has been deleted.', 'success').then(function() {
                                window.location.href = "deals.php";
                            });
                        } else {
                            Swal.fire('You can not delete this deal');
                        }
                    }
                });
            }
        });
    });

    $('#datatablesSimple').on('click', '.edit', function(e) {
        e.preventDefault();
        $('#deal_id').val($(this).attr('data-id'));
        $('#product_id').val($(this).attr('product_id'));
        $('#discount_percentage').val($(this).attr('discount'));
        $('#start_date').val($(this).attr('start_date'));
        $('#end_date').val($(this).attr('end_date'));
        $('#is_active').val($(this).attr('is_active'));
        $('#updateModal').modal('show');
    });

    $('#updateForm').submit(function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: true
                    }).then(function() {
                        window.location.href = 'deals.php';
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

