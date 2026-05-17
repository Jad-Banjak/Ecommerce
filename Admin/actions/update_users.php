<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');

// Check if user is admin
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin'){
    echo json_encode(array(
        'status' => 'error',
        'message' => 'Access denied. Admin only.'
    ));
    exit;
}

if ($_POST) {
    try {
        require_once('../class/users.class.php');
        
        $username = isset($_POST['username']) ? trim($_POST['username']) : '';
        $pass = isset($_POST['pass']) ? trim($_POST['pass']) : '';
        $user_type = isset($_POST['user_type']) ? trim($_POST['user_type']) : '';
        
        if(empty($username) || empty($user_type)) {
            echo json_encode(array('status' => 'error', 'message' => 'Username and User Type are required'));
            exit;
        }
        
        $users = new users;
        
        // Hash password if provided
        $hashed_pass = '';
        if(!empty($pass)){
            $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        }
        
        $users->updateuser($username, $hashed_pass, $user_type);
        echo json_encode(array(
            'status' => 'success',
            'message' => 'User updated successfully'
        ));
    } catch (Exception $e) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Error: ' . $e->getMessage()
        ));
    }
} else {
    echo json_encode(array('status' => 'error', 'message' => 'No data received'));
}
?>

