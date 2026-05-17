<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Check if user is logged in
if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
    header('Location: login.php');
    exit;
}

require_once('class/products.class.php');
$products = new products;
$allproducts = $products->getallproducts();
$allcategories = $products->getallcategories();

$selectedFilterCategoryId = 0;
if (isset($_GET['filter_category_id'])) {
    $selectedFilterCategoryId = (int)$_GET['filter_category_id'];
    $_SESSION['products_filter_category_id'] = $selectedFilterCategoryId;
} elseif (isset($_SESSION['products_filter_category_id'])) {
    $selectedFilterCategoryId = (int)$_SESSION['products_filter_category_id'];
}

if ($selectedFilterCategoryId < 0) {
    $selectedFilterCategoryId = 0;
}

if ($selectedFilterCategoryId > 0) {
    $allproducts = array_values(array_filter($allproducts, function ($prod) use ($selectedFilterCategoryId) {
        return isset($prod['CategoryID']) && (int)$prod['CategoryID'] === $selectedFilterCategoryId;
    }));
}
?>

<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Product</h5>
                <button type="button" class="btn close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="actions/add_products.php" id="addForm" method="POST" enctype="multipart/form-data">
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="basic-addon1">Product Name</span>
                        </div>
                        <input type="text" class="form-control input-control" placeholder="Name" name="name" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="basic-addon2">Description</span>
                        </div>
                        <input type="text" class="form-control input-control" placeholder="Description" name="description" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="basic-addon2">Price</span>
                        </div>
                        <input type="number" step="0.01" class="form-control input-control" placeholder="Price" name="price" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="basic-addon2">Color</span>
                        </div>
                        <input type="text" class="form-control input-control" placeholder="Color" name="color">
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="basic-addon2">Stock Quantity</span>
                        </div>
                        <input type="number" class="form-control input-control" placeholder="Stock Quantity" name="stock_quantity" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <label class="input-group-text">Category</label>
                        </div>
                        <select name="category_id" id="add_category_id" class="form-control input-control" required>
                            <?php foreach ($allcategories as $item) { ?>
                            <option value="<?php echo $item["CategoryID"] ?>"><?php echo htmlspecialchars($item["Name"]) ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <label class="input-group-text">Subcategory</label>
                        </div>
                        <select name="subcategory_id" id="add_subcategory_id" class="form-control input-control" required>
                            <option value="">Select subcategory</option>
                        </select>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="basic-addon3">Images</span>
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

<?php include('common/head.php') ?>
<style>
.product-image-slider {
    display: flex;
    align-items: center;
    gap: 6px;
}
.product-image-slider .slider-arrow {
    border: 1px solid #ccc;
    background: #fff;
    color: #333;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    cursor: pointer;
    font-size: 12px;
    line-height: 1;
}
.product-image-slider .slider-arrow:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
.product-image-slider .slider-image {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 6px;
}
</style>

<body class="sb-nav-fixed">
    <?php include('common/navbar.php') ?>
    <div id="layoutSidenav">
        <?php include('common/sidebar.php') ?>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Products</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"> <a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Products</li>
                    </ol>

                    <div align="right" class="mb-4">
                        <button type="button" class="btn btn-primary close" data-bs-toggle="modal" data-bs-target="#addModal">Add Products</button>
                    </div>

                    <div class="card mb-3">
                        <div class="card-body py-3">
                            <form method="get" action="" class="row g-2 align-items-end">
                                <div class="col-md-4">
                                    <label class="form-label mb-1">Filter By Category</label>
                                    <select class="form-select" name="filter_category_id" onchange="this.form.submit()">
                                        <option value="0">All Categories</option>
                                        <?php foreach ($allcategories as $cat) { ?>
                                            <option value="<?php echo (int)$cat['CategoryID']; ?>" <?php echo ((int)$selectedFilterCategoryId === (int)$cat['CategoryID']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($cat['Name']); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-auto">
                                    <a href="products.php?filter_category_id=0" class="btn btn-outline-secondary">Reset</a>
                                </div>
                            </form>
                        </div>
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
                                        <th>Product Name</th>
                                        <th>Description</th>
                                        <th>Price</th>
                                        <th>Stock Quantity</th>
                                        <th>Category</th>
                                        <th>Subcategory</th>
                                        <th>Image</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    foreach ($allproducts as $prod) { 
                                        $prod_id = isset($prod['ProductID']) ? $prod['ProductID'] : '';
                                        if(empty($prod_id)) continue;
                                        $image_list = array();
                                        if(isset($prod['ImageNames']) && !empty($prod['ImageNames'])){
                                            $image_list = explode('|||', $prod['ImageNames']);
                                        }
                                    ?>
                                    <tr>
                                        <td><?php echo isset($prod['Name']) ? htmlspecialchars($prod['Name']) : '' ?></td>
                                        <td><?php echo isset($prod['Description']) ? htmlspecialchars($prod['Description']) : '' ?></td>
                                        <td><?php echo isset($prod['Price']) ? htmlspecialchars($prod['Price']) : '' ?></td>
                                        <td><?php echo isset($prod['StockQuantity']) ? htmlspecialchars($prod['StockQuantity']) : '' ?></td>
                                        <td><?php echo isset($prod['CategoryName']) ? htmlspecialchars($prod['CategoryName']) : '' ?></td>
                                        <td><?php echo isset($prod['SubcategoryName']) ? htmlspecialchars($prod['SubcategoryName']) : '' ?></td>
                                        <td>
                                            <?php if(!empty($image_list)) { ?>
                                                <div class="product-image-slider" data-index="0">
                                                    <button type="button" class="slider-arrow slider-prev" <?php echo count($image_list) <= 1 ? 'disabled' : ''; ?>><i class="fa-solid fa-chevron-left"></i></button>
                                                    <img class="slider-image"
                                                         src="assets/img/<?php echo htmlspecialchars($image_list[0]) ?>"
                                                         data-images="<?php echo htmlspecialchars(implode('|||', $image_list), ENT_QUOTES) ?>">
                                                    <button type="button" class="slider-arrow slider-next" <?php echo count($image_list) <= 1 ? 'disabled' : ''; ?>><i class="fa-solid fa-chevron-right"></i></button>
                                                </div>
                                            <?php } else { ?>
                                                No Image
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <a href="#" data-id="<?php echo htmlspecialchars($prod_id) ?>" class="delete"><i class="fa fa-trash text-danger"></i></a>
                                            <a href="update_form_products.php?id=<?php echo htmlspecialchars($prod_id) ?>"><i class="fa-solid fa-pen-to-square text-primary"></i></a>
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
    function loadSubcategories(categoryId, selectedSubcategoryId) {
        if (!categoryId) {
            $('#add_subcategory_id').html('<option value="">Select subcategory</option>');
            return;
        }

        $.ajax({
            url: 'actions/get_subcategories.php',
            type: 'POST',
            dataType: 'json',
            data: { category_id: categoryId },
            success: function(response) {
                var options = '<option value="">Select subcategory</option>';
                if (response.status === 'success' && response.subcategories) {
                    $.each(response.subcategories, function(index, item) {
                        var selected = (selectedSubcategoryId && selectedSubcategoryId == item.SubcategoryID) ? 'selected' : '';
                        options += '<option value="' + item.SubcategoryID + '" ' + selected + '>' + item.Name + '</option>';
                    });
                }
                $('#add_subcategory_id').html(options);
            }
        });
    }

    var initialCategory = $('#add_category_id').val();
    loadSubcategories(initialCategory, '');

    $('#add_category_id').on('change', function() {
        loadSubcategories($(this).val(), '');
    });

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
                        showConfirmButton: true,
                        customClass: {
                            confirmButton: 'button btn btn-primary'
                        }
                    }).then(function() {
                        window.location.href = 'products.php';
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: response.message,
                        showConfirmButton: true,
                        customClass: {
                            confirmButton: 'button btn btn-primary'
                        }
                    });
                }
            }
        });
    });

    $(document).on('click', '#datatablesSimple .delete, #datatablesSimple .delete i', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var $deleteLink = $(this);
        if (!$deleteLink.hasClass('delete')) {
            $deleteLink = $deleteLink.closest('a.delete');
        }
        var pro_id = $deleteLink.attr('data-id');
        if (!pro_id || pro_id === '' || pro_id === undefined || pro_id === null) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Could not get product ID. Please refresh the page and try again.'
            });
            return false;
        }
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
                    url: 'actions/delete_products.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        prod_id: String(pro_id).trim()
                    },
                    success: function(response) {
                        if (response && response.status === 'success') {
                            Swal.fire(
                                'Deleted!',
                                'Your file has been deleted.',
                                'success'
                            ).then(function() {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: (response && response.message) ? response.message : 'You can not delete this product'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred while deleting the product. Please try again.'
                        });
                    }
                });
            }
        });
        return false;
    });

    $(document).on('click', '.slider-prev, .slider-next', function() {
        var $slider = $(this).closest('.product-image-slider');
        var $img = $slider.find('.slider-image');
        var imagesRaw = $img.attr('data-images');
        if (!imagesRaw) return;

        var images = imagesRaw.split('|||');
        if (images.length <= 1) return;

        var currentIndex = parseInt($slider.attr('data-index'), 10);
        if (isNaN(currentIndex)) currentIndex = 0;

        if ($(this).hasClass('slider-next')) {
            currentIndex = (currentIndex + 1) % images.length;
        } else {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
        }

        $slider.attr('data-index', currentIndex);
        $img.attr('src', 'assets/img/' + images[currentIndex]);
    });
});
</script>

