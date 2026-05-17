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

if($_POST){
    require_once('../class/users.class.php');
    $username = isset($_POST['username']) ? $_POST['username'] : '';
    
    if(empty($username)){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Username is required'
        ));
        exit;
    }
    
    // Prevent deleting own account
    if(isset($_SESSION['username']) && $_SESSION['username'] == $username){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'You cannot delete your own account'
        ));
        exit;
    }
    
    $users = new users;
    $delete = $users->deleteuser($username);
    
    if($delete > 0){
        echo json_encode(array(
            'status' => 'success',
            'message' => 'User deleted successfully'
        ));
    } else {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'You can not delete this user'
        ));
    }
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>

