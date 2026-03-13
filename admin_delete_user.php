<?php
session_start();

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit();
}

// Handle user deletion
if (isset($_GET['username'])) {
    $username = $_GET['username'];
    
    require_once 'config_filebased.php';
    $data = readDatabase();
    
    // Remove user from data
    if (isset($data['users'])) {
        $data['users'] = array_filter($data['users'], function($user) use ($username) {
            return $user['username'] !== $username;
        });
        
        // Re-index array
        $data['users'] = array_values($data['users']);
        
        // Update stats
        $data['stats']['total_attempts'] = count($data['users']);
        
        if (writeDatabase($data)) {
            $_SESSION['success'] = 'User deleted successfully!';
        } else {
            $_SESSION['error'] = 'Failed to delete user!';
        }
    }
    
    header('Location: admin_dashboard.php');
    exit();
} else {
    header('Location: admin_dashboard.php');
    exit();
}
?>
