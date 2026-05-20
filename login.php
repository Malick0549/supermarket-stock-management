<?php
session_start();
// If already logged in, redirect to dashboard
if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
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
        .btn-login { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); transition: all 0.3s; }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        @media (max-width: 640px) { .login-card { margin: 1rem; padding: 1.5rem; } }
    </style>
</head>
<body class="flex items-center justify-center p-4">
    <div class="login-card">
        <div class="text-center mb-8"><div class="text-6xl mb-3">🏪</div><h1 class="text-2xl font-bold text-gray-800">SuperMarket Pro</h1><p class="text-gray-500 text-sm mt-1">Login to access dashboard</p></div>
        
        <?php if(isset($_GET['timeout'])): ?>
            <div class="mb-4 p-3 bg-yellow-100 text-yellow-700 rounded-lg text-center">⚠️ Session expired due to inactivity. Please login again.</div>
        <?php endif; ?>
        
        <form id="loginForm">
            <div class="input-group"><i class='bx bx-user'></i><input type="text" id="username" name="username" placeholder="Username" required></div>
            <div class="input-group"><i class='bx bx-lock'></i><input type="password" id="password" name="password" placeholder="Password" required></div>
            <button type="submit" class="btn-login w-full text-white py-2 rounded-lg font-semibold">Login</button>
        </form>
        <div id="errorMsg" class="mt-4 text-center text-red-500 text-sm hidden"></div>
        <div class="mt-4 text-center"><a href="forgot_password.php" class="text-indigo-600 text-sm hover:underline">Forgot Password?</a></div>
        <div class="mt-6 text-center text-gray-400 text-xs border-t pt-4"><p>Demo Accounts:</p><p><strong>admin</strong> / password123 (Full Access)</p><p><strong>cashier</strong> / password123 (Sales Only)</p><p><strong>stockmanager</strong> / password123 (Products & Stock)</p></div>
    </div>
    
    <!-- SCRIPT MUST BE PLACED AT THE END OF BODY, AFTER ALL HTML ELEMENTS -->
    <script>
        // This runs after the entire page is loaded
        document.addEventListener('DOMContentLoaded', function() {
            var usernameField = document.getElementById('username');
            if (usernameField) {
                usernameField.focus();
                console.log('Username field focused');
            } else {
                console.log('Username field not found');
            }
        });
        
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;
            const errorDiv = document.getElementById('errorMsg');
            const btn = document.querySelector('.btn-login');
            
            errorDiv.classList.add('hidden');
            btn.disabled = true;
            btn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Logging in...';
            
            try {
                const response = await fetch('login_api.php', { 
                    method: 'POST', 
                    headers: { 'Content-Type': 'application/json' }, 
                    body: JSON.stringify({ username, password }) 
                });
                const result = await response.json();
                
                if(result.success) { 
                    window.location.href = 'dashboard.php'; 
                } else { 
                    errorDiv.classList.remove('hidden'); 
                    errorDiv.innerHTML = result.message;
                    
                    if(result.remaining_attempts !== undefined && result.remaining_attempts !== null) {
                        errorDiv.innerHTML += '<br><span class="text-xs">⚠️ ' + result.remaining_attempts + ' attempts remaining before account lock.</span>';
                    }
                    
                    document.getElementById('password').value = '';
                    document.getElementById('username').focus();
                    document.getElementById('username').select();
                }
            } catch(error) { 
                errorDiv.classList.remove('hidden'); 
                errorDiv.innerHTML = 'Connection error. Make sure XAMPP is running.';
                document.getElementById('username').focus();
            } finally { 
                btn.disabled = false; 
                btn.innerHTML = 'Login'; 
            }
        });
    </script>
</body>
</html>