<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('class/client.class.php');

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$client = new clientData();
$clientCategories = $client->getCategories();
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
    $lastName = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if ($firstName === '' || $lastName === '' || $email === '' || $password === '') {
        $errorMessage = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Please enter a valid email address.';
    } else {
        $existing = $client->getCustomerByEmail($email);
        if ($existing) {
            $errorMessage = 'Email already exists. Please login.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $insertId = $client->registerCustomer($firstName, $lastName, $email, $passwordHash);

            if ($insertId && $insertId > 0) {
                $_SESSION['user_id'] = $insertId;
                $_SESSION['user_name'] = $firstName . ' ' . $lastName;
                $_SESSION['user_email'] = $email;
                header('Location: index.php');
                exit;
            } else {
                $errorMessage = 'Failed to create account.';
            }
        }
    }
}
?>
<?php include('common/head.php'); ?>
<body class="auth-page">
<?php include('common/navbar.php'); ?>
<style>
  .auth-page.signup-override {
    background: linear-gradient(135deg, #dbeeff 0%, #f5faff 100%);
  }
  .auth-shell.signup-override-shell {
    max-width: 1100px;
    border-radius: 22px;
    box-shadow: 0 20px 40px rgba(53, 121, 196, 0.22);
    overflow: hidden;
  }
  .auth-side.signup-override-side {
    background: linear-gradient(150deg, #3e9dff 0%, #7bc0ff 55%, #9ed3ff 100%);
    padding: 2.5rem;
  }
  .auth-side.signup-override-side h2 {
    font-size: 1.9rem;
    letter-spacing: 0.3px;
  }
  .auth-form.signup-override-form {
    padding: 2.4rem;
    background: #fff;
  }
  .auth-form.signup-override-form .form-control {
    height: 46px;
    border-radius: 12px;
  }
  .auth-form.signup-override-form .btn {
    height: 46px;
    border-radius: 12px;
  }
</style>
<script>document.body.classList.add('signup-override');</script>
<main class="auth-wrapper">
    <div class="auth-shell signup-override-shell">
        <div class="row g-0">
            <div class="col-md-5">
                <div class="auth-side signup-override-side d-flex flex-column justify-content-center">
                    <h2>Create Your Account</h2>
                    <p>Join us to save your favorites, manage your cart, and checkout faster.</p>
                </div>
            </div>
            <div class="col-md-7">
                <div class="auth-form signup-override-form">
                    <h3>Sign Up</h3>
                    <p class="auth-subtitle">Fill your details below to start shopping.</p>
                    <?php if ($errorMessage !== '') { ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
                    <?php } ?>
                    <form method="post" action="">
                        <div class="mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control" name="first_name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" name="last_name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary auth-btn w-100">Sign Up</button>
                        <p class="auth-card-note mt-2 mb-0">Only basic info needed: first name, last name, email, password.</p>
                        <p class="mt-3 mb-0 text-center">Already have an account? <a href="login.php">Login</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include('common/script.php'); ?>
</body>
</html>
