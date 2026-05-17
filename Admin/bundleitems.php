<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Check if user is logged in
if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
    header('Location: login.php');
    exit;
}

require_once('class/bundleitems.class.php');
$bundleitems = new bundleitems;
$allbundleitems = $bundleitems->getallbundleitems();
$allbundles = $bundleitems->getallbundles();
$allproducts = $bundleitems->getallproducts();
?>

<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Bundle Item</h5>
                <button type="button" class="btn close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="actions/add_bundleitems.php" id="addForm" method="POST">
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <label class="input-group-text">Bundle</label>
                        </div>
                        <select name="bundle_id" class="form-control input-control" required>
                            <?php foreach ($allbundles as $item) { ?>
                            <option value="<?php echo $item["BundleID"] ?>"><?php echo htmlspecialchars($item["Name"]) ?></option>
                            <?php } ?>
                        </select>
                    </div>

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
                            <span class="input-group-text">Quantity</span>
                        </div>
                        <input type="number" class="form-control input-control" placeholder="Quantity" name="quantity" required>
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
                <h5 class="modal-title" id="exampleModalLabel">Update Bundle Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="updateForm" action="actions/update_bundleitems.php" method="POST">
                    <input type="hidden" name="item_id" id="item_id" required>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <label class="input-group-text">Bundle</label>
                        </div>
                        <select name="bundle_id" id="bundle_id" class="form-control input-control" required>
                            <?php foreach ($allbundles as $item) { ?>
                            <option value="<?php echo $item["BundleID"] ?>"><?php echo htmlspecialchars($item["Name"]) ?></option>
                            <?php } ?>
                        </select>
                    </div>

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
                            <span class="input-group-text">Quantity</span>
                        </div>
                        <input type="number" class="form-control input-control" id="quantity" name="quantity" required>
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
                    <h1 class="mt-4">Bundle Items</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"> <a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Bundle Items</li>
                    </ol>

                    <div align="right" class="mb-4">
                        <button type="button" class="btn btn-primary close" data-bs-toggle="modal" data-bs-target="#addModal">Add Bundle Item</button>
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
                                        <th>Product Name</th>
                                        <th>Quantity</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($allbundleitems as $item) { ?>
                                    <tr>
                                        <td><?php echo isset($item['BundleName']) ? htmlspecialchars($item['BundleName']) : '' ?></td>
                                        <td><?php echo isset($item['ProductName']) ? htmlspecialchars($item['ProductName']) : '' ?></td>
                                        <td><?php echo isset($item['Quantity']) ? htmlspecialchars($item['Quantity']) : '' ?></td>
                                        <td>
                                            <a href="#" data-id="<?php echo $item['BundleItemID'] ?>" class="delete"><i class="fa fa-trash text-danger"></i></a>
                                            <a href="#" class="edit" data-id="<?php echo $item['BundleItemID'] ?>" 
                                               bundle_id="<?php echo $item['BundleID'] ?>" 
                                               product_id="<?php echo $item['ProductID'] ?>" 
                                               quantity="<?php echo $item['Quantity'] ?>">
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
                        window.location.href = 'bundleitems.php';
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
        var item_id = $(this).attr('data-id');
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
                    url: 'actions/delete_bundleitems.php',
                    type: 'POST',
                    dataType: 'json',
                    data: { item_id: item_id },
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire('Deleted!', 'Your file has been deleted.', 'success').then(function() {
                                window.location.href = "bundleitems.php";
                            });
                        } else {
                            Swal.fire('You can not delete this bundle item');
                        }
                    }
                });
            }
        });
    });

    $('#datatablesSimple').on('click', '.edit', function(e) {
        e.preventDefault();
        $('#item_id').val($(this).attr('data-id'));
        $('#bundle_id').val($(this).attr('bundle_id'));
        $('#product_id').val($(this).attr('product_id'));
        $('#quantity').val($(this).attr('quantity'));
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
                        window.location.href = 'bundleitems.php';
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

