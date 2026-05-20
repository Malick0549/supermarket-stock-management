<?php
require_once 'config.php';
header('Content-Type: application/json');

if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    echo json_encode([
        'logged_in' => true,
        'user' => [
            'username' => $_SESSION['username'],
            'full_name' => $_SESSION['full_name'],
            'role' => $_SESSION['role'],
            'user_id' => $_SESSION['user_id']
        ]
    ]);
} else {
    echo json_encode(['logged_in' => false]);
}
?>