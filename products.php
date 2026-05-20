<?php
require_once 'config.php';
if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit;
}
$role = $_SESSION['role'];
// Only admin and stock_manager can access products
if($role === 'cashier') {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Products - SuperMarket Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        .sidebar-link { transition: all 0.3s ease; display: block; white-space: nowrap; overflow: hidden; }
        .sidebar-link:hover { background-color: rgba(255,255,255,0.1); padding-left: 1.5rem; }
        .stat-card { transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }
        .product-row { transition: all 0.2s; }
        .product-row:hover { background-color: #f3f4f6; }
        .low-stock { background-color: #fef2f2; }
        .low-stock:hover { background-color: #fee2e2; }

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

        @media (max-width: 768px) {
            .desktop-sidebar { transform: translateX(-100%); transition: transform 0.3s ease; position: fixed; z-index: 1050; height: 100%; overflow-y: auto; width: 280px !important; }
            .desktop-sidebar.open { transform: translateX(0); }
            .sidebar-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1040; display: none; }
            .sidebar-overlay.active { display: block; }
            .main-content { margin-left: 0 !important; padding-top: 4rem !important; padding-left: 1rem !important; padding-right: 1rem !important; }
            .menu-btn { display: block; position: fixed; top: 1rem; left: 1rem; z-index: 1060; background: #4f46e5; color: white; padding: 0.5rem; border-radius: 0.5rem; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
            .close-sidebar-btn { display: block; position: absolute; top: 1rem; right: 1rem; background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer; }
            .sidebar-toggle-btn { display: none; }
            .stats-grid { grid-template-columns: repeat(2, 1fr) !important; gap: 0.75rem !important; }
            .stat-card { padding: 1rem !important; }
            .stat-card .text-3xl { font-size: 1.5rem !important; }
            .dark-mode-toggle { top: 0.75rem !important; right: 0.75rem !important; padding: 0.35rem !important; }
            .overflow-x-auto { overflow-x: auto; -webkit-overflow-scrolling: touch; }
            table { min-width: 600px; }
            h1.text-3xl { font-size: 1.5rem !important; }
            .px-6 { padding-left: 1rem !important; padding-right: 1rem !important; }
            .py-4 { padding-top: 0.75rem !important; padding-bottom: 0.75rem !important; }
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
        body.dark-mode textarea {
            background-color: #1e293b !important;
            border-color: #334155 !important;
            color: #f1f5f9 !important;
        }

        body.dark-mode input:focus,
        body.dark-mode select:focus,
        body.dark-mode textarea:focus {
            border-color: #4f46e5 !important;
            outline: none !important;
            box-shadow: none !important;
        }

        body.dark-mode input::placeholder,
        body.dark-mode textarea::placeholder { color: #94a3b8 !important; }

        body.dark-mode .border-l-4.border-indigo-500 { border-left-color: #818cf8 !important; }
        body.dark-mode .border-l-4.border-green-500 { border-left-color: #4ade80 !important; }
        body.dark-mode .border-l-4.border-red-500 { border-left-color: #f87171 !important; }
        body.dark-mode .border-l-4.border-yellow-500 { border-left-color: #facc15 !important; }

        body.dark-mode table td,
        body.dark-mode table th { border-color: #2d2d44 !important; }
        body.dark-mode .hover\:bg-gray-50:hover { background-color: #2d2d44 !important; }
        body.dark-mode .low-stock { background-color: #2a1a1a !important; }
        body.dark-mode .low-stock:hover { background-color: #3a1a1a !important; }
        body.dark-mode .bg-red-100 { background-color: #3b1e2a !important; }
        body.dark-mode .text-red-800 { color: #fca5a5 !important; }
        
        .search-input { transition: all 0.2s ease; }
        .search-input:focus { border-color: #4f46e5; box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.2); }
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
                <a href="dashboard.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700">
                    <i class='bx bxs-dashboard mr-2'></i> <span class="nav-text">Dashboard</span>
                </a>
                <a href="categories.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700" <?php echo ($role !== 'admin') ? 'style="display:none"' : ''; ?>>
                    <i class='bx bxs-category mr-2'></i> <span class="nav-text">Categories</span>
                </a>
                <a href="products.php" class="sidebar-link block py-3 px-5 bg-indigo-700" <?php echo ($role === 'cashier') ? 'style="display:none"' : ''; ?>>
                    <i class='bx bxs-box mr-2'></i> <span class="nav-text">Products</span>
                </a>
                <a href="sales.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700" <?php echo ($role === 'stock_manager') ? 'style="display:none"' : ''; ?>>
                    <i class='bx bxs-cart-add mr-2'></i> <span class="nav-text">POS / Sales</span>
                </a>
                <a href="stock.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700" <?php echo ($role === 'cashier') ? 'style="display:none"' : ''; ?>>
                    <i class='bx bxs-truck mr-2'></i> <span class="nav-text">Stock In</span>
                </a>
                <a href="reports.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700" <?php echo ($role !== 'admin') ? 'style="display:none"' : ''; ?>>
                    <i class='bx bxs-report mr-2'></i> <span class="nav-text">Reports</span>
                </a>
                <?php if($role === 'admin'): ?>
                <a href="users.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700">
                    <i class='bx bxs-group mr-2'></i> <span class="nav-text">Manage Users</span>
                </a>
                <a href="logs.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700">
                    <i class='bx bxs-log-circle mr-2'></i> 📋 <span class="nav-text">Activity Logs</span>
                </a>
                <a href="wholesale_customers.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700">
                    <i class='bx bxs-business mr-2'></i> <span class="nav-text">Wholesale Customers</span>
                </a>
                <?php endif; ?>
            </nav>
            <div class="absolute bottom-0 w-full p-4 border-t border-indigo-700 user-info">
                <div class="flex items-center justify-between">
                    <i class='bx bx-user-circle text-xl'></i>
                    <span class="truncate"><?php echo $_SESSION['full_name']; ?> (<?php echo $_SESSION['role']; ?>)</span>
                    <a href="logout.php" class="hover:text-red-300"><i class='bx bx-log-out text-xl'></i></a>
                </div>
            </div>
        </div>

        <div class="main-content ml-64 flex-1 p-6">
            <div class="flex flex-wrap justify-between items-center mb-6">
                <h1 class="text-2xl md:text-3xl font-bold">📦 Product Management</h1>
                <button onclick="openAddModal()" class="bg-indigo-600 text-white px-3 py-2 md:px-4 md:py-2 rounded-lg hover:bg-indigo-700 transition flex items-center gap-2 text-sm md:text-base">
                    <i class='bx bx-plus-circle text-xl'></i>
                    <span>Add Product</span>
                </button>
            </div>

            <!-- SEARCH BAR -->
            <div class="mb-6">
                <div class="relative">
                    <i class='bx bx-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xl'></i>
                    <input type="text" id="searchProductInput" placeholder="Search products by name..." 
                           class="search-input w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-indigo-500 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                </div>
                <p class="text-xs text-gray-500 mt-2" id="searchResultCount"></p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-6 mb-6 md:mb-8 stats-grid">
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
                <div class="stat-card bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-xs md:text-sm mb-1">Total Stock Value</p>
                            <p class="text-xl md:text-3xl font-bold text-green-600 dark:text-green-400" id="totalStockValue">GH₵0.00</p>
                        </div>
                        <div class="w-8 h-8 md:w-12 md:h-12 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center">
                            <i class='bx bxs-bank text-xl md:text-2xl text-green-600 dark:text-green-300'></i>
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
                <div class="stat-card bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-yellow-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-xs md:text-sm mb-1">Categories</p>
                            <p class="text-xl md:text-3xl font-bold text-yellow-600 dark:text-yellow-400" id="categoryCount">0</p>
                        </div>
                        <div class="w-8 h-8 md:w-12 md:h-12 bg-yellow-100 dark:bg-yellow-900 rounded-full flex items-center justify-center">
                            <i class='bx bxs-category text-xl md:text-2xl text-yellow-600 dark:text-yellow-300'></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg md:text-xl font-bold text-gray-800 dark:text-gray-200">📋 Product List</h2>
                    <p class="text-xs md:text-sm text-gray-500 dark:text-gray-400 mt-1">Manage your inventory products</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[600px]">
                        <thead>
                            <tr class="bg-gray-50 border-b dark:bg-gray-800 dark:border-gray-700">
                                <th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">ID</th>
                                <th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Product</th>
                                <th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Category</th>
                                <th class="px-3 md:px-6 py-2 md:py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Retail</th>
                                <th class="px-3 md:px-6 py-2 md:py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Wholesale</th>
                                <th class="px-3 md:px-6 py-2 md:py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Stock</th>
                                <th class="px-3 md:px-6 py-2 md:py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                <th class="px-3 md:px-6 py-2 md:py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="productsTable" class="divide-y divide-gray-200 dark:divide-gray-700">
                            <tr><td colspan="8" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Product Modal -->
    <div id="productModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-md w-full max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center sticky top-0 bg-white dark:bg-gray-800">
                <h2 id="modalTitle" class="text-xl font-bold text-gray-800 dark:text-gray-200">Add Product</h2>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <i class='bx bx-x text-2xl'></i>
                </button>
            </div>
            <div class="p-6">
                <input type="hidden" id="productId">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Product Name</label>
                    <input type="text" id="productName" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:border-indigo-500 dark:focus:border-indigo-400 dark:bg-gray-700 dark:text-white" placeholder="Enter product name">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category</label>
                    <select id="productCategory" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:border-indigo-500 dark:focus:border-indigo-400 dark:bg-gray-700 dark:text-white">
                        <option value="">-- Select Category --</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Selling Price (GH₵)</label>
                        <input type="number" id="productPrice" step="0.01" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:border-indigo-500 dark:focus:border-indigo-400 dark:bg-gray-700 dark:text-white" placeholder="0.00">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cost Price (GH₵)</label>
                        <input type="number" id="productCost" step="0.01" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:border-indigo-500 dark:focus:border-indigo-400 dark:bg-gray-700 dark:text-white" placeholder="0.00">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Retail Price (GH₵)</label>
                        <input type="number" id="productRetailPrice" step="0.01" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:border-indigo-500 dark:focus:border-indigo-400 dark:bg-gray-700 dark:text-white" placeholder="0.00">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Wholesale Price (GH₵)</label>
                        <input type="number" id="productWholesalePrice" step="0.01" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:border-indigo-500 dark:focus:border-indigo-400 dark:bg-gray-700 dark:text-white" placeholder="0.00">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Wholesale Minimum Quantity</label>
                    <input type="number" id="productWholesaleMinQty" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:border-indigo-500 dark:focus:border-indigo-400 dark:bg-gray-700 dark:text-white" value="10" placeholder="10">
                </div>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Current Stock</label>
                        <input type="number" id="productStock" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:border-indigo-500 dark:focus:border-indigo-400 dark:bg-gray-700 dark:text-white" placeholder="0">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Min Stock Alert</label>
                        <input type="number" id="productMinStock" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:border-indigo-500 dark:focus:border-indigo-400 dark:bg-gray-700 dark:text-white" placeholder="5">
                    </div>
                </div>
                <div class="flex gap-3">
                    <button onclick="saveProduct()" class="flex-1 bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">Save</button>
                    <button onclick="closeModal()" class="flex-1 bg-gray-500 text-white py-2 rounded-lg hover:bg-gray-600 transition">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let allProductsData = [];
        let categoriesList = [];
        
        // Sidebar functions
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
            if (icon) {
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

        function formatMoney(amount) {
            return 'GH₵' + parseFloat(amount || 0).toFixed(2);
        }

        function escapeHtml(text) {
            if(!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        async function loadCategories() {
            try {
                const response = await fetch('api.php?action=get_categories');
                const categories = await response.json();
                if(Array.isArray(categories)) {
                    categoriesList = categories;
                    const select = document.getElementById('productCategory');
                    if(select) {
                        select.innerHTML = '<option value="">-- Select Category --<\/option>';
                        for(let i = 0; i < categories.length; i++) {
                            select.innerHTML += `<option value="${categories[i].id}">${escapeHtml(categories[i].name)}<\/option>`;
                        }
                    }
                }
            } catch(e) {
                console.error('Error loading categories:', e);
            }
        }

        async function loadCategoryCount() {
            try {
                const response = await fetch('api.php?action=get_categories');
                const categories = await response.json();
                if(Array.isArray(categories)) {
                    document.getElementById('categoryCount').innerText = categories.length;
                }
            } catch(e) {
                console.error('Error loading category count:', e);
                document.getElementById('categoryCount').innerText = '0';
            }
        }

        document.getElementById('searchProductInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            filterProducts(searchTerm);
        });
        
        function filterProducts(searchTerm) {
            if(!allProductsData || allProductsData.length === 0) return;
            
            if(searchTerm === '') {
                displayProductsTable(allProductsData);
                updateSearchResultCount(allProductsData.length, allProductsData.length);
                return;
            }
            
            const filtered = allProductsData.filter(product => 
                product.name && product.name.toLowerCase().includes(searchTerm)
            );
            
            displayProductsTable(filtered);
            updateSearchResultCount(filtered.length, allProductsData.length);
        }
        
        function updateSearchResultCount(filteredCount, totalCount) {
            const countElement = document.getElementById('searchResultCount');
            if(countElement) {
                if(filteredCount === totalCount) {
                    countElement.innerHTML = `Showing all ${totalCount} products`;
                } else {
                    countElement.innerHTML = `Found ${filteredCount} of ${totalCount} products`;
                }
            }
        }
        
        function getCategoryName(categoryId) {
            if(!categoryId) return 'Uncategorized';
            const category = categoriesList.find(c => c.id == categoryId);
            return category ? category.name : 'Uncategorized';
        }
        
        function displayProductsTable(products) {
            if(!products || products.length === 0) {
                document.getElementById('productsTable').innerHTML = '<tr><td colspan="8" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">No products found.<\/td><\/tr>';
                return;
            }
            
            let totalStockValue = 0;
            let lowStockCount = 0;
            
            for(let i = 0; i < products.length; i++) {
                totalStockValue += (products[i].current_stock || 0) * (products[i].cost_price || 0);
                if(products[i].current_stock <= products[i].min_stock) {
                    lowStockCount++;
                }
            }
            
            document.getElementById('totalProducts').innerText = products.length;
            document.getElementById('totalStockValue').innerText = formatMoney(totalStockValue);
            document.getElementById('lowStockCount').innerText = lowStockCount;
            
            let html = '';
            for(let i = 0; i < products.length; i++) {
                const p = products[i];
                const isLowStock = p.current_stock <= p.min_stock;
                const rowClass = isLowStock ? 'low-stock' : '';
                const stockClass = isLowStock ? 'text-red-600 dark:text-red-400 font-bold' : 'text-gray-700 dark:text-gray-300';
                const statusBadge = isLowStock ? 
                    '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200">⚠️ Low Stock<\/span>' : 
                    '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">✓ In Stock<\/span>';
                const categoryName = getCategoryName(p.category_id);
                const retailPrice = p.price_retail || p.unit_price;
                const wholesalePrice = p.price_wholesale || 0;
                
                html += '<tr class="' + rowClass + ' product-row border-b hover:bg-gray-50 dark:hover:bg-gray-800">';
                html += '<td class="px-3 md:px-6 py-2 md:py-3 text-sm dark:text-gray-300">' + p.id + '<\/td>';
                html += '<td class="px-3 md:px-6 py-2 md:py-3 font-medium dark:text-gray-200 text-sm md:text-base">' + escapeHtml(p.name) + '<\/td>';
                html += '<td class="px-3 md:px-6 py-2 md:py-3 dark:text-gray-300 text-sm">' + escapeHtml(categoryName) + '<\/td>';
                html += '<td class="px-3 md:px-6 py-2 md:py-3 text-right dark:text-gray-300 text-sm">' + formatMoney(retailPrice) + '<\/td>';
                html += '<td class="px-3 md:px-6 py-2 md:py-3 text-right dark:text-gray-300 text-sm">' + formatMoney(wholesalePrice) + '<\/td>';
                html += '<td class="px-3 md:px-6 py-2 md:py-3 text-center ' + stockClass + ' text-sm">' + p.current_stock + '<\/td>';
                html += '<td class="px-3 md:px-6 py-2 md:py-3 text-center">' + statusBadge + '<\/td>';
                html += '<td class="px-3 md:px-6 py-2 md:py-3 text-center">';
                html += '<button onclick="editProduct(' + p.id + ')" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300" title="Edit"><i class="bx bx-edit text-lg md:text-xl"><\/i><\/button>';
                html += '<button onclick="deleteProduct(' + p.id + ')" class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 ml-2" title="Delete"><i class="bx bx-trash text-lg md:text-xl"><\/i><\/button>';
                html += '<\/td>';
                html += '<\/tr>';
            }
            document.getElementById('productsTable').innerHTML = html;
        }

        function loadProducts() {
            fetch('api.php?action=get_products')
                .then(response => response.json())
                .then(products => {
                    if(Array.isArray(products)) {
                        allProductsData = products;
                        displayProductsTable(products);
                        updateSearchResultCount(products.length, products.length);
                    } else if(products.error) {
                        document.getElementById('productsTable').innerHTML = '<tr><td colspan="8" class="px-6 py-8 text-center text-red-500">Error: ' + products.error + '<\/td><\/tr>';
                    } else {
                        document.getElementById('productsTable').innerHTML = '<tr><td colspan="8" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">No products found.<\/td><\/tr>';
                        document.getElementById('totalProducts').innerText = '0';
                        document.getElementById('totalStockValue').innerText = 'GH₵0.00';
                        document.getElementById('lowStockCount').innerText = '0';
                        updateSearchResultCount(0, 0);
                    }
                })
                .catch(error => {
                    console.error('Error loading products:', error);
                    document.getElementById('productsTable').innerHTML = '<tr><td colspan="8" class="px-6 py-8 text-center text-red-500 dark:text-red-400">Connection error: ' + error.message + '<\/td><\/tr>';
                });
        }

        function openAddModal() {
            document.getElementById('productId').value = '';
            document.getElementById('productName').value = '';
            document.getElementById('productCategory').value = '';
            document.getElementById('productPrice').value = '';
            document.getElementById('productCost').value = '';
            document.getElementById('productStock').value = '0';
            document.getElementById('productMinStock').value = '5';
            document.getElementById('productRetailPrice').value = '';
            document.getElementById('productWholesalePrice').value = '';
            document.getElementById('productWholesaleMinQty').value = '10';
            document.getElementById('modalTitle').innerHTML = 'Add Product';
            document.getElementById('productModal').classList.remove('hidden');
            document.getElementById('productModal').classList.add('flex');
            setTimeout(function() {
                document.getElementById('productName').focus();
            }, 100);
        }

        function closeModal() {
            document.getElementById('productModal').classList.add('hidden');
            document.getElementById('productModal').classList.remove('flex');
        }

        function editProduct(id) {
            fetch('api.php?action=get_products')
                .then(response => response.json())
                .then(products => {
                    if(!Array.isArray(products)) return;
                    const product = products.find(p => p.id == id);
                    if(product) {
                        document.getElementById('productId').value = product.id;
                        document.getElementById('productName').value = product.name;
                        document.getElementById('productCategory').value = product.category_id || '';
                        document.getElementById('productPrice').value = product.unit_price;
                        document.getElementById('productCost').value = product.cost_price;
                        document.getElementById('productStock').value = product.current_stock;
                        document.getElementById('productMinStock').value = product.min_stock;
                        document.getElementById('productRetailPrice').value = product.price_retail || product.unit_price;
                        document.getElementById('productWholesalePrice').value = product.price_wholesale || 0;
                        document.getElementById('productWholesaleMinQty').value = product.wholesale_min_qty || 10;
                        document.getElementById('modalTitle').innerHTML = 'Edit Product';
                        document.getElementById('productModal').classList.remove('hidden');
                        document.getElementById('productModal').classList.add('flex');
                        setTimeout(function() {
                            document.getElementById('productName').focus();
                        }, 100);
                    } else {
                        alert('Product not found!');
                    }
                })
                .catch(error => {
                    alert('Error loading product: ' + error.message);
                });
        }

        function saveProduct() {
            const id = document.getElementById('productId').value;
            const name = document.getElementById('productName').value.trim();
            const category_id = document.getElementById('productCategory').value;
            const price = parseFloat(document.getElementById('productPrice').value);
            const cost = parseFloat(document.getElementById('productCost').value);
            const stock = parseInt(document.getElementById('productStock').value);
            const minStock = parseInt(document.getElementById('productMinStock').value);
            const retailPrice = parseFloat(document.getElementById('productRetailPrice').value);
            const wholesalePrice = parseFloat(document.getElementById('productWholesalePrice').value);
            const wholesaleMinQty = parseInt(document.getElementById('productWholesaleMinQty').value);
            
            if(!name) {
                alert('Please enter product name');
                return;
            }
            if(isNaN(price) || price <= 0) {
                alert('Please enter a valid selling price');
                return;
            }
            
            const data = {
                name: name,
                category_id: category_id ? parseInt(category_id) : null,
                unit_price: price,
                cost_price: isNaN(cost) ? 0 : cost,
                current_stock: isNaN(stock) ? 0 : stock,
                min_stock: isNaN(minStock) ? 5 : minStock,
                price_retail: isNaN(retailPrice) ? price : retailPrice,
                price_wholesale: isNaN(wholesalePrice) ? 0 : wholesalePrice,
                wholesale_min_qty: isNaN(wholesaleMinQty) ? 10 : wholesaleMinQty
            };
            
            const action = id ? 'update_product' : 'add_product';
            if(id) data.id = parseInt(id);
            
            const saveBtn = document.querySelector('#productModal button.bg-indigo-600');
            const originalText = saveBtn.innerHTML;
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Saving...';
            
            fetch('api.php?action=' + action, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if(result.success) {
                    alert(id ? 'Product updated successfully!' : 'Product added successfully!');
                    closeModal();
                    loadProducts();
                    loadCategories();
                    loadCategoryCount();
                } else {
                    alert('Error: ' + (result.error || 'Unknown error'));
                }
            })
            .catch(error => {
                alert('Error saving product: ' + error.message);
            })
            .finally(() => {
                saveBtn.disabled = false;
                saveBtn.innerHTML = originalText;
            });
        }

        function deleteProduct(id) {
            if(confirm('⚠️ Warning: Deleting this product will also remove all its sales and stock records.\n\nAre you sure you want to delete this product?')) {
                fetch('api.php?action=delete_product', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(result => {
                    if(result.success) {
                        alert('Product deleted successfully!');
                        loadProducts();
                        loadCategoryCount();
                    } else {
                        alert('Error: ' + (result.error || 'Cannot delete this product'));
                    }
                })
                .catch(error => {
                    alert('Error deleting product: ' + error.message);
                });
            }
        }

        loadProducts();
        loadCategories();
        loadCategoryCount();
    </script>
</body>
</html>