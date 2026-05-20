<?php
require_once 'config.php';

// Log the logout activity before destroying session
if(isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    $ip = $_SERVER['REMOTE_ADDR'];
    if($ip == '::1') $ip = '127.0.0.1';
    
    $logStmt = $pdo->prepare("INSERT INTO activity_logs (user_id, username, action_type, description, ip_address) VALUES (?, ?, 'logout', 'User logged out', ?)");
    $logStmt->execute([$_SESSION['user_id'], $_SESSION['username'], $ip]);
}

// Clear all session variables
$_SESSION = array();

// Destroy the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

header('Location: index.php');
exit;
?>