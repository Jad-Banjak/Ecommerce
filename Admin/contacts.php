<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
    header('Location: login.php');
    exit;
}

require_once('class/contacts.class.php');
$contacts = new contacts;
$allcontacts = $contacts->getallcontacts();
?>

<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Contact</h5>
                <button type="button" class="btn close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="actions/add_contacts.php" id="addForm" method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Logo</label>
                            <input type="file" class="form-control" name="logo" accept=".jpg,.jpeg,.png">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Call Us (Phone Number)</label>
                            <input type="text" class="form-control" name="call_us" placeholder="+961 71 234 567" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address" placeholder="Beirut, Lebanon" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Instagram</label>
                            <input type="text" class="form-control" name="instagram">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Facebook</label>
                            <input type="text" class="form-control" name="facebook">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Shipping Price</label>
                            <input type="number" step="0.01" min="0" class="form-control" name="shipping" value="0.00">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">About</label>
                            <textarea class="form-control" name="about" rows="3"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">About Image</label>
                            <input type="file" class="form-control" name="about_image" accept=".jpg,.jpeg,.png">
                        </div>
                    </div>
                    <div class="modal-footer mt-3">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-danger">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update Contact</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="updateForm" action="actions/update_contacts.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="contact_id" id="contact_id" required>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Logo</label>
                            <input type="file" class="form-control" name="logo" id="logo" accept=".jpg,.jpeg,.png">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Call Us (Phone Number)</label>
                            <input type="text" class="form-control" name="call_us" id="call_us" placeholder="+961 71 234 567" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address" id="address" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Instagram</label>
                            <input type="text" class="form-control" name="instagram" id="instagram">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Facebook</label>
                            <input type="text" class="form-control" name="facebook" id="facebook">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Shipping Price</label>
                            <input type="number" step="0.01" min="0" class="form-control" name="shipping" id="shipping" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">About</label>
                            <textarea class="form-control" name="about" id="about" rows="3"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">About Image</label>
                            <input type="file" class="form-control" name="about_image" id="about_image" accept=".jpg,.jpeg,.png">
                        </div>
                    </div>
                    <div class="modal-footer mt-3">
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
                    <h1 class="mt-4">Contacts</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Contacts</li>
                    </ol>

                    <div align="right" class="mb-4">
                        <button type="button" class="btn btn-primary close" data-bs-toggle="modal" data-bs-target="#addModal">Add Contact</button>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-table me-1"></i>
                            Contacts Table
                        </div>
                        <div class="card-body">
                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th>Logo</th>
                                        <th>Call Us</th>
                                        <th>Address</th>
                                        <th>Instagram</th>
                                        <th>Facebook</th>
                                        <th>Email</th>
                                        <th>Shipping Price</th>
                                        <th>About Image</th>
                                        <th>About</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($allcontacts as $contact) { ?>
                                    <tr>
                                        <td>
                                            <?php if(isset($contact['Logo']) && !empty($contact['Logo'])) { ?>
                                                <img src="assets/img/<?php echo htmlspecialchars($contact['Logo']) ?>" height="50" width="50" style="object-fit: cover; border-radius: 6px;">
                                            <?php } else { ?>
                                                No Logo
                                            <?php } ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($contact['CallUs']) ?></td>
                                        <td><?php echo htmlspecialchars($contact['Address']) ?></td>
                                        <td><?php echo htmlspecialchars($contact['Instagram']) ?></td>
                                        <td><?php echo htmlspecialchars($contact['Facebook']) ?></td>
                                        <td><?php echo htmlspecialchars($contact['Email']) ?></td>
                                        <td>$<?php echo number_format((float)$contact['Shipping'], 2) ?></td>
                                        <td>
                                            <?php if(isset($contact['AboutImage']) && !empty($contact['AboutImage'])) { ?>
                                                <img src="assets/img/<?php echo htmlspecialchars($contact['AboutImage']) ?>" height="50" width="50" style="object-fit: cover; border-radius: 6px;">
                                            <?php } else { ?>
                                                No Image
                                            <?php } ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($contact['About']) ?></td>
                                        <td>
                                            <a href="#" data-id="<?php echo $contact['ContactID'] ?>" class="delete"><i class="fa fa-trash text-danger"></i></a>
                                            <a href="#" class="edit"
                                               data-id="<?php echo $contact['ContactID'] ?>"
                                               call_us="<?php echo htmlspecialchars($contact['CallUs']) ?>"
                                               address="<?php echo htmlspecialchars($contact['Address']) ?>"
                                               instagram="<?php echo htmlspecialchars($contact['Instagram']) ?>"
                                               facebook="<?php echo htmlspecialchars($contact['Facebook']) ?>"
                                               email="<?php echo htmlspecialchars($contact['Email']) ?>"
                                               shipping="<?php echo htmlspecialchars($contact['Shipping']) ?>"
                                               about="<?php echo htmlspecialchars($contact['About']) ?>">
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
                    Swal.fire({ icon: 'success', title: response.message, showConfirmButton: true }).then(function() {
                        window.location.href = 'contacts.php';
                    });
                } else {
                    Swal.fire({ icon: 'warning', title: response.message, showConfirmButton: true });
                }
            }
        });
    });

    $('#datatablesSimple').on('click', '.delete', function() {
        var contact_id = $(this).attr('data-id');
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
                    url: 'actions/delete_contacts.php',
                    type: 'POST',
                    dataType: 'json',
                    data: { contact_id: contact_id },
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire('Deleted!', 'Contact deleted.', 'success').then(function() {
                                window.location.href = 'contacts.php';
                            });
                        } else {
                            Swal.fire('You can not delete this contact');
                        }
                    }
                });
            }
        });
    });

    $('#datatablesSimple').on('click', '.edit', function(e) {
        e.preventDefault();
        $('#contact_id').val($(this).attr('data-id'));
        $('#call_us').val($(this).attr('call_us'));
        $('#address').val($(this).attr('address'));
        $('#instagram').val($(this).attr('instagram'));
        $('#facebook').val($(this).attr('facebook'));
        $('#email').val($(this).attr('email'));
        $('#shipping').val($(this).attr('shipping'));
        $('#about').val($(this).attr('about'));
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
                if (response.status === 'success') {
                    Swal.fire({ icon: 'success', title: response.message, showConfirmButton: true }).then(function() {
                        window.location.href = 'contacts.php';
                    });
                } else {
                    Swal.fire({ icon: 'error', title: response.message || 'Update failed' });
                }
            }
        });
    });
});
</script>
