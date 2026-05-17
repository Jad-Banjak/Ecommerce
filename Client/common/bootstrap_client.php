<?php
/**
 * Load clientData with graceful database error handling.
 * Sets $client on success; includes db_error.php and exits on connection failure.
 */
require_once __DIR__ . '/../class/client.class.php';

try {
    $client = new clientData();
} catch (Exception $e) {
    if (class_exists('DAL') && DAL::isConnectionException($e)) {
        $dbErrorMessage = $e->getMessage();
        include __DIR__ . '/db_error.php';
        exit;
    }
    throw $e;
}
