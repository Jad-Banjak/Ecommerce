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
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if ($email === '' || $password === '') {
        $errorMessage = 'Email and password are required.';
    } else {
        $customer = $client->getCustomerByEmail($email);

        if (!$customer) {
            $errorMessage = 'Invalid email or password.';
        } else {
            $storedPassword = isset($customer['Password']) ? $customer['Password'] : '';
            $passwordMatch = false;

            if (preg_match('/^\$2[ayb]\$.{56}$/', $storedPassword)) {
                $passwordMatch = password_verify($password, $storedPassword);
            } else {
                $passwordMatch = ($password === $storedPassword);
                if ($passwordMatch) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $client->updateCustomerPassword($customer['CustomerID'], $newHash);
                }
            }

            if ($passwordMatch) {
                $_SESSION['user_id'] = (int)$customer['CustomerID'];
                $_SESSION['user_name'] = trim(($customer['FirstName'] ?? '') . ' ' . ($customer['LastName'] ?? ''));
                $_SESSION['user_email'] = $customer['Email'] ?? '';
                header('Location: index.php');
                exit;
            } else {
                $errorMessage = 'Invalid email or password.';
            }
        }
    }
}
?>
<?php include('common/head.php'); ?>
<body class="auth-page">
<?php include('common/navbar.php'); ?>
<style>
  .auth-page.login-override {
    background: linear-gradient(135deg, #dbeeff 0%, #f5faff 100%);
  }
  .auth-shell.login-override-shell {
    max-width: 1100px;
    border-radius: 22px;
    box-shadow: 0 20px 40px rgba(53, 121, 196, 0.22);
    overflow: hidden;
  }
  .auth-side.login-override-side {
    background: linear-gradient(150deg, #3e9dff 0%, #7bc0ff 55%, #9ed3ff 100%);
    padding: 2.5rem;
  }
  .auth-side.login-override-side h2 {
    font-size: 2rem;
    letter-spacing: 0.3px;
  }
  .auth-form.login-override-form {
    padding: 2.4rem;
    background: #fff;
  }
  .auth-form.login-override-form .form-control {
    height: 46px;
    border-radius: 12px;
  }
  .auth-form.login-override-form .btn {
    height: 46px;
    border-radius: 12px;
  }
</style>
<script>document.body.classList.add('login-override');</script>
<main class="auth-wrapper">
    <div class="auth-shell login-override-shell">
        <div class="row g-0">
            <div class="col-md-5">
                <div class="auth-side login-override-side d-flex flex-column justify-content-center">
                    <h2>Welcome Back</h2>
                    <p>Login to continue shopping, manage your cart, and enjoy exclusive offers.</p>
                </div>
            </div>
            <div class="col-md-7">
                <div class="auth-form login-override-form">
                    <h3>Login</h3>
                    <p class="auth-subtitle">Use your email and password to access your account.</p>
                    <?php if ($errorMessage !== '') { ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
                    <?php } ?>
                    <form method="post" action="">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary auth-btn w-100">Login</button>
                        <p class="auth-card-note mt-2 mb-0">Secure access with encrypted credentials.</p>
                        <p class="mt-3 mb-0 text-center">No account yet? <a href="signup.php">Sign Up</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include('common/script.php'); ?>
</body>
</html>
