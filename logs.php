<?php
require_once 'config.php';
if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes, viewport-fit=cover">
    <title>Activity Logs - SuperMarket Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        .sidebar-link { transition: all 0.3s ease; display: block; white-space: nowrap; overflow: hidden; }
        .sidebar-link:hover { background-color: rgba(255,255,255,0.1); padding-left: 1.5rem; }
        .filter-btn { transition: all 0.2s; }
        .filter-btn.active { background-color: #4f46e5; color: white; }
        .filter-btn:not(.active) { background-color: #e5e7eb; color: #374151; }
        .filter-btn:not(.active):hover { background-color: #d1d5db; }
        .action-badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .action-login { background-color: #dbeafe; color: #1e40af; }
        .action-logout { background-color: #fef3c7; color: #92400e; }
        .action-sale { background-color: #dcfce7; color: #166534; }
        .action-add_product { background-color: #e0e7ff; color: #3730a3; }
        .action-edit_product { background-color: #fef9c3; color: #854d0e; }
        .action-delete_product { background-color: #fee2e2; color: #991b1b; }
        .action-stock_in { background-color: #cffafe; color: #0e7490; }
        .action-login_failed { background-color: #fecaca; color: #b91c1c; }
        .action-add_user { background-color: #e9d5ff; color: #6b21a5; }
        .action-edit_user { background-color: #fde68a; color: #92400e; }
        .action-delete_user { background-color: #fecaca; color: #b91c1c; }
        .action-default { background-color: #f3f4f6; color: #374151; }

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

        /* ========== MOBILE RESPONSIVENESS ========== */
        @media (max-width: 768px) {
            /* Sidebar */
            .desktop-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                position: fixed;
                z-index: 1050;
                height: 100%;
                overflow-y: auto;
                width: 280px !important;
                background-color: #1e1b4b !important;
            }
            .desktop-sidebar.open { transform: translateX(0); }
            
            /* Overlay */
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
            .sidebar-overlay.active { display: block; }
            
            /* Main content */
            .main-content {
                margin-left: 0 !important;
                padding: 0.75rem !important;
                width: 100% !important;
                overflow-x: hidden !important;
            }
            
            /* Hamburger menu */
            .menu-btn {
                display: block;
                position: fixed;
                top: 0.75rem;
                left: 0.75rem;
                z-index: 1060;
                background: #4f46e5;
                color: white;
                padding: 0.5rem;
                border-radius: 0.5rem;
                cursor: pointer;
                box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            }
            
            /* Close sidebar button */
            .close-sidebar-btn {
                display: block;
                position: absolute;
                top: 0.75rem;
                right: 0.75rem;
                background: none;
                border: none;
                color: white;
                font-size: 1.5rem;
                cursor: pointer;
            }
            
            /* Hide desktop toggle on mobile */
            .sidebar-toggle-btn { display: none !important; }
            
            /* Page title */
            h1.text-3xl {
                font-size: 1.35rem !important;
                padding-right: 2rem !important;
                margin-bottom: 1rem !important;
            }
            
            /* Filter buttons row */
            .flex.flex-wrap.gap-2 {
                gap: 0.5rem !important;
                margin-bottom: 1rem !important;
            }
            
            .filter-btn {
                padding: 0.35rem 0.7rem !important;
                font-size: 0.7rem !important;
                border-radius: 0.5rem !important;
            }
            
            /* Action type filter section */
            .bg-white.rounded-xl.shadow-sm.p-4 {
                padding: 0.75rem !important;
                margin-bottom: 1rem !important;
            }
            
            .flex.flex-wrap.items-center.gap-3 {
                gap: 0.5rem !important;
            }
            
            .text-sm.font-medium {
                font-size: 0.75rem !important;
            }
            
            select.p-2.border.rounded-lg {
                padding: 0.35rem !important;
                font-size: 0.75rem !important;
            }
            
            button.px-4.py-2.rounded-lg {
                padding: 0.35rem 0.7rem !important;
                font-size: 0.7rem !important;
            }
            
            /* Search bar */
            .search-input {
                padding: 0.6rem 0.6rem 0.6rem 2.2rem !important;
                font-size: 0.85rem !important;
            }
            
            /* Stats cards - 2 columns on mobile */
            .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-4 {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.75rem !important;
                margin-bottom: 1rem !important;
            }
            
            .bg-white.rounded-xl.shadow-sm.p-6 {
                padding: 0.75rem !important;
            }
            
            .text-3xl {
                font-size: 1.25rem !important;
            }
            
            .text-sm {
                font-size: 0.65rem !important;
            }
            
            /* Table container */
            .overflow-x-auto {
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch !important;
            }
            
            /* Table */
            table {
                min-width: 550px !important;
            }
            
            table th, table td {
                padding: 0.5rem 0.6rem !important;
                font-size: 0.7rem !important;
            }
            
            /* Action badges */
            .action-badge {
                font-size: 0.6rem !important;
                padding: 2px 6px !important;
            }
            
            /* Dark mode toggle */
            .dark-mode-toggle {
                top: 0.75rem !important;
                right: 0.75rem !important;
                padding: 0.35rem !important;
                z-index: 1060 !important;
            }
        }
        
        /* Desktop styles */
        @media (min-width: 769px) {
            .menu-btn { display: none !important; }
            .close-sidebar-btn { display: none !important; }
            .sidebar-toggle-btn { display: flex !important; }
        }
        
        /* Extra small devices */
        @media (max-width: 480px) {
            .main-content {
                padding: 0.5rem !important;
            }
            
            h1.text-3xl {
                font-size: 1.2rem !important;
            }
            
            .filter-btn {
                padding: 0.25rem 0.5rem !important;
                font-size: 0.65rem !important;
            }
            
            .text-3xl {
                font-size: 1rem !important;
            }
            
            table th, table td {
                padding: 0.4rem 0.4rem !important;
                font-size: 0.65rem !important;
            }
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

        /* Dark Mode Styles */
        body.dark-mode { background-color: #1a1a2e; color: #eee; }
        body.dark-mode .bg-white { background-color: #16213e !important; color: #eee !important; }
        body.dark-mode .bg-gray-100, body.dark-mode .bg-gray-50 { background-color: #0f0f1a !important; }
        body.dark-mode .border, body.dark-mode .border-b, body.dark-mode .border-t, body.dark-mode .border-l { border-color: #2d2d44 !important; }
        body.dark-mode .text-gray-500, body.dark-mode .text-gray-600, body.dark-mode .text-gray-700 { color: #aaa !important; }
        body.dark-mode .text-gray-800 { color: #ddd !important; }
        body.dark-mode .dark-mode-toggle { background: #334155; color: #f1f5f9; }
        body.dark-mode input, body.dark-mode select, body.dark-mode textarea { background-color: #1e293b !important; border-color: #334155 !important; color: #e2e8f0 !important; }
        
        body.dark-mode .action-login { background-color: #1e3a5f; color: #93c5fd; }
        body.dark-mode .action-logout { background-color: #5f3a1e; color: #fcd34d; }
        body.dark-mode .action-sale { background-color: #1a5f3a; color: #86efac; }
        body.dark-mode .action-add_product { background-color: #2a3a5f; color: #a5b4fc; }
        body.dark-mode .action-edit_product { background-color: #5f5a1e; color: #fde047; }
        body.dark-mode .action-delete_product { background-color: #5f1e1e; color: #fca5a5; }
        body.dark-mode .action-stock_in { background-color: #1e5f5f; color: #67e8f9; }
        body.dark-mode .action-login_failed { background-color: #5f1e1e; color: #fca5a5; }
        body.dark-mode .action-add_user { background-color: #3a1e5f; color: #c084fc; }
        body.dark-mode .action-edit_user { background-color: #5f4a1e; color: #fde047; }
        body.dark-mode .action-delete_user { background-color: #5f1e1e; color: #fca5a5; }
        body.dark-mode .action-default { background-color: #2d2d44; color: #cbd5e1; }
        
        body.dark-mode .filter-btn:not(.active) { background-color: #334155 !important; color: #e2e8f0 !important; }
        body.dark-mode .filter-btn.active { background-color: #4f46e5 !important; }
        body.dark-mode .border-l-4.border-indigo-500 { border-left-color: #4f46e5 !important; }
        body.dark-mode .border-l-4.border-green-500 { border-left-color: #22c55e !important; }
        body.dark-mode .border-l-4.border-blue-500 { border-left-color: #3b82f6 !important; }
        body.dark-mode .border-l-4.border-purple-500 { border-left-color: #a855f7 !important; }
        body.dark-mode table td, body.dark-mode table th { border-color: #2d2d44 !important; }

        /* Dark mode hover fix */
        body.dark-mode tr:hover,
        body.dark-mode tr:hover td,
        body.dark-mode tr:hover td span,
        body.dark-mode tr:hover td div,
        body.dark-mode tbody tr:hover,
        body.dark-mode tbody tr:hover td,
        body.dark-mode .border-b:hover,
        body.dark-mode .border-b:hover td,
        body.dark-mode .sidebar-link:hover,
        body.dark-mode .sidebar-link:hover span,
        body.dark-mode button:hover,
        body.dark-mode .filter-btn:hover {
            color: #ffffff !important;
        }
        body.dark-mode tr:hover,
        body.dark-mode tbody tr:hover,
        body.dark-mode .border-b:hover {
            background-color: #334155 !important;
        }

        .search-input { transition: all 0.2s ease; }
        .search-input:focus { border-color: #4f46e5; box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.2); }
    </style>
</head>
<body class="bg-gray-100">
    <button onclick="toggleDarkMode()" class="dark-mode-toggle shadow-lg"><i id="darkModeIcon" class='bx bx-moon text-xl'></i></button>
    <div class="menu-btn" onclick="toggleSidebar()"><i class='bx bx-menu text-2xl'></i></div>
    <button class="sidebar-toggle-btn" onclick="toggleCollapseSidebar()" title="Toggle Sidebar"><i class='bx bx-chevron-left text-xl' id="toggleIcon"></i></button>
    <div id="sidebarOverlay" class="sidebar-overlay" onclick="closeSidebar()"></div>
    
    <div class="flex h-screen" id="appContainer">
        <div id="sidebar" class="desktop-sidebar w-64 bg-indigo-800 text-white fixed h-full">
            <button class="close-sidebar-btn" onclick="closeSidebar()"><i class='bx bx-x'></i></button>
            <div class="p-5 border-b border-indigo-700 mt-8 md:mt-0">
                <div class="logo-icon text-2xl">🏪</div>
                <div class="logo-text font-bold text-xl mt-1">SuperMarket Pro</div>
            </div>
            <nav class="mt-5">
                <a href="dashboard.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-dashboard mr-2'></i> <span class="nav-text">Dashboard</span></a>
                <a href="categories.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-category mr-2'></i> <span class="nav-text">Categories</span></a>
                <a href="products.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-box mr-2'></i> <span class="nav-text">Products</span></a>
                <a href="sales.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-cart-add mr-2'></i> <span class="nav-text">POS / Sales</span></a>
                <a href="stock.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-truck mr-2'></i> <span class="nav-text">Stock In</span></a>
                <a href="reports.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-report mr-2'></i> <span class="nav-text">Reports</span></a>
                <a href="users.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-group mr-2'></i> <span class="nav-text">Manage Users</span></a>
                <a href="logs.php" class="sidebar-link block py-3 px-5 bg-indigo-700"><i class='bx bxs-log-circle mr-2'></i> 📋 <span class="nav-text">Activity Logs</span></a>
                <a href="wholesale_customers.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-business mr-2'></i> <span class="nav-text">Wholesale Customers</span></a>
            </nav>
            <div class="absolute bottom-0 w-full p-4 border-t border-indigo-700 user-info">
                <div class="flex items-center justify-between"><i class='bx bx-user-circle text-xl'></i><span class="truncate"><?php echo $_SESSION['full_name']; ?> (Admin)</span><a href="logout.php" class="hover:text-red-300"><i class='bx bx-log-out text-xl'></i></a></div>
            </div>
        </div>

        <div class="main-content ml-64 flex-1 p-6">
            <h1 class="text-2xl md:text-3xl font-bold mb-4 md:mb-6">📋 Activity Logs</h1>

            <!-- Filter Buttons - Responsive row -->
            <div class="flex flex-wrap gap-2 mb-4 md:mb-6">
                <button onclick="setFilter('today')" id="filter_today" class="filter-btn px-3 md:px-4 py-1 md:py-2 rounded-lg font-medium text-xs md:text-sm">Today</button>
                <button onclick="setFilter('yesterday')" id="filter_yesterday" class="filter-btn px-3 md:px-4 py-1 md:py-2 rounded-lg font-medium text-xs md:text-sm">Yesterday</button>
                <button onclick="setFilter('week')" id="filter_week" class="filter-btn px-3 md:px-4 py-1 md:py-2 rounded-lg font-medium text-xs md:text-sm">This Week</button>
                <button onclick="setFilter('month')" id="filter_month" class="filter-btn px-3 md:px-4 py-1 md:py-2 rounded-lg font-medium text-xs md:text-sm">This Month</button>
                <button onclick="setFilter('custom')" id="filter_custom" class="filter-btn px-3 md:px-4 py-1 md:py-2 rounded-lg font-medium text-xs md:text-sm">Custom Range</button>
            </div>

            <!-- Action Type Filter -->
            <div class="bg-white rounded-xl shadow-sm p-3 md:p-4 mb-4 md:mb-6">
                <div class="flex flex-wrap items-center gap-2 md:gap-3">
                    <span class="text-xs md:text-sm font-medium text-gray-700">Action Type:</span>
                    <select id="actionFilter" class="p-1 md:p-2 border rounded-lg text-xs md:text-sm">
                        <option value="all">All Actions</option>
                        <option value="login">Login</option>
                        <option value="login_failed">Login Failed</option>
                        <option value="logout">Logout</option>
                        <option value="sale">Sale</option>
                        <option value="add_product">Add Product</option>
                        <option value="edit_product">Edit Product</option>
                        <option value="delete_product">Delete Product</option>
                        <option value="stock_in">Stock In</option>
                        <option value="add_user">Add User</option>
                        <option value="edit_user">Edit User</option>
                        <option value="delete_user">Delete User</option>
                    </select>
                    <button onclick="applyFilters()" class="bg-indigo-600 text-white px-3 md:px-4 py-1 md:py-2 rounded-lg text-xs md:text-sm hover:bg-indigo-700">Apply Filter</button>
                    <button onclick="resetFilters()" class="bg-gray-500 text-white px-3 md:px-4 py-1 md:py-2 rounded-lg text-xs md:text-sm hover:bg-gray-600">Reset</button>
                </div>
            </div>

            <!-- Search Bar -->
            <div class="mb-4 md:mb-6">
                <div class="relative">
                    <i class='bx bx-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-base md:text-xl'></i>
                    <input type="text" id="searchLogsInput" placeholder="Search by user, action, description, or IP address..." 
                           class="search-input w-full pl-8 md:pl-12 pr-3 md:pr-4 py-2 md:py-3 text-sm md:text-base border border-gray-300 rounded-xl focus:outline-none focus:border-indigo-500 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                </div>
                <p class="text-xs text-gray-500 mt-2" id="searchResultCount"></p>
            </div>

            <!-- Custom Date Range -->
            <div id="customRange" class="bg-white rounded-xl shadow-sm p-3 md:p-4 mb-4 md:mb-6 hidden">
                <div class="flex flex-wrap gap-2 md:gap-4 items-end">
                    <div><label class="block text-xs md:text-sm font-medium text-gray-700 mb-1">From Date</label><input type="date" id="startDate" class="p-1 md:p-2 border rounded-lg text-sm w-32 md:w-48"></div>
                    <div><label class="block text-xs md:text-sm font-medium text-gray-700 mb-1">To Date</label><input type="date" id="endDate" class="p-1 md:p-2 border rounded-lg text-sm w-32 md:w-48"></div>
                    <div><button onclick="applyCustomFilter()" class="bg-indigo-600 text-white px-4 md:px-6 py-1 md:py-2 rounded-lg text-sm hover:bg-indigo-700">Apply</button></div>
                </div>
            </div>

            <!-- Stats Cards - Responsive 2 columns on mobile -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-6 mb-4 md:mb-8">
                <div class="bg-white rounded-xl shadow-sm p-3 md:p-6 border-l-4 border-indigo-500"><p class="text-gray-500 text-xs md:text-sm mb-1">Total Logs</p><p class="text-xl md:text-3xl font-bold text-indigo-600 dark:text-indigo-400" id="totalLogs">0</p></div>
                <div class="bg-white rounded-xl shadow-sm p-3 md:p-6 border-l-4 border-green-500"><p class="text-gray-500 text-xs md:text-sm mb-1">Today's Logs</p><p class="text-xl md:text-3xl font-bold text-green-600 dark:text-green-400" id="todayLogs">0</p></div>
                <div class="bg-white rounded-xl shadow-sm p-3 md:p-6 border-l-4 border-blue-500"><p class="text-gray-500 text-xs md:text-sm mb-1">This Week</p><p class="text-xl md:text-3xl font-bold text-blue-600 dark:text-blue-400" id="weekLogs">0</p></div>
                <div class="bg-white rounded-xl shadow-sm p-3 md:p-6 border-l-4 border-purple-500"><p class="text-gray-500 text-xs md:text-sm mb-1">This Month</p><p class="text-xl md:text-3xl font-bold text-purple-600 dark:text-purple-400" id="monthLogs">0</p></div>
            </div>

            <!-- Logs Table -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-3 md:px-6 py-2 md:py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-base md:text-xl font-bold text-gray-800 dark:text-gray-200">📝 System Activity Logs</h2>
                    <p class="text-xs md:text-sm text-gray-500 dark:text-gray-400 mt-1">All user activities are recorded here for audit purposes</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[550px]">
                        <thead>
                            <tr class="bg-gray-50 border-b dark:bg-gray-800 dark:border-gray-700">
                                <th class="px-2 md:px-6 py-1 md:py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Time</th>
                                <th class="px-2 md:px-6 py-1 md:py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">User</th>
                                <th class="px-2 md:px-6 py-1 md:py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Action</th>
                                <th class="px-2 md:px-6 py-1 md:py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Description</th>
                                <th class="px-2 md:px-6 py-1 md:py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">IP Address</th>
                            </tr>
                        </thead>
                        <tbody id="logsTable" class="divide-y divide-gray-200 dark:divide-gray-700">
                            <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentFilter = 'today';
        let currentAction = 'all';
        let currentStartDate = '';
        let currentEndDate = '';
        let allLogsData = [];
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

        if (isSidebarCollapsed && window.innerWidth > 768) {
            document.getElementById('appContainer').classList.add('sidebar-collapsed');
            const icon = document.getElementById('toggleIcon');
            if(icon) {
                icon.classList.remove('bx-chevron-left');
                icon.classList.add('bx-chevron-right');
            }
        }

        function toggleSidebar() {
            document.getElementById('sidebar')?.classList.toggle('open');
            document.getElementById('sidebarOverlay')?.classList.toggle('active');
        }

        function closeSidebar() {
            document.getElementById('sidebar')?.classList.remove('open');
            document.getElementById('sidebarOverlay')?.classList.remove('active');
        }

        document.querySelectorAll('#sidebar a').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    setTimeout(() => closeSidebar(), 150);
                }
            });
        });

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

        function getYesterdayDate() {
            const yesterday = new Date();
            yesterday.setDate(yesterday.getDate() - 1);
            return yesterday.toISOString().split('T')[0];
        }

        document.getElementById('searchLogsInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            filterLogs(searchTerm);
        });

        function filterLogs(searchTerm) {
            if(!allLogsData || allLogsData.length === 0) return;
            
            if(searchTerm === '') {
                displayLogsTable(allLogsData);
                updateSearchResultCount(allLogsData.length, allLogsData.length);
                return;
            }
            
            const filtered = allLogsData.filter(log => 
                (log.username && log.username.toLowerCase().includes(searchTerm)) ||
                (log.user_name && log.user_name.toLowerCase().includes(searchTerm)) ||
                (log.action_type && log.action_type.toLowerCase().includes(searchTerm)) ||
                (log.description && log.description.toLowerCase().includes(searchTerm)) ||
                (log.ip_address && log.ip_address.toLowerCase().includes(searchTerm))
            );
            
            displayLogsTable(filtered);
            updateSearchResultCount(filtered.length, allLogsData.length);
        }

        function updateSearchResultCount(filteredCount, totalCount) {
            const countElement = document.getElementById('searchResultCount');
            if(countElement) {
                if(filteredCount === totalCount) {
                    countElement.innerHTML = `Showing all ${totalCount} logs`;
                } else {
                    countElement.innerHTML = `Found ${filteredCount} of ${totalCount} logs`;
                }
            }
        }

        function setFilter(filter) {
            currentFilter = filter;
            
            const buttons = ['today', 'yesterday', 'week', 'month', 'custom'];
            buttons.forEach(btn => {
                const element = document.getElementById(`filter_${btn}`);
                if(element) {
                    if(btn === filter) {
                        element.classList.add('active');
                    } else {
                        element.classList.remove('active');
                    }
                }
            });
            
            const customRange = document.getElementById('customRange');
            if(filter === 'custom') {
                customRange.classList.remove('hidden');
            } else {
                customRange.classList.add('hidden');
                loadLogs();
            }
        }

        function applyCustomFilter() {
            currentStartDate = document.getElementById('startDate').value;
            currentEndDate = document.getElementById('endDate').value;
            
            if(!currentStartDate || !currentEndDate) {
                alert('Please select both start and end dates');
                return;
            }
            
            loadLogs();
        }

        function applyFilters() {
            currentAction = document.getElementById('actionFilter').value;
            loadLogs();
        }

        function resetFilters() {
            document.getElementById('actionFilter').value = 'all';
            document.getElementById('startDate').value = '';
            document.getElementById('endDate').value = '';
            currentAction = 'all';
            currentStartDate = '';
            currentEndDate = '';
            setFilter('today');
        }

        function getActionBadgeClass(action) {
            const classes = {
                'login': 'action-login',
                'logout': 'action-logout',
                'sale': 'action-sale',
                'add_product': 'action-add_product',
                'edit_product': 'action-edit_product',
                'delete_product': 'action-delete_product',
                'stock_in': 'action-stock_in',
                'login_failed': 'action-login_failed',
                'add_user': 'action-add_user',
                'edit_user': 'action-edit_user',
                'delete_user': 'action-delete_user'
            };
            return classes[action] || 'action-default';
        }

        function getActionDisplayName(action) {
            const names = {
                'login': 'Login',
                'logout': 'Logout',
                'sale': 'Sale',
                'add_product': 'Add Product',
                'edit_product': 'Edit Product',
                'delete_product': 'Delete Product',
                'stock_in': 'Stock In',
                'login_failed': 'Login Failed',
                'add_user': 'Add User',
                'edit_user': 'Edit User',
                'delete_user': 'Delete User'
            };
            return names[action] || action;
        }

        function escapeHtml(text) {
            if(!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function displayLogsTable(logs) {
            const logsTable = document.getElementById('logsTable');
            if(!logs || logs.length === 0) {
                logsTable.innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No activity logs found<\/td><\/tr>';
                return;
            }
            
            let html = '';
            for(let i = 0; i < logs.length; i++) {
                const log = logs[i];
                const badgeClass = getActionBadgeClass(log.action_type);
                const displayName = getActionDisplayName(log.action_type);
                
                html += '<tr class="border-b hover:bg-gray-50 dark:hover:bg-gray-800">';
                html += '<td class="px-2 md:px-6 py-1 md:py-3 text-xs md:text-sm">' + new Date(log.created_at).toLocaleString() + '<\/td>';
                html += '<td class="px-2 md:px-6 py-1 md:py-3"><div class="font-medium text-xs md:text-sm">' + escapeHtml(log.username || 'System') + '</div><div class="text-xs text-gray-500">' + escapeHtml(log.user_name || '') + '</div><\/td>';
                html += '<td class="px-2 md:px-6 py-1 md:py-3"><span class="action-badge ' + badgeClass + ' text-xs">' + displayName + '</span><\/td>';
                html += '<td class="px-2 md:px-6 py-1 md:py-3 text-xs md:text-sm">' + escapeHtml(log.description || '-') + '<\/td>';
                html += '<td class="px-2 md:px-6 py-1 md:py-3 text-xs md:text-sm font-mono">' + escapeHtml(log.ip_address || '-') + '<\/td>';
                html += '<\/tr>';
            }
            logsTable.innerHTML = html;
        }

        async function loadLogs() {
            try {
                let url = 'api.php?action=get_activity_logs&limit=500';
                
                if (currentFilter === 'yesterday') {
                    const yesterday = getYesterdayDate();
                    url += '&start_date=' + yesterday + '&end_date=' + yesterday;
                } else if (currentFilter === 'custom' && currentStartDate && currentEndDate) {
                    url += '&start_date=' + currentStartDate + '&end_date=' + currentEndDate;
                } else if (currentFilter !== 'all' && currentFilter !== 'yesterday' && currentFilter !== 'custom') {
                    url += '&period=' + currentFilter;
                }
                
                if (currentAction !== 'all') {
                    url += '&action_type=' + currentAction;
                }
                
                const response = await fetch(url);
                const logs = await response.json();
                
                if(logs.error) {
                    console.error('Error:', logs.error);
                    return;
                }
                
                allLogsData = logs;
                updateStats(logs);
                displayLogsTable(logs);
                updateSearchResultCount(logs.length, logs.length);
                
                document.getElementById('searchLogsInput').value = '';
                
            } catch(e) {
                console.error('Error loading logs:', e);
                document.getElementById('logsTable').innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-red-500">Error loading logs: ' + e.message + '<\/td><\/tr>';
            }
        }

        function updateStats(logs) {
            const today = new Date();
            const todayStr = today.toISOString().split('T')[0];
            
            const weekStart = new Date();
            weekStart.setDate(weekStart.getDate() - weekStart.getDay());
            const weekStartStr = weekStart.toISOString().split('T')[0];
            
            const monthStart = new Date(today.getFullYear(), today.getMonth(), 1);
            const monthStartStr = monthStart.toISOString().split('T')[0];
            
            let todayCount = 0, weekCount = 0, monthCount = 0;
            
            for(let i = 0; i < logs.length; i++) {
                let logDate = logs[i].created_at;
                if (logDate.includes(' ')) {
                    logDate = logDate.split(' ')[0];
                } else if (logDate.includes('T')) {
                    logDate = logDate.split('T')[0];
                }
                
                if (logDate === todayStr) {
                    todayCount++;
                }
                if (logDate >= weekStartStr) {
                    weekCount++;
                }
                if (logDate >= monthStartStr) {
                    monthCount++;
                }
            }
            
            document.getElementById('totalLogs').innerText = logs.length;
            document.getElementById('todayLogs').innerText = todayCount;
            document.getElementById('weekLogs').innerText = weekCount;
            document.getElementById('monthLogs').innerText = monthCount;
        }

        setFilter('today');
    </script>
</body>
</html>