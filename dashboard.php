<?php
// Add your page-specific PHP code here (session check, role check, etc.)
// Example for dashboard.php:
require_once 'config.php';
if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit;
}
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Dashboard - SuperMarket Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        /* Sidebar styles */
        .sidebar-link { transition: all 0.3s ease; display: block; white-space: nowrap; overflow: hidden; }
        .sidebar-link:hover { background-color: rgba(255,255,255,0.1); padding-left: 1.5rem; }
        .stat-card { transition: transform 0.2s, box-shadow 0.2s; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); }
        .welcome-banner { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        
        /* Sidebar collapsed state */
        .sidebar-collapsed .desktop-sidebar { width: 70px !important; }
        .sidebar-collapsed .desktop-sidebar .sidebar-link span,
        .sidebar-collapsed .desktop-sidebar .logo-text,
        .sidebar-collapsed .desktop-sidebar .user-info span,
        .sidebar-collapsed .desktop-sidebar .nav-text { display: none !important; }
        .sidebar-collapsed .desktop-sidebar .sidebar-link i { margin-right: 0 !important; font-size: 1.5rem !important; text-align: center; width: 100%; }
        .sidebar-collapsed .desktop-sidebar .sidebar-link { text-align: center; padding: 0.75rem 0 !important; }
        .sidebar-collapsed .desktop-sidebar .p-5 { text-align: center; padding: 1rem 0 !important; }
        .sidebar-collapsed .desktop-sidebar .p-5 .logo-icon { font-size: 2rem; }
        .sidebar-collapsed .main-content { margin-left: 70px !important; }
        .sidebar-collapsed .desktop-sidebar .absolute.bottom-0 .flex { justify-content: center !important; }
        .sidebar-collapsed .desktop-sidebar .absolute.bottom-0 .flex span { display: none !important; }
        
        /* Sidebar toggle button */
        .sidebar-toggle-btn {
            position: fixed;
            left: 1rem;
            bottom: 1rem;
            z-index: 1070;
            background: #4f46e5;
            color: white;
            padding: 0.5rem;
            border-radius: 0.5rem;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            transition: all 0.3s;
        }
        .sidebar-toggle-btn:hover { transform: scale(1.05); }
        
        /* Mobile responsive styles */
        @media (max-width: 768px) {
            .desktop-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                position: fixed;
                z-index: 1050;
                height: 100%;
                overflow-y: auto;
                width: 280px !important;
            }
            .desktop-sidebar.open {
                transform: translateX(0);
            }
            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 1040;
                display: none;
            }
            .sidebar-overlay.active {
                display: block;
            }
            .main-content {
                margin-left: 0 !important;
                padding-top: 4rem !important;
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }
            .menu-btn {
                display: block;
                position: fixed;
                top: 1rem;
                left: 1rem;
                z-index: 1060;
                background: #4f46e5;
                color: white;
                padding: 0.5rem;
                border-radius: 0.5rem;
                cursor: pointer;
                box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            }
            .close-sidebar-btn {
                display: block;
                position: absolute;
                top: 1rem;
                right: 1rem;
                background: none;
                border: none;
                color: white;
                font-size: 1.5rem;
                cursor: pointer;
            }
            .sidebar-toggle-btn { display: none; }
            .stats-grid { grid-template-columns: repeat(2, 1fr) !important; gap: 0.75rem !important; }
            .stat-card { padding: 1rem !important; }
            .stat-card .text-3xl { font-size: 1.5rem !important; }
            .welcome-banner { padding: 1rem !important; }
            .welcome-banner .text-4xl { font-size: 1.5rem !important; }
            .dark-mode-toggle { top: 0.75rem !important; right: 0.75rem !important; padding: 0.35rem !important; }
            .overflow-x-auto { overflow-x: auto; -webkit-overflow-scrolling: touch; }
            table { min-width: 500px; }
        }
        @media (min-width: 769px) {
            .menu-btn { display: none; }
            .close-sidebar-btn { display: none; }
            .sidebar-toggle-btn { display: flex; }
        }

        *:focus { outline: none !important; box-shadow: none !important; }

        .dark-mode-toggle {
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 0.5rem;
            background: #e2e8f0;
            color: #1e293b;
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 1060;
            transition: all 0.3s;
        }
        .dark-mode-toggle:hover { transform: scale(1.05); }

        body.dark-mode { background-color: #1a1a2e; color: #eee; }
        body.dark-mode .bg-white { background-color: #16213e !important; color: #eee !important; }
        body.dark-mode .bg-gray-100,
        body.dark-mode .bg-gray-50 { background-color: #0f0f1a !important; }
        body.dark-mode .border,
        body.dark-mode .border-b,
        body.dark-mode .border-t,
        body.dark-mode .border-l { border-color: #2d2d44 !important; }
        body.dark-mode .text-gray-500,
        body.dark-mode .text-gray-600,
        body.dark-mode .text-gray-700 { color: #aaa !important; }
        body.dark-mode .text-gray-800 { color: #ddd !important; }
        body.dark-mode .dark-mode-toggle { background: #334155; color: #f1f5f9; }
        body.dark-mode input,
        body.dark-mode select,
        body.dark-mode textarea { background-color: #1e293b !important; border-color: #334155 !important; color: #f1f5f9 !important; }
        body.dark-mode input:focus,
        body.dark-mode select:focus,
        body.dark-mode textarea:focus { border-color: #4f46e5 !important; outline: none !important; box-shadow: none !important; }
        body.dark-mode input::placeholder,
        body.dark-mode textarea::placeholder { color: #94a3b8 !important; }
        body.dark-mode .border-l-4.border-indigo-500 { border-left-color: #818cf8 !important; }
        body.dark-mode .border-l-4.border-red-500 { border-left-color: #f87171 !important; }
        body.dark-mode .border-l-4.border-green-500 { border-left-color: #4ade80 !important; }
        body.dark-mode .border-l-4.border-yellow-500 { border-left-color: #facc15 !important; }
        body.dark-mode .border-l-4.border-blue-500 { border-left-color: #60a5fa !important; }
        body.dark-mode .border-l-4.border-purple-500 { border-left-color: #c084fc !important; }
        body.dark-mode .border-l-4.border-emerald-500 { border-left-color: #34d399 !important; }
        body.dark-mode .bg-indigo-100 { background-color: #1e2a4a !important; }
        body.dark-mode .bg-red-100 { background-color: #3b1e2a !important; }
        body.dark-mode .bg-green-100 { background-color: #1a3b2a !important; }
        body.dark-mode .bg-yellow-100 { background-color: #3b3a1a !important; }
        body.dark-mode .bg-blue-100 { background-color: #1a2a3b !important; }
        body.dark-mode .bg-purple-100 { background-color: #2a1a3b !important; }
        body.dark-mode .text-indigo-600 { color: #a5b4fc !important; }
        body.dark-mode .text-red-600 { color: #fca5a5 !important; }
        body.dark-mode .text-green-600 { color: #86efac !important; }
        body.dark-mode .text-yellow-600 { color: #fde047 !important; }
        body.dark-mode .text-blue-600 { color: #93c5fd !important; }
        body.dark-mode .text-purple-600 { color: #c084fc !important; }
        body.dark-mode .text-emerald-600 { color: #6ee7b7 !important; }
        body.dark-mode table td,
        body.dark-mode table th { border-color: #2d2d44 !important; }
        body.dark-mode .hover\:bg-gray-50:hover { background-color: #2d2d44 !important; }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Dark Mode Toggle -->
    <button onclick="toggleDarkMode()" class="dark-mode-toggle shadow-lg"><i id="darkModeIcon" class='bx bx-moon text-xl'></i></button>
    
    <!-- Hamburger Menu Button (Mobile only) -->
    <div class="menu-btn" onclick="toggleSidebar()">
        <i class='bx bx-menu text-2xl'></i>
    </div>
    
    <!-- Sidebar Toggle Button (Desktop only) -->
    <button class="sidebar-toggle-btn" onclick="toggleCollapseSidebar()" title="Toggle Sidebar">
        <i class='bx bx-chevron-left text-xl' id="toggleIcon"></i>
    </button>
    
    <!-- Sidebar Overlay (Mobile only) -->
    <div id="sidebarOverlay" class="sidebar-overlay" onclick="closeSidebar()"></div>
    
    <div class="flex h-screen" id="appContainer">
        <div id="sidebar" class="desktop-sidebar w-64 bg-indigo-800 text-white fixed h-full">
            <button class="close-sidebar-btn" onclick="closeSidebar()">
                <i class='bx bx-x'></i>
            </button>
            <div class="p-5 border-b border-indigo-700 mt-8 md:mt-0">
                <div class="logo-icon text-2xl">🏪</div>
                <div class="logo-text font-bold text-xl mt-1">SuperMarket Pro</div>
            </div>
            <nav class="mt-5">
                <a href="dashboard.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700 <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'bg-indigo-700' : ''; ?>">
                    <i class='bx bxs-dashboard mr-2'></i> <span class="nav-text">Dashboard</span>
                </a>
                <a href="categories.php" id="categoriesLink" class="sidebar-link block py-3 px-5 hover:bg-indigo-700 <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'bg-indigo-700' : ''; ?>" <?php echo ($role !== 'admin') ? 'style="display:none"' : ''; ?>>
                    <i class='bx bxs-category mr-2'></i> <span class="nav-text">Categories</span>
                </a>
                <a href="products.php" id="productsLink" class="sidebar-link block py-3 px-5 hover:bg-indigo-700 <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'bg-indigo-700' : ''; ?>" <?php echo ($role === 'cashier') ? 'style="display:none"' : ''; ?>>
                    <i class='bx bxs-box mr-2'></i> <span class="nav-text">Products</span>
                </a>
                <a href="sales.php" id="salesLink" class="sidebar-link block py-3 px-5 hover:bg-indigo-700 <?php echo basename($_SERVER['PHP_SELF']) == 'sales.php' ? 'bg-indigo-700' : ''; ?>" <?php echo ($role === 'stock_manager') ? 'style="display:none"' : ''; ?>>
                    <i class='bx bxs-cart-add mr-2'></i> <span class="nav-text">POS / Sales</span>
                </a>
                <a href="stock.php" id="stockLink" class="sidebar-link block py-3 px-5 hover:bg-indigo-700 <?php echo basename($_SERVER['PHP_SELF']) == 'stock.php' ? 'bg-indigo-700' : ''; ?>" <?php echo ($role === 'cashier') ? 'style="display:none"' : ''; ?>>
                    <i class='bx bxs-truck mr-2'></i> <span class="nav-text">Stock In</span>
                </a>
                <a href="reports.php" id="reportsLink" class="sidebar-link block py-3 px-5 hover:bg-indigo-700 <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'bg-indigo-700' : ''; ?>" <?php echo ($role !== 'admin') ? 'style="display:none"' : ''; ?>>
                    <i class='bx bxs-report mr-2'></i> <span class="nav-text">Reports</span>
                </a>
                <?php if($role === 'admin'): ?>
                <a href="users.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700 <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'bg-indigo-700' : ''; ?>">
                    <i class='bx bxs-group mr-2'></i> <span class="nav-text">Manage Users</span>
                </a>
                <a href="logs.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700 <?php echo basename($_SERVER['PHP_SELF']) == 'logs.php' ? 'bg-indigo-700' : ''; ?>">
                    <i class='bx bxs-log-circle mr-2'></i> 📋 <span class="nav-text">Activity Logs</span>
                </a>
                <a href="wholesale_customers.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700 <?php echo basename($_SERVER['PHP_SELF']) == 'wholesale_customers.php' ? 'bg-indigo-700' : ''; ?>">
                    <i class='bx bxs-business mr-2'></i> <span class="nav-text">Wholesale Customers</span>
                </a>
                <?php endif; ?>
            </nav>
            <div class="absolute bottom-0 w-full p-4 border-t border-indigo-700">
                <div class="flex items-center justify-between user-info">
                    <i class='bx bx-user-circle text-xl'></i>
                    <span class="truncate"><?php echo $_SESSION['full_name']; ?> (<?php echo $_SESSION['role']; ?>)</span>
                    <a href="logout.php" class="hover:text-red-300"><i class='bx bx-log-out text-xl'></i></a>
                </div>
            </div>
        </div>

        <div class="main-content ml-64 flex-1 p-6">
            <!-- PAGE CONTENT GOES HERE -->
            <h1 class="text-2xl md:text-3xl font-bold mb-6">Dashboard</h1>
            
            <!-- Welcome Banner -->
            <div class="welcome-banner rounded-xl shadow-lg p-4 md:p-6 mb-6 md:mb-8 text-white">
                <div class="flex flex-wrap justify-between items-center">
                    <div>
                        <h1 class="text-lg md:text-2xl font-bold mb-1">Welcome back, <?php echo $_SESSION['full_name']; ?>!</h1>
                        <p class="text-indigo-100 text-xs md:text-sm">Here's what's happening with your store today.</p>
                    </div>
                    <div class="text-right">
                        <div class="text-xl md:text-4xl font-bold" id="currentDateTime"></div>
                        <p class="text-indigo-100 text-xs md:text-sm">Store Status: Active 🇬🇭</p>
                    </div>
                </div>
            </div>

            <!-- Stats Cards - Row 1 -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-6 mb-6 stats-grid">
                <div class="stat-card bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-indigo-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-xs md:text-sm mb-1">Total Products</p>
                            <p class="text-xl md:text-3xl font-bold text-indigo-600 dark:text-indigo-400" id="totalProducts">0</p>
                        </div>
                        <div class="w-8 h-8 md:w-12 md:h-12 bg-indigo-100 dark:bg-indigo-900 rounded-full flex items-center justify-center">
                            <i class='bx bxs-package text-xl md:text-2xl text-indigo-600 dark:text-indigo-300'></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-red-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-xs md:text-sm mb-1">Low Stock Items</p>
                            <p class="text-xl md:text-3xl font-bold text-red-600 dark:text-red-400" id="lowStockCount">0</p>
                        </div>
                        <div class="w-8 h-8 md:w-12 md:h-12 bg-red-100 dark:bg-red-900 rounded-full flex items-center justify-center">
                            <i class='bx bxs-error-alt text-xl md:text-2xl text-red-600 dark:text-red-300'></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-xs md:text-sm mb-1">Today's Sales</p>
                            <p class="text-xl md:text-3xl font-bold text-green-600 dark:text-green-400" id="todaySales">GH₵0.00</p>
                        </div>
                        <div class="w-8 h-8 md:w-12 md:h-12 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center">
                            <i class='bx bxs-shopping-bag text-xl md:text-2xl text-green-600 dark:text-green-300'></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-yellow-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-xs md:text-sm mb-1">Inventory Value</p>
                            <p class="text-xl md:text-3xl font-bold text-yellow-600 dark:text-yellow-400" id="inventoryValue">GH₵0.00</p>
                        </div>
                        <div class="w-8 h-8 md:w-12 md:h-12 bg-yellow-100 dark:bg-yellow-900 rounded-full flex items-center justify-center">
                            <i class='bx bxs-bank text-xl md:text-2xl text-yellow-600 dark:text-yellow-300'></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards - Row 2 -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 md:gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-xs md:text-sm mb-1">Today's Transactions</p>
                            <p class="text-xl md:text-2xl font-bold text-blue-600 dark:text-blue-400" id="todayTransactions">0</p>
                        </div>
                        <i class='bx bxs-receipt text-2xl md:text-3xl text-blue-400'></i>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-xs md:text-sm mb-1">Average Sale Value</p>
                            <p class="text-xl md:text-2xl font-bold text-purple-600 dark:text-purple-400" id="avgSaleValue">GH₵0.00</p>
                        </div>
                        <i class='bx bxs-bar-chart-alt-2 text-2xl md:text-3xl text-purple-400'></i>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-xs md:text-sm mb-1">Today's Profit</p>
                            <p class="text-xl md:text-2xl font-bold text-emerald-600 dark:text-emerald-400" id="todayProfit">GH₵0.00</p>
                        </div>
                        <i class='bx bxs-trending-up text-2xl md:text-3xl text-emerald-400'></i>
                    </div>
                </div>
            </div>

            <!-- Low Stock Alerts Table -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg md:text-xl font-bold text-gray-800 dark:text-gray-200">⚠️ Low Stock Alerts</h2>
                    <p class="text-xs md:text-sm text-gray-500 dark:text-gray-400 mt-1">Products that need immediate reordering</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[400px]">
                        <thead>
                            <tr class="bg-gray-50 border-b dark:bg-gray-800 dark:border-gray-700">
                                <th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Product Name</th>
                                <th class="px-3 md:px-6 py-2 md:py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Stock</th>
                                <th class="px-3 md:px-6 py-2 md:py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Min Level</th>
                                <th class="px-3 md:px-6 py-2 md:py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                <th class="px-3 md:px-6 py-2 md:py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody id="lowStockTable" class="divide-y divide-gray-200 dark:divide-gray-700">
                            <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sidebar state for desktop collapse
        let isSidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        
        function toggleCollapseSidebar() {
            isSidebarCollapsed = !isSidebarCollapsed;
            const container = document.getElementById('appContainer');
            const icon = document.getElementById('toggleIcon');
            
            if (isSidebarCollapsed) {
                container.classList.add('sidebar-collapsed');
                icon.classList.remove('bx-chevron-left');
                icon.classList.add('bx-chevron-right');
                localStorage.setItem('sidebarCollapsed', 'true');
            } else {
                container.classList.remove('sidebar-collapsed');
                icon.classList.remove('bx-chevron-right');
                icon.classList.add('bx-chevron-left');
                localStorage.setItem('sidebarCollapsed', 'false');
            }
        }
        
        // Apply saved state on page load
        if (isSidebarCollapsed && window.innerWidth > 768) {
            document.getElementById('appContainer').classList.add('sidebar-collapsed');
            document.getElementById('toggleIcon')?.classList.remove('bx-chevron-left');
            document.getElementById('toggleIcon')?.classList.add('bx-chevron-right');
        }
        
        // Mobile sidebar functions
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
        }
        
        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        }
        
        // Close sidebar when clicking on a link (for mobile)
        document.querySelectorAll('#sidebar a').forEach(link => {
            link.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    setTimeout(() => {
                        closeSidebar();
                    }, 150);
                }
            });
        });
        
        // Handle window resize - reset sidebar state if needed
        window.addEventListener('resize', function() {
            if (window.innerWidth <= 768) {
                document.getElementById('appContainer').classList.remove('sidebar-collapsed');
            } else if (isSidebarCollapsed) {
                document.getElementById('appContainer').classList.add('sidebar-collapsed');
            }
        });

        function toggleDarkMode() {
            document.body.classList.toggle('dark-mode');
            const icon = document.getElementById('darkModeIcon');
            if(document.body.classList.contains('dark-mode')) {
                icon.classList.remove('bx-moon');
                icon.classList.add('bx-sun');
                localStorage.setItem('darkMode', 'enabled');
            } else {
                icon.classList.remove('bx-sun');
                icon.classList.add('bx-moon');
                localStorage.setItem('darkMode', 'disabled');
            }
        }

        if(localStorage.getItem('darkMode') === 'enabled') {
            document.body.classList.add('dark-mode');
            document.getElementById('darkModeIcon')?.classList.remove('bx-moon');
            document.getElementById('darkModeIcon')?.classList.add('bx-sun');
        }

        function formatMoney(amount) {
            return 'GH₵' + parseFloat(amount || 0).toFixed(2);
        }

        function updateDateTime() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateElem = document.getElementById('currentDateTime');
            if(dateElem) {
                dateElem.innerHTML = now.toLocaleDateString('en-US', options);
            }
        }
        setInterval(updateDateTime, 1000);
        updateDateTime();

        async function loadDashboard() {
            try {
                let response = await fetch('api.php?action=get_products');
                let products = await response.json();
                document.getElementById('totalProducts').innerText = products.length || 0;
                
                let inventoryValue = 0;
                for(let i = 0; i < products.length; i++) {
                    inventoryValue += (products[i].current_stock || 0) * (products[i].cost_price || 0);
                }
                document.getElementById('inventoryValue').innerText = formatMoney(inventoryValue);
                
                response = await fetch('api.php?action=get_low_stock');
                let lowStock = await response.json();
                document.getElementById('lowStockCount').innerText = lowStock.length || 0;
                
                let tableBody = document.getElementById('lowStockTable');
                if(lowStock.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-green-600 dark:text-green-400"><i class="bx bx-check-circle text-2xl"></i><br>No low stock items found<\/td><\/tr>';
                } else {
                    let html = '';
                    for(let i = 0; i < lowStock.length; i++) {
                        let p = lowStock[i];
                        html += '<tr class="border-b hover:bg-gray-50 dark:hover:bg-gray-800">';
                        html += '<td class="px-3 md:px-6 py-2 md:py-3 font-medium dark:text-gray-300 text-sm md:text-base">' + escapeHtml(p.name) + '<\/td>';
                        html += '<td class="px-3 md:px-6 py-2 md:py-3 text-center"><span class="font-bold text-red-600 dark:text-red-400">' + p.current_stock + '<\/span><\/td>';
                        html += '<td class="px-3 md:px-6 py-2 md:py-3 text-center dark:text-gray-400 text-sm">' + p.min_stock + '<\/td>';
                        html += '<td class="px-3 md:px-6 py-2 md:py-3 text-center"><span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200">⚠️ Critical<\/span><\/td>';
                        html += '<td class="px-3 md:px-6 py-2 md:py-3 text-center"><a href="stock.php" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 text-xs md:text-sm font-medium">Restock →<\/a><\/td>';
                        html += '<\/tr>';
                    }
                    tableBody.innerHTML = html;
                }
                
                response = await fetch('api.php?action=get_daily_sales');
                let sales = await response.json();
                document.getElementById('todaySales').innerText = formatMoney(sales.total || 0);
                document.getElementById('todayTransactions').innerText = sales.count || 0;
                
                if(sales.count > 0) {
                    document.getElementById('avgSaleValue').innerText = formatMoney(sales.total / sales.count);
                } else {
                    document.getElementById('avgSaleValue').innerText = formatMoney(0);
                }
                
                response = await fetch('api.php?action=get_profit_report');
                let profitData = await response.json();
                let todayProfit = 0;
                if(profitData && !profitData.error) {
                    let products = profitData.products || profitData;
                    for(let i = 0; i < products.length; i++) {
                        todayProfit += parseFloat(products[i].profit || 0);
                    }
                }
                document.getElementById('todayProfit').innerText = formatMoney(todayProfit);
                
            } catch(e) {
                console.error('Error loading dashboard:', e);
            }
        }

        function escapeHtml(text) {
            if(!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        loadDashboard();
        setInterval(loadDashboard, 30000);
    </script>
</body>
</html>