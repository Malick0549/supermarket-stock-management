<?php
require_once 'config.php';

$data = json_decode(file_get_contents('php://input'), true);
$username = trim($data['username'] ?? '');
$password_input = $data['password'] ?? '';

if(empty($username) || empty($password_input)) {
    echo json_encode(['success' => false, 'message' => 'Username and password required']);
    exit;
}

$ip = $_SERVER['REMOTE_ADDR'];
if($ip == '::1') $ip = '127.0.0.1';

// Check user account
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND is_active = 1");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user) {
    // Check if account is locked using locked_until column
    if($user['locked_until'] && strtotime($user['locked_until']) > time()) {
        $lockout_time = strtotime($user['locked_until']);
        $current_time = time();
        $remaining_minutes = ceil(($lockout_time - $current_time) / 60);
        echo json_encode(['success' => false, 'message' => 'Account is locked. Try again in ' . $remaining_minutes . ' minutes.']);
        exit;
    }
}

if($user && password_verify($password_input, $user['password'])) {
    session_regenerate_id(true);
    
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['logged_in'] = true;
    $_SESSION['last_activity'] = time();
    
    // Reset login attempts and locked_until
    $resetStmt = $pdo->prepare("UPDATE users SET login_attempts = 0, locked_until = NULL, last_activity = NOW() WHERE id = ?");
    $resetStmt->execute([$user['id']]);
    
    // Insert login log
    $logStmt = $pdo->prepare("INSERT INTO activity_logs (user_id, username, action_type, description, ip_address) VALUES (?, ?, 'login', 'User logged in successfully', ?)");
    $logStmt->execute([$user['id'], $username, $ip]);
    
    echo json_encode(['success' => true]);
} else {
    // Failed login
    if($user) {
        $new_attempts = ($user['login_attempts'] ?? 0) + 1;
        $max_attempts = 5;
        
        if($new_attempts >= $max_attempts) {
            $lock_until = date('Y-m-d H:i:s', strtotime('+15 minutes'));
            $lockStmt = $pdo->prepare("UPDATE users SET login_attempts = ?, locked_until = ? WHERE id = ?");
            $lockStmt->execute([$new_attempts, $lock_until, $user['id']]);
            $message = 'Too many failed attempts. Account locked for 15 minutes.';
            $remaining_attempts = 0;
        } else {
            $updateStmt = $pdo->prepare("UPDATE users SET login_attempts = ? WHERE id = ?");
            $updateStmt->execute([$new_attempts, $user['id']]);
            $remaining_attempts = $max_attempts - $new_attempts;
            $message = "Invalid username or password. You have $remaining_attempts attempt(s) remaining.";
        }
    } else {
        $message = 'Invalid username or password';
        $remaining_attempts = null;
    }
    
    // Insert failed login log
    $logStmt = $pdo->prepare("INSERT INTO activity_logs (username, action_type, description, ip_address) VALUES (?, 'login_failed', 'Failed login attempt', ?)");
    $logStmt->execute([$username, $ip]);
    
    echo json_encode([
        'success' => false, 
        'message' => $message,
        'remaining_attempts' => $remaining_attempts ?? null
    ]);
}
?>