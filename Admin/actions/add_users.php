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
    
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $pass = isset($_POST['pass']) ? trim($_POST['pass']) : '';
    $user_type = isset($_POST['user_type']) ? trim($_POST['user_type']) : '';
    
    if(empty($username) || empty($pass) || empty($user_type)){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'All fields are required'
        ));
        exit;
    }
    
    $users = new users;
    $existing = $users->checkuser($username);
    
    if($existing && count($existing) > 0){
        $response = array(
            'status' => 'error',
            'message' => 'Username already exists',
        );
    } else {
        // Hash the password
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        $insert = $users->insertuser($username, $hashed_pass, $user_type);
        if($insert){
            $response = array(
                'status' => 'success',
                'message' => 'User added successfully'
            );
        } else {
            $response = array(
                'status' => 'error',
                'message' => 'Failed to add user'
            );
        }
    }
    
    echo json_encode($response);
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>

