<?php
$pageTitle = 'Database connection - Digital Hub';
$errorMessage = isset($dbErrorMessage) ? $dbErrorMessage : 'Could not connect to the database.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body { background: #f4f8fc; min-height: 100vh; display: flex; align-items: center; }
        .error-card { max-width: 640px; margin: 2rem auto; border: none; box-shadow: 0 8px 30px rgba(30, 60, 90, 0.12); }
        .error-card pre { white-space: pre-wrap; font-size: 0.9rem; background: #f8f9fa; }
    </style>
</head>
<body>
<div class="container">
    <div class="card error-card">
        <div class="card-body p-4">
            <h1 class="h4 text-danger mb-3">Database not available</h1>
            <p class="text-muted">The storefront could not connect to MySQL. This is usually an environment issue, not a bug in the PHP code.</p>
            <pre class="p-3 rounded mb-3"><?php echo htmlspecialchars($errorMessage); ?></pre>
            <h2 class="h6">Quick fix (XAMPP)</h2>
            <ol class="mb-3">
                <li>Open <strong>XAMPP Control Panel</strong>.</li>
                <li>Click <strong>Start</strong> next to <strong>MySQL</strong> (and Apache).</li>
                <li>Open <a href="http://localhost/phpmyadmin" target="_blank">phpMyAdmin</a> and import <code>database/database.sql</code> and <code>database/seed.sql</code>.</li>
                <li>Copy <code>config/config.example.php</code> to <code>config/config.php</code> and set host to <code>127.0.0.1</code>.</li>
            </ol>
            <a href="index.php" class="btn btn-primary">Try again</a>
        </div>
    </div>
</div>
</body>
</html>
