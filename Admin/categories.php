<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Check if user is logged in
if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
    header('Location: login.php');
    exit;
}

require_once('class/categories.class.php');
$category = new categories;
$allcategories = $category->getallcategories();
?>

<div class="modal fade" id="addmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Categories</h5>
                <button type="button" class="btn close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addForm" action="actions/add_categories.php" method="POST" enctype="multipart/form-data">
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="basic-addon1" style="width: 150px;">Category Name</span>
                        </div>
                        <input type="text" class="form-control" placeholder="Category Name" aria-label="Category Name" name="name" aria-describedby="basic-addon1" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="width: 150px;">Subcategories</span>
                        </div>
                        <input type="text" class="form-control" placeholder="Mac, Lenovo, Asus" aria-label="Subcategories" name="subcategories" aria-describedby="basic-addon1">
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="width: 150px;">Image</span>
                        </div>
                        <input type="file" class="form-control" name="image" accept=".jpg,.jpeg,.png">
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
                <h5 class="modal-title" id="exampleModalLabel">Update Categories</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="updateForm" action="actions/update_categories.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="cat_id" id="cat_id" required>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="width: 150px;">Category Name</span>
                        </div>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="width: 150px;">Subcategories</span>
                        </div>
                        <input type="text" class="form-control" id="subcategories" name="subcategories" placeholder="Mac, Lenovo, Asus">
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="width: 150px;">Image</span>
                        </div>
                        <input type="file" class="form-control" id="image" name="image" accept=".jpg,.jpeg,.png">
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
                    <h1 class="mt-4">Categories</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"> <a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Categories</li>
                    </ol>

                    <div align="right" class="mb-4">
                        <button type="button" class="btn btn-primary close" data-bs-toggle="modal" data-bs-target="#addmodal">Add Categories</button>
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
                                        <th>Category Name</th>
                                        <th>Image</th>
                                        <th>Subcategories</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($allcategories as $cat) { ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($cat['Name']) ?></td>
                                            <td>
                                                <?php if(isset($cat['ImageName']) && !empty($cat['ImageName'])) { ?>
                                                    <img src="assets/img/<?php echo htmlspecialchars($cat['ImageName']) ?>" height="60" width="60" style="object-fit: cover; border-radius: 6px;">
                                                <?php } else { ?>
                                                    No Image
                                                <?php } ?>
                                            </td>
                                            <td><?php echo htmlspecialchars(isset($cat['Subcategories']) ? $cat['Subcategories'] : '') ?></td>
                                            <td>
                                                <a data-id="<?php echo $cat['CategoryID'] ?>" class="delete"><i class="fa fa-trash text-danger"></i></a>
                                                <a href="#" class="edit" data-id="<?php echo $cat['CategoryID'] ?>" name="<?php echo htmlspecialchars($cat['Name']) ?>" subcats="<?php echo htmlspecialchars(isset($cat['Subcategories']) ? $cat['Subcategories'] : '') ?>" image_name="<?php echo htmlspecialchars(isset($cat['ImageName']) ? $cat['ImageName'] : '') ?>"><i class="fa-solid fa-pen-to-square text-success"></i></a>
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
                            showConfirmButton: true,
                            customClass: {
                                confirmButton: 'button btn btn-primary'
                            }
                        }).then(function() {
                            window.location.href = 'categories.php';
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

        $('#datatablesSimple').on('click', '.delete', function() {
            var cat_id = $(this).attr('data-id');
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
                        url: 'actions/delete_categories.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            cat_id: cat_id
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.fire(
                                    'Deleted!',
                                    'Your file has been deleted.',
                                    'success'
                                ).then((result) => {
                                    window.location.href = "categories.php";
                                })
                            } else {
                                Swal.fire('You can not delete this category')
                            }
                        }
                    })
                }
            })
        });

        $('#datatablesSimple').on('click', '.edit', function(e) {
            e.preventDefault();
            var cat_id = $(this).attr('data-id');
            var cat_name = $(this).attr('name');
            var subcats = $(this).attr('subcats');
            
            $('#cat_id').val(cat_id);
            $('#name').val(cat_name);
            $('#subcategories').val(subcats);
            
            $('#updateModal').modal('show');
        });

        $('#updateForm').submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                dataType: 'json',
                processData: false,
                contentType: false,
                data: formData,
                success: function(response) {
                    if (response && response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: response.message,
                            showConfirmButton: true,
                            customClass: {
                                confirmButton: 'button btn btn-primary'
                            }
                        }).then(function() {
                            window.location.href = 'categories.php';
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: response && response.message ? response.message : 'Update failed',
                            showConfirmButton: true,
                            customClass: {
                                confirmButton: 'button btn btn-primary'
                            }
                        });
                    }
                }
            });
        });
    });
</script>

