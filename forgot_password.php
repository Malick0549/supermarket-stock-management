<?php
require_once 'config.php';

// If already logged in, redirect to dashboard
if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$message = '';
$error = '';
$showLink = false;
$resetLink = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    
    if(empty($email)) {
        $error = 'Please enter your email address';
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id, username, full_name FROM users WHERE email = ? AND is_active = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if(!$user) {
            $error = 'Email address not found in our records';
        } else {
            // Check rate limiting - prevent too many requests
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM password_resets WHERE email = ? AND created_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)");
            $stmt->execute([$email]);
            $attempts = $stmt->fetchColumn();
            
            if($attempts >= 3) {
                $error = 'Too many reset attempts. Please try again after 15 minutes.';
            } else {
                // Generate secure token
                $token = bin2hex(random_bytes(32));
                $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));
                
                // Delete old tokens
                $pdo->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$email]);
                
                // Save new token
                $stmt = $pdo->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
                $stmt->execute([$email, $token, $expires_at]);
                
                // Create reset link
                $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
                $resetLink = $protocol . "://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset_password.php?token=" . $token . "&email=" . urlencode($email);
                
                // Try to send email (for production)
                $subject = "Password Reset - SuperMarket Pro";
                $mailMessage = "
                <html>
                <head><title>Password Reset</title></head>
                <body>
                    <h2>Password Reset Request</h2>
                    <p>Hello {$user['full_name']},</p>
                    <p>We received a request to reset your password.</p>
                    <p>Click the link below to reset your password (expires in 1 hour):</p>
                    <p><a href='$resetLink'>$resetLink</a></p>
                    <p>If you did not request this, please ignore this email.</p>
                </body>
                </html>
                ";
                $headers = "MIME-Version: 1.0\r\n";
                $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
                $headers .= "From: SuperMarket Pro <noreply@supermarket.com>\r\n";
                
                $mailSent = @mail($email, $subject, $mailMessage, $headers);
                
                if($mailSent) {
                    $message = "Password reset link has been sent to your email address.";
                } else {
                    // For local testing, show the link directly
                    $showLink = true;
                    $message = "Reset link generated. Click the link below to reset your password:";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - SuperMarket Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-r from-indigo-600 to-purple-700 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-8">
        <div class="text-center mb-8">
            <div class="text-5xl mb-3">🔐</div>
            <h1 class="text-2xl font-bold text-gray-800">Forgot Password</h1>
            <p class="text-gray-500 text-sm mt-1">Enter your email to reset your password</p>
        </div>
        
        <?php if($message): ?>
            <div class="mb-4 p-3 rounded-lg <?php echo $error ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <?php if($showLink && $resetLink): ?>
            <div class="mb-4 p-3 bg-blue-100 rounded-lg break-all">
                <p class="text-blue-700 text-sm mb-2">📋 Click the link below to reset your password:</p>
                <a href="<?php echo $resetLink; ?>" class="text-indigo-600 text-sm break-all hover:underline"><?php echo $resetLink; ?></a>
            </div>
        <?php endif; ?>
        
        <?php if(!$showLink): ?>
        <form method="POST" action="" id="forgotForm">
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email Address</label>
                <div class="relative">
                    <i class='bx bx-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400'></i>
                    <input type="email" id="email" name="email" required class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" placeholder="Enter your email">
                </div>
            </div>
            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg font-semibold hover:bg-indigo-700 transition">Send Reset Link</button>
        </form>
        <?php endif; ?>
        
        <div class="mt-6 text-center">
            <a href="index.php" class="text-indigo-600 text-sm hover:underline">← Back to Login</a>
        </div>
        
        <div class="mt-6 text-center text-gray-400 text-xs border-t pt-4">
            <p>Demo Emails:</p>
            <p>admin@supermarket.com</p>
            <p>cashier@supermarket.com</p>
            <p>stockmanager@supermarket.com</p>
        </div>
    </div>
    
    <script>
        // Focus on email field when page loads
        document.addEventListener('DOMContentLoaded', function() {
            var emailField = document.getElementById('email');
            if (emailField) {
                emailField.focus();
            }
        });
        
        // If there was an error, focus back on email field
        <?php if($error && !$showLink): ?>
        document.addEventListener('DOMContentLoaded', function() {
            var emailField = document.getElementById('email');
            if (emailField) {
                emailField.focus();
                emailField.select();
            }
        });
        <?php endif; ?>
    </script>
</body>
</html>