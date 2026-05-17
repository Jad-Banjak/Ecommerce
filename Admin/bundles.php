<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Check if user is logged in
if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
    header('Location: login.php');
    exit;
}

require_once('class/bundles.class.php');
$bundles = new bundles;
$allbundles = $bundles->getallbundles();
$allproducts = $bundles->getallproductswithcategories();
require_once('class/bundleitems.class.php');
$bundleitems = new bundleitems;
?>

<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Bundle</h5>
                <button type="button" class="btn close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="actions/add_bundles.php" id="addForm" method="POST" enctype="multipart/form-data">
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Bundle Name</span>
                        </div>
                        <input type="text" class="form-control input-control" placeholder="Bundle Name" name="name" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Bundle Price</span>
                        </div>
                        <input type="number" step="0.01" class="form-control input-control" placeholder="Bundle Price" name="bundle_price" required>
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
                            <label class="input-group-text">Products (Select at least 2)</label>
                        </div>
                        <select name="products[]" id="products_select" class="form-control input-control" multiple size="8" required>
                            <?php 
                            $current_category = '';
                            foreach ($allproducts as $item) { 
                                $cat_name = isset($item['CategoryName']) && !empty($item['CategoryName']) ? $item['CategoryName'] : 'Uncategorized';
                                if($current_category != $cat_name) {
                                    if($current_category != '') echo '</optgroup>';
                                    echo '<optgroup label="' . htmlspecialchars($cat_name) . '">';
                                    $current_category = $cat_name;
                                }
                            ?>
                            <option value="<?php echo $item["ProductID"] ?>"><?php echo htmlspecialchars($item["Name"]) ?> - $<?php echo htmlspecialchars($item["Price"]) ?></option>
                            <?php } ?>
                            <?php if($current_category != '') echo '</optgroup>'; ?>
                        </select>
                        <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple products. Minimum 2 products required.</small>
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
                <h5 class="modal-title" id="exampleModalLabel">Update Bundle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="updateForm" action="actions/update_bundles.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="bundle_id" id="bundle_id" required>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Bundle Name</span>
                        </div>
                        <input type="text" class="form-control input-control" id="name" name="name" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Bundle Price</span>
                        </div>
                        <input type="number" step="0.01" class="form-control input-control" id="bundle_price" name="bundle_price" required>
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
                            <label class="input-group-text">Products (Select at least 2)</label>
                        </div>
                        <select name="products[]" id="products_select_update" class="form-control input-control" multiple size="8" required>
                            <?php 
                            $current_category = '';
                            foreach ($allproducts as $item) { 
                                $cat_name = isset($item['CategoryName']) && !empty($item['CategoryName']) ? $item['CategoryName'] : 'Uncategorized';
                                if($current_category != $cat_name) {
                                    if($current_category != '') echo '</optgroup>';
                                    echo '<optgroup label="' . htmlspecialchars($cat_name) . '">';
                                    $current_category = $cat_name;
                                }
                            ?>
                            <option value="<?php echo $item["ProductID"] ?>"><?php echo htmlspecialchars($item["Name"]) ?> - $<?php echo htmlspecialchars($item["Price"]) ?></option>
                            <?php } ?>
                            <?php if($current_category != '') echo '</optgroup>'; ?>
                        </select>
                        <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple products. Minimum 2 products required.</small>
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
                    <h1 class="mt-4">Bundles</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"> <a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Bundles</li>
                    </ol>

                    <div align="right" class="mb-4">
                        <button type="button" class="btn btn-primary close" data-bs-toggle="modal" data-bs-target="#addModal">Add Bundle</button>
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
                                        <th>Bundle Name</th>
                                        <th>Bundle Price</th>
                                        <th>Image</th>
                                        <th>Products</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Is Active</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($allbundles as $bundle) { 
                                        $bundle_products = $bundleitems->getbundleitemsbybundle($bundle['BundleID']);
                                        $bundle_image = isset($bundle['BundleImage']) ? $bundle['BundleImage'] : '';
                                        if ($bundle_image === '' && !empty($bundle_products) && is_array($bundle_products) && isset($bundle_products[0]['ProductID'])) {
                                            $product_images = $bundles->getimages($bundle_products[0]['ProductID']);
                                            if (!empty($product_images) && is_array($product_images) && isset($product_images[0]['Name_product'])) {
                                                $bundle_image = $product_images[0]['Name_product'];
                                            }
                                        }
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($bundle['Name']) ?></td>
                                        <td><?php echo htmlspecialchars($bundle['BundlePrice']) ?></td>
                                        <td>
                                            <?php if(!empty($bundle_image)) { ?>
                                                <img src="assets/img/<?php echo htmlspecialchars($bundle_image) ?>" height="60" width="60" style="object-fit: cover; border-radius: 6px;">
                                            <?php } else { ?>
                                                No Image
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <?php 
                                            if(!empty($bundle_products) && is_array($bundle_products)) {
                                                $product_names = array();
                                                foreach($bundle_products as $bp) {
                                                    $product_names[] = htmlspecialchars($bp['ProductName']);
                                                }
                                                echo implode(', ', $product_names);
                                            } else {
                                                echo 'No products';
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($bundle['StartDate']) ?></td>
                                        <td><?php echo htmlspecialchars($bundle['EndDate']) ?></td>
                                        <td><?php echo $bundle['IsActive'] == 1 ? 'Yes' : 'No' ?></td>
                                        <td>
                                            <a href="#" data-id="<?php echo $bundle['BundleID'] ?>" class="delete"><i class="fa fa-trash text-danger"></i></a>
                                            <a href="#" class="edit" data-id="<?php echo $bundle['BundleID'] ?>" 
                                               name="<?php echo htmlspecialchars($bundle['Name']) ?>" 
                                               price="<?php echo $bundle['BundlePrice'] ?>" 
                                               start_date="<?php echo $bundle['StartDate'] ?>" 
                                               end_date="<?php echo $bundle['EndDate'] ?>" 
                                               is_active="<?php echo $bundle['IsActive'] ?>"
                                               products="<?php echo !empty($bundle_products) ? implode(',', array_column($bundle_products, 'ProductID')) : '' ?>">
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
    // Validate at least 2 products selected
    $('#addForm').submit(function(e) {
        e.preventDefault();
        var selectedProducts = $('#products_select').val();
        if(!selectedProducts || selectedProducts.length < 2) {
            Swal.fire({
                icon: 'warning',
                title: 'Please select at least 2 products',
                showConfirmButton: true
            });
            return false;
        }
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
                        window.location.href = 'bundles.php';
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
        var bundle_id = $(this).attr('data-id');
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
                    url: 'actions/delete_bundles.php',
                    type: 'POST',
                    dataType: 'json',
                    data: { bundle_id: bundle_id },
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire('Deleted!', 'Your file has been deleted.', 'success').then(function() {
                                window.location.href = "bundles.php";
                            });
                        } else {
                            Swal.fire('You can not delete this bundle');
                        }
                    }
                });
            }
        });
    });

    $('#datatablesSimple').on('click', '.edit', function(e) {
        e.preventDefault();
        $('#bundle_id').val($(this).attr('data-id'));
        $('#name').val($(this).attr('name'));
        $('#bundle_price').val($(this).attr('price'));
        $('#start_date').val($(this).attr('start_date'));
        $('#end_date').val($(this).attr('end_date'));
        $('#is_active').val($(this).attr('is_active'));
        
        // Pre-select products
        var products = $(this).attr('products');
        if(products && products != '') {
            var productArray = products.split(',');
            $('#products_select_update').val(productArray);
        } else {
            $('#products_select_update').val([]);
        }
        
        $('#updateModal').modal('show');
    });

    $('#updateForm').submit(function(e) {
        e.preventDefault();
        var selectedProducts = $('#products_select_update').val();
        if(!selectedProducts || selectedProducts.length < 2) {
            Swal.fire({
                icon: 'warning',
                title: 'Please select at least 2 products',
                showConfirmButton: true
            });
            return false;
        }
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
                        window.location.href = 'bundles.php';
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

