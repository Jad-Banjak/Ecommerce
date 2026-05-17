<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Check if user is logged in
if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
    header('Location: login.php');
    exit;
}

require_once("class/products.class.php");

$products_id = isset($_GET['id']) ? trim($_GET['id']) : '';
$error_message = null;
$product = null;
$allcategories = [];
$allsubcategories = [];
$allimages = [];

if (empty($products_id) || !is_numeric($products_id)) {
    $error_message = "No valid product ID provided.";
} else {
    $products = new products();
    
    try {
        $allcategories = $products->getallcategories();
        $product_data = $products->getproducts($products_id);
        
        if (empty($product_data) || !is_array($product_data)) {
            $error_message = "Product not found.";
        } else {
            $product = $product_data;
            $allsubcategories = $products->getsubcategoriesbycategory($product['CategoryID']);
            $allimages = $products->getimages($products_id);
        }

        if (!is_array($allcategories)) $allcategories = [];
        if (!is_array($allsubcategories)) $allsubcategories = [];
        if (!is_array($allimages)) $allimages = [];
    } catch (Exception $e) {
        $error_message = "Error loading product: " . $e->getMessage();
    }
}
?>
<?php include('common/head.php') ?>

<body class="sb-nav-fixed">
    <?php include('common/navbar.php') ?>
    <div id="layoutSidenav">
        <?php include('common/sidebar.php') ?>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Update Product</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"> <a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item"> <a href="products.php">Products</a></li>
                        <li class="breadcrumb-item active">Update Product</li>
                    </ol>

                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Update Product</h5>
                        </div>

                        <div class="card-body">

                            <?php if ($product === null) { ?>
                            <div class="alert alert-danger">
                                <h5>Product Not Found</h5>
                                <p><?php echo htmlspecialchars($error_message); ?></p>
                                <br>
                                <a href="products.php" class="btn btn-primary">Back to Products</a>
                            </div>
                            <?php } else { ?>

                            <form action="" id="updateForm" method="POST" enctype="multipart/form-data">

                                <input type="hidden" name="id"
                                    value="<?php echo isset($product['ProductID']) ? htmlspecialchars($product['ProductID']) : '' ?>">

                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="form-label">Product Name</label>
                                        <input type="text" class="form-control" name="name"
                                            value="<?php echo isset($product['Name']) ? htmlspecialchars($product['Name']) : '' ?>"
                                            required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Description</label>
                                        <input type="text" class="form-control" name="description"
                                            value="<?php echo isset($product['Description']) ? htmlspecialchars($product['Description']) : '' ?>">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Category</label>
                                        <select name="category_id" id="edit_category_id" class="form-select" required>
                                            <?php foreach ($allcategories as $item) { ?>
                                            <option value="<?php echo $item["CategoryID"] ?>"
                                                <?php echo (isset($product['CategoryID']) && $item["CategoryID"] == $product["CategoryID"]) ? "selected" : ""; ?>>
                                                <?php echo htmlspecialchars($item["Name"]) ?>
                                            </option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Subcategory</label>
                                        <select name="subcategory_id" id="edit_subcategory_id" class="form-select"
                                            required>
                                            <option value="">Select subcategory</option>
                                            <?php foreach ($allsubcategories as $item) { ?>
                                            <option value="<?php echo $item["SubcategoryID"] ?>"
                                                <?php echo (isset($product['SubcategoryID']) && $item["SubcategoryID"] == $product["SubcategoryID"]) ? "selected" : ""; ?>>
                                                <?php echo htmlspecialchars($item["Name"]) ?>
                                            </option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Price</label>
                                        <input type="number" step="0.01" class="form-control" name="price"
                                            value="<?php echo isset($product['Price']) ? htmlspecialchars($product['Price']) : '' ?>"
                                            required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Color</label>
                                        <input type="text" class="form-control" name="color"
                                            value="<?php echo isset($product['Color']) ? htmlspecialchars($product['Color']) : '' ?>">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Stock Quantity</label>
                                        <input type="number" class="form-control" name="stock_quantity"
                                            value="<?php echo isset($product['StockQuantity']) ? htmlspecialchars($product['StockQuantity']) : '' ?>"
                                            required>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Upload New Images</label>
                                        <input type="file" class="form-control" name="images[]" multiple>
                                    </div>

                                </div>

                                <hr class="my-4">
                                <h6>Current Images</h6>

                                <div class="row">
                                    <?php if (!empty($allimages) && is_array($allimages)) { 
                                        foreach ($allimages as $row) { ?>
                                    <div class="col-md-3 col-sm-4 col-6 mb-4 text-center position-relative">
                                        <span class="delete_img text-danger"
                                            data-id="<?php echo isset($row['ImageID']) ? htmlspecialchars($row['ImageID']) : '' ?>"
                                            style="position:absolute; top:5px; right:10px; cursor:pointer;">
                                            <i class="fa-solid fa-trash"></i>
                                        </span>
                                        <img src="assets/img/<?php echo isset($row['Name_product']) ? htmlspecialchars($row['Name_product']) : '' ?>"
                                            class="img-thumbnail" style="height:180px; object-fit:cover;">
                                    </div>
                                    <?php } 
                                    } else { ?>
                                    <div class="col-12">
                                        <p class="text-muted">No images available for this product.</p>
                                    </div>
                                    <?php } ?>
                                </div>

                                <div class="text-end mt-4">
                                    <a href="products.php" class="btn btn-secondary me-2">Cancel</a>
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="fa-solid fa-save me-1"></i> Save Changes
                                    </button>
                                </div>

                            </form>

                            <?php } ?>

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
    function loadSubcategories(categoryId, selectedSubcategoryId) {
        if (!categoryId) {
            $('#edit_subcategory_id').html('<option value="">Select subcategory</option>');
            return;
        }

        $.ajax({
            url: 'actions/get_subcategories.php',
            type: 'POST',
            dataType: 'json',
            data: {
                category_id: categoryId
            },
            success: function(response) {
                var options = '<option value="">Select subcategory</option>';
                if (response.status === 'success' && response.subcategories) {
                    $.each(response.subcategories, function(index, item) {
                        var selected = (selectedSubcategoryId && selectedSubcategoryId ==
                            item.SubcategoryID) ? 'selected' : '';
                        options += '<option value="' + item.SubcategoryID + '" ' +
                            selected + '>' + item.Name + '</option>';
                    });
                }
                $('#edit_subcategory_id').html(options);
            }
        });
    }

    $('#edit_category_id').on('change', function() {
        loadSubcategories($(this).val(), '');
    });

    $('.delete_img').on('click', function() {
        var id = $(this).data('id');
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
                    cache: false,
                    type: 'POST',
                    data: {
                        image_id: id
                    },
                    url: 'actions/image_delete.php',
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire(
                                'Deleted!',
                                'Your file has been deleted.',
                                'success'
                            ).then((result) => {
                                window.location.href =
                                    "update_form_products.php?id=<?php echo $products_id ?>";
                            })
                        } else {
                            Swal.fire('You can not delete this image')
                        }
                    }
                });
            }
        })
    })

    $('#updateForm').submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);

        $.ajax({
            url: "actions/update_products.php",
            type: 'POST',
            dataType: 'json',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: true,
                        customClass: {
                            confirmButton: 'button btn btn-primary app_style'
                        }
                    }).then(function() {
                        window.location.href = 'products.php';
                    });
                } else if (response.status === 'error') {
                    Swal.fire({
                        icon: 'warning',
                        title: response.message,
                        showConfirmButton: true,
                        customClass: {
                            confirmButton: 'button btn btn-primary app_style'
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Something went wrong!'
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while updating the product.'
                });
            }
        });
    });
});
</script>