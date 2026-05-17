<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Check if user is logged in
if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
    header('Location: login.php');
    exit;
}
// Check if user is admin - only admins can access users page
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin'){
    header('Location: index.php');
    exit;
}

require_once('class/users.class.php');
$users = new users;
$allusers = $users->getallusers();
?>

<div class="modal fade" id="addmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add User</h5>
                <button type="button" class="btn close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addForm" action="actions/add_users.php" method="POST">
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="basic-addon1" style="width: 150px;">Username</span>
                        </div>
                        <input type="text" class="form-control" placeholder="Username" aria-label="Username"
                            name="username" aria-describedby="basic-addon1" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="basic-addon1" style="width: 150px;">Password</span>
                        </div>
                        <input type="password" class="form-control" placeholder="Password" aria-label="Password"
                            name="pass" aria-describedby="basic-addon1" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="basic-addon1" style="width: 150px;">User Type</span>
                        </div>
                        <select name="user_type" class="form-control" required>
                            <option value="">Select User Type</option>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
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

<div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="updateForm" action="actions/update_users.php" method="POST">
                    <input type="hidden" name="username" id="username" required>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="width: 150px;">Username</span>
                        </div>
                        <input type="text" class="form-control" id="username_display" name="username_display" readonly>
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="width: 150px;">New Password</span>
                        </div>
                        <input type="password" class="form-control" id="pass" name="pass"
                            placeholder="Leave blank to keep current password">
                    </div>

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="width: 150px;">User Type</span>
                        </div>
                        <select name="user_type" id="user_type" class="form-control" required>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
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
                    <h1 class="mt-4">Users</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"> <a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Users</li>
                    </ol>

                    <div align="right" class="mb-4">
                        <button type="button" class="btn btn-primary close" data-bs-toggle="modal"
                            data-bs-target="#addmodal">Add User</button>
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
                                        <th>Username</th>
                                        <th>User Type</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($allusers as $user) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($user['username']) ?></td>
                                        <td><?php echo htmlspecialchars($user['user_type']) ?></td>
                                        <td>
                                            <a data-username="<?php echo htmlspecialchars($user['username']) ?>"
                                                class="delete"><i class="fa fa-trash text-danger"></i></a>
                                            <a href="#" class="edit"
                                                data-username="<?php echo htmlspecialchars($user['username']) ?>"
                                                user_type="<?php echo htmlspecialchars($user['user_type']) ?>"><i
                                                    class="fa-solid fa-pen-to-square text-success"></i></a>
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
                        showConfirmButton: true,
                        customClass: {
                            confirmButton: 'button btn btn-primary'
                        }
                    }).then(function() {
                        window.location.href = 'users.php';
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
        var username = $(this).attr('data-username');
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
                    url: 'actions/delete_users.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        username: username
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire(
                                'Deleted!',
                                'Your file has been deleted.',
                                'success'
                            ).then((result) => {
                                window.location.href = "users.php";
                            })
                        } else {
                            Swal.fire('You can not delete this user')
                        }
                    }
                })
            }
        })
    });

    $('#datatablesSimple').on('click', '.edit', function(e) {
        e.preventDefault();
        var username = $(this).attr('data-username');
        var user_type = $(this).attr('user_type');

        $('#username').val(username);
        $('#username_display').val(username);
        $('#user_type').val(user_type);
        $('#pass').val('');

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
                if (response && response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: true,
                        customClass: {
                            confirmButton: 'button btn btn-primary'
                        }
                    }).then(function() {
                        window.location.href = 'users.php';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: response && response.message ? response.message :
                            'Update failed',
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