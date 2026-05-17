<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    function showAlert(type, title, message) {
        Swal.fire({
            icon: type,
            title: title,
            text: message || '',
            showConfirmButton: true,
            customClass: {
                confirmButton: 'button btn btn-primary'
            }
        });
    }

    $(document).on('submit', '.addtocart', function(e) {
        e.preventDefault();
        var $form = $(this);
        var form = new FormData(this);

        $.ajax({
            type: 'POST',
            url: 'actions/addtocart.php',
            dataType: 'json',
            processData: false,
            contentType: false,
            data: form,
            success: function(response) {
                if (response.status === 'success') {
                    $('#cart-count').text(response.cartCount);
                    showAlert('success', 'Added to cart', response.message);
                    if (response.remainingStock <= 0) {
                        $form.find('button[type="submit"]')
                            .prop('disabled', true)
                            .html('<i class="fas fa-shopping-cart me-1"></i>Out of Stock');
                    }
                } else {
                    showAlert('warning', 'Notice', response.message);
                }
            },
            error: function() {
                showAlert('error', 'Error', 'Something went wrong. Please try again.');
            }
        });
    });

    $(document).on('submit', '.addbundletocart', function(e) {
        e.preventDefault();
        var form = new FormData(this);

        $.ajax({
            type: 'POST',
            url: 'actions/addbundletocart.php',
            dataType: 'json',
            processData: false,
            contentType: false,
            data: form,
            success: function(response) {
                if (response.status === 'success') {
                    $('#cart-count').text(response.cartCount);
                    showAlert('success', 'Added to cart', response.message);
                } else {
                    showAlert('warning', 'Notice', response.message);
                }
            },
            error: function() {
                showAlert('error', 'Error', 'Something went wrong. Please try again.');
            }
        });
    });
});
</script>
