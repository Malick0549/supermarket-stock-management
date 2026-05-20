<?php
require_once 'config.php';

// If already logged in, go to dashboard
if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$showError = false;

// Handle login form submission
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    
    $ip = $_SERVER['REMOTE_ADDR'];
    if($ip == '::1') $ip = '127.0.0.1';
    
    // Check user account
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND is_active = 1");
    $stmt->execute([$user]);
    $dbUser = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($dbUser) {
        // Check if account is locked using locked_until column
        if($dbUser['locked_until'] && strtotime($dbUser['locked_until']) > time()) {
            $lockout_time = strtotime($dbUser['locked_until']);
            $current_time = time();
            $remaining_minutes = ceil(($lockout_time - $current_time) / 60);
            $error = "Account is locked. Try again in $remaining_minutes minutes.";
            $showError = true;
        }
    }
    
    if(!$showError && $dbUser && password_verify($pass, $dbUser['password'])) {
        $_SESSION['user_id'] = $dbUser['id'];
        $_SESSION['username'] = $dbUser['username'];
        $_SESSION['full_name'] = $dbUser['full_name'];
        $_SESSION['role'] = $dbUser['role'];
        $_SESSION['logged_in'] = true;
        $_SESSION['last_activity'] = time();
        
        // Reset login attempts and locked_until
        $resetStmt = $pdo->prepare("UPDATE users SET login_attempts = 0, locked_until = NULL, last_activity = NOW() WHERE id = ?");
        $resetStmt->execute([$dbUser['id']]);
        
        // Insert login log
        $logStmt = $pdo->prepare("INSERT INTO activity_logs (user_id, username, action_type, description, ip_address) VALUES (?, ?, 'login', 'User logged in successfully', ?)");
        $logStmt->execute([$dbUser['id'], $user, $ip]);
        
        header('Location: dashboard.php');
        exit;
    } else if(!$showError) {
        // Failed login
        if($dbUser) {
            $new_attempts = ($dbUser['login_attempts'] ?? 0) + 1;
            $max_attempts = 5;
            
            if($new_attempts >= $max_attempts) {
                $lock_until = date('Y-m-d H:i:s', strtotime('+15 minutes'));
                $lockStmt = $pdo->prepare("UPDATE users SET login_attempts = ?, locked_until = ? WHERE id = ?");
                $lockStmt->execute([$new_attempts, $lock_until, $dbUser['id']]);
                $error = 'Too many failed attempts. Account locked for 15 minutes.';
            } else {
                $updateStmt = $pdo->prepare("UPDATE users SET login_attempts = ? WHERE id = ?");
                $updateStmt->execute([$new_attempts, $dbUser['id']]);
                $remaining = $max_attempts - $new_attempts;
                $error = "Invalid username or password. You have $remaining attempt(s) remaining.";
            }
        } else {
            $error = "Invalid username or password";
        }
        $showError = true;
        
        // Log failed login
        $logStmt = $pdo->prepare("INSERT INTO activity_logs (username, action_type, description, ip_address) VALUES (?, 'login_failed', 'Failed login attempt', ?)");
        $logStmt->execute([$user, $ip]);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SuperMarket Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .login-card { animation: fadeInUp 0.6s ease-out; background: white; border-radius: 1rem; padding: 2rem; max-width: 400px; width: 100%; margin: 1rem; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .input-group { position: relative; margin-bottom: 1.5rem; }
        .input-group i { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 1.2rem; }
        .input-group input { width: 100%; padding: 0.75rem 1rem 0.75rem 2.5rem; border: 1px solid #e5e7eb; border-radius: 0.5rem; }
        .input-group input:focus { outline: none; border-color: #667eea; }
        .btn-login { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); transition: all 0.3s; width: 100%; padding: 0.75rem; color: white; border: none; border-radius: 0.5rem; font-weight: bold; cursor: pointer; }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
    </style>
</head>
<body class="flex items-center justify-center p-4">
    <div class="login-card">
        <div class="text-center mb-8">
            <div class="text-6xl mb-3">🏪</div>
            <h1 class="text-2xl font-bold text-gray-800">SuperMarket Pro</h1>
            <p class="text-gray-500 text-sm mt-1">Login to access dashboard</p>
        </div>
        
        <?php if(isset($_GET['timeout'])): ?>
            <div class="mb-4 p-3 bg-yellow-100 text-yellow-700 rounded-lg text-center">⚠️ Session expired due to inactivity. Please login again.</div>
        <?php endif; ?>
        
        <?php if($showError && !empty($error)): ?>
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg text-center"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" id="loginForm">
            <div class="input-group"><i class='bx bx-user'></i><input type="text" id="username" name="username" placeholder="Username" required></div>
            <div class="input-group"><i class='bx bx-lock'></i><input type="password" id="password" name="password" placeholder="Password" required></div>
            <button type="submit" name="login" class="btn-login">Login</button>
            <div class="text-center mt-4">
                <a href="forgot_password.php" class="text-indigo-600 text-sm hover:underline">Forgot Password?</a>
            </div>
        </form>
        
        <div class="mt-6 text-center text-gray-400 text-xs border-t pt-4">
            <p>Demo Accounts:</p>
            <p><strong>admin</strong> / password123 (Full Access)</p>
            <p><strong>cashier</strong> / password123 (Sales Only)</p>
            <p><strong>stockmanager</strong> / password123 (Products & Stock)</p>
        </div>
    </div>
    
    <script>
        // Focus on username field when page loads
        document.addEventListener('DOMContentLoaded', function() {
            var usernameField = document.getElementById('username');
            if (usernameField) {
                usernameField.focus();
            }
        });
        
        // After form submission error, focus back on username
        <?php if($showError): ?>
        document.addEventListener('DOMContentLoaded', function() {
            var usernameField = document.getElementById('username');
            if (usernameField) {
                usernameField.focus();
                usernameField.select();
            }
            document.getElementById('password').value = '';
        });
        <?php endif; ?>
    </script>
</body>
</html>