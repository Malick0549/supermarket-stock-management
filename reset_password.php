<?php
require_once 'config.php';

// Get token and email from URL
$token = $_GET['token'] ?? '';
$email = $_GET['email'] ?? '';

$error = '';
$success = '';

// Verify token
if(empty($token) || empty($email)) {
    $error = 'Invalid reset link. Please request a new password reset.';
} else {
    // Check if token exists and is not expired
    $stmt = $pdo->prepare("SELECT * FROM password_resets WHERE email = ? AND token = ? AND expires_at > NOW()");
    $stmt->execute([$email, $token]);
    $reset = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$reset) {
        $error = 'Invalid or expired reset link. Please request a new password reset.';
    }
}

// Handle password reset
if($_SERVER['REQUEST_METHOD'] === 'POST' && !$error) {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if(empty($password) || strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        // Update password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->execute([$hashed_password, $email]);
        
        // Delete used reset token
        $pdo->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$email]);
        
        $success = 'Password reset successfully! You can now login with your new password.';
        
        // Redirect after 3 seconds
        header("refresh:3;url=index.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - SuperMarket Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-r from-indigo-600 to-purple-700 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-8">
        <div class="text-center mb-8">
            <div class="text-5xl mb-3">🔑</div>
            <h1 class="text-2xl font-bold text-gray-800">Reset Password</h1>
            <p class="text-gray-500 text-sm mt-1">Enter your new password</p>
        </div>
        
        <?php if($error): ?>
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg text-center"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg text-center"><?php echo htmlspecialchars($success); ?></div>
            <div class="text-center mt-4">
                <a href="index.php" class="text-indigo-600 hover:underline">Click here to login</a>
            </div>
        <?php endif; ?>
        
        <?php if(!$success && !$error): ?>
        <form method="POST" action="" id="resetForm">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">New Password</label>
                <div class="relative">
                    <i class='bx bx-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400'></i>
                    <input type="password" id="password" name="password" required class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" placeholder="Enter new password (min 6 characters)">
                </div>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Confirm Password</label>
                <div class="relative">
                    <i class='bx bx-check-circle absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400'></i>
                    <input type="password" id="confirm_password" name="confirm_password" required class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" placeholder="Confirm your new password">
                </div>
            </div>
            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg font-semibold hover:bg-indigo-700 transition">Reset Password</button>
        </form>
        <?php endif; ?>
        
        <div class="mt-6 text-center">
            <a href="index.php" class="text-indigo-600 text-sm hover:underline">← Back to Login</a>
        </div>
    </div>
    
    <script>
        // Focus on password field when page loads
        document.addEventListener('DOMContentLoaded', function() {
            var passwordField = document.getElementById('password');
            if (passwordField) {
                passwordField.focus();
            }
        });
        
        // If there was an error, focus back on password field
        <?php if($error): ?>
        document.addEventListener('DOMContentLoaded', function() {
            var passwordField = document.getElementById('password');
            if (passwordField) {
                passwordField.focus();
                passwordField.select();
            }
            document.getElementById('confirm_password').value = '';
        });
        <?php endif; ?>
    </script>
</body>
</html>