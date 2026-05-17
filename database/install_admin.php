<?php
/**
 * One-time local setup: creates/resets admin user (admin / admin123).
 * Open: http://localhost/Ecommerce/database/install_admin.php
 * Delete this file after use before deploying publicly.
 */
$allowedHosts = array('127.0.0.1', '::1', 'localhost');
$remote = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
if (!in_array($remote, $allowedHosts, true)) {
    http_response_code(403);
    exit('This script only runs on localhost.');
}

require_once __DIR__ . '/../Admin/class/DAL.class.php';

$username = 'admin';
$plainPassword = 'admin123';
$hash = password_hash($plainPassword, PASSWORD_DEFAULT);

try {
    $dal = new DAL();
    $conn = $dal->ConnectionDatabase();

    $tables = array('users', 'Users');
    $done = false;
    $lastError = '';

    foreach ($tables as $table) {
        $sql = "INSERT INTO `$table` (`username`, `pass`, `user_type`)
                VALUES (?, ?, 'admin')
                ON DUPLICATE KEY UPDATE `pass` = VALUES(`pass`), `user_type` = 'admin'";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            $lastError = $conn->error;
            continue;
        }
        $stmt->bind_param('ss', $username, $hash);
        if ($stmt->execute()) {
            $done = true;
            $stmt->close();
            break;
        }
        $lastError = $stmt->error;
        $stmt->close();
    }

    $conn->close();

    if (!$done) {
        throw new Exception($lastError ?: 'Could not write to users table.');
    }

    $verify = password_verify($plainPassword, $hash);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html><body style="font-family:sans-serif;max-width:520px;margin:2rem auto;">';
    echo '<h1>Admin account ready</h1>';
    echo '<p><strong>Username:</strong> admin<br><strong>Password:</strong> admin123</p>';
    echo '<p>Hash self-test: ' . ($verify ? 'OK' : 'FAILED') . '</p>';
    echo '<p><a href="../Admin/login.php">Go to Admin login</a></p>';
    echo '<p style="color:#666;">Delete <code>database/install_admin.php</code> when finished.</p>';
    echo '</body></html>';
} catch (Exception $e) {
    http_response_code(500);
    echo 'Error: ' . htmlspecialchars($e->getMessage());
}
