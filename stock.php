<?php
require_once 'config.php';
if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit;
}
$role = $_SESSION['role'];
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
    <title>Stock In - SuperMarket Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        .sidebar-link { transition: all 0.3s ease; display: block; white-space: nowrap; overflow: hidden; }
        .sidebar-link:hover { background-color: rgba(255,255,255,0.1); padding-left: 1.5rem; }
        .stat-card { transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }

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

        @media (max-width: 768px) {
            .desktop-sidebar { transform: translateX(-100%); transition: transform 0.3s ease; position: fixed; z-index: 1050; height: 100%; overflow-y: auto; width: 280px !important; }
            .desktop-sidebar.open { transform: translateX(0); }
            .sidebar-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1040; display: none; }
            .sidebar-overlay.active { display: block; }
            .main-content { margin-left: 0 !important; padding-top: 4rem !important; padding-left: 1rem !important; padding-right: 1rem !important; }
            .menu-btn { display: block; position: fixed; top: 1rem; left: 1rem; z-index: 1060; background: #4f46e5; color: white; padding: 0.5rem; border-radius: 0.5rem; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
            .close-sidebar-btn { display: block; position: absolute; top: 1rem; right: 1rem; background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer; }
            .sidebar-toggle-btn { display: none; }
            .stock-grid { grid-template-columns: 1fr !important; gap: 1rem !important; }
            .stats-grid { grid-template-columns: repeat(2, 1fr) !important; gap: 0.75rem !important; }
            .stat-card { padding: 1rem !important; }
            .stat-card .text-3xl { font-size: 1.5rem !important; }
            .dark-mode-toggle { top: 0.75rem !important; right: 0.75rem !important; padding: 0.35rem !important; }
            .overflow-x-auto { overflow-x: auto; -webkit-overflow-scrolling: touch; }
            table { min-width: 500px; }
        }
        @media (min-width: 769px) {
            .menu-btn { display: none; }
            .close-sidebar-btn { display: none; }
            .sidebar-toggle-btn { display: flex; }
        }

        *:focus { outline: none !important; }
        .dark-mode-toggle {
            cursor: pointer; padding: 0.5rem; border-radius: 0.5rem; background: #e2e8f0; color: #1e293b;
            position: fixed; top: 1rem; right: 1rem; z-index: 1060; transition: all 0.3s;
        }
        .dark-mode-toggle:hover { transform: scale(1.05); }

        body.dark-mode { background-color: #1a1a2e; color: #eee; }
        body.dark-mode .bg-white { background-color: #16213e !important; color: #eee !important; }
        body.dark-mode .bg-gray-100, body.dark-mode .bg-gray-50 { background-color: #0f0f1a !important; }
        body.dark-mode .border, body.dark-mode .border-b, body.dark-mode .border-t { border-color: #2d2d44 !important; }
        body.dark-mode .text-gray-500, body.dark-mode .text-gray-600, body.dark-mode .text-gray-700 { color: #cbd5e1 !important; }
        body.dark-mode .text-gray-800 { color: #e2e8f0 !important; }
        body.dark-mode .dark-mode-toggle { background: #334155; color: #f1f5f9; }
        body.dark-mode input, body.dark-mode select, body.dark-mode textarea { background-color: #1e293b !important; border-color: #334155 !important; color: #f1f5f9 !important; }
        body.dark-mode input::placeholder, body.dark-mode textarea::placeholder { color: #94a3b8 !important; }
        body.dark-mode .border-l-4.border-indigo-500 { border-left-color: #818cf8 !important; }
        body.dark-mode .border-l-4.border-green-500 { border-left-color: #4ade80 !important; }
        body.dark-mode .border-l-4.border-red-500 { border-left-color: #f87171 !important; }
        body.dark-mode .border-l-4.border-yellow-500 { border-left-color: #facc15 !important; }
        body.dark-mode table td, body.dark-mode table th { border-color: #2d2d44 !important; }

        /* STRONG FIX: Dark mode hover text color - ensures text is readable when hovering */
body.dark-mode tr:hover,
body.dark-mode tr:hover td,
body.dark-mode tr:hover td span,
body.dark-mode tr:hover td div,
body.dark-mode tr:hover td a,
body.dark-mode tr:hover td button,
body.dark-mode tbody tr:hover,
body.dark-mode tbody tr:hover td,
body.dark-mode tbody tr:hover td *,
body.dark-mode .border-b:hover,
body.dark-mode .border-b:hover td,
body.dark-mode .border-b:hover td *,
body.dark-mode .receipt-row:hover,
body.dark-mode .receipt-row:hover td,
body.dark-mode .receipt-row:hover td *,
body.dark-mode .product-row:hover,
body.dark-mode .product-row:hover td,
body.dark-mode .product-row:hover td *,
body.dark-mode .user-row:hover,
body.dark-mode .user-row:hover td,
body.dark-mode .user-row:hover td *,
body.dark-mode .sidebar-link:hover,
body.dark-mode .sidebar-link:hover span,
body.dark-mode .sidebar-link:hover i,
body.dark-mode button:hover,
body.dark-mode button:hover span,
body.dark-mode button:hover i,
body.dark-mode .filter-btn:hover,
body.dark-mode .filter-btn:hover span,
body.dark-mode .stat-card:hover,
body.dark-mode .stat-card:hover p,
body.dark-mode .stat-card:hover div,
body.dark-mode .stat-card:hover span,
body.dark-mode .border.rounded-lg:hover,
body.dark-mode .border.rounded-lg:hover div,
body.dark-mode .border.rounded-lg:hover span,
body.dark-mode .border.rounded-lg:hover button {
    color: #ffffff !important;
}

/* Fix for hover background */
body.dark-mode tr:hover,
body.dark-mode tbody tr:hover,
body.dark-mode .border-b:hover,
body.dark-mode .receipt-row:hover,
body.dark-mode .product-row:hover,
body.dark-mode .user-row:hover,
body.dark-mode .sidebar-link:hover,
body.dark-mode .stat-card:hover,
body.dark-mode .border.rounded-lg:hover {
    background-color: #334155 !important;
}

/* Fix for action buttons on hover */
body.dark-mode .text-blue-600:hover,
body.dark-mode .text-red-600:hover,
body.dark-mode .text-green-600:hover,
body.dark-mode .text-indigo-600:hover,
body.dark-mode .text-blue-400:hover,
body.dark-mode .text-red-400:hover {
    color: #ffffff !important;
}

/* Fix for low stock hover */
body.dark-mode .low-stock:hover,
body.dark-mode .low-stock:hover td,
body.dark-mode .low-stock:hover td * {
    color: #ffffff !important;
    background-color: #334155 !important;
}

/* Fix for Add Stock button in low stock list - DARK MODE */
body.dark-mode .bg-indigo-50:hover,
body.dark-mode .bg-indigo-50:hover *,
body.dark-mode button.bg-indigo-50:hover,
body.dark-mode button.bg-indigo-50:hover span,
body.dark-mode button.bg-indigo-50:hover i {
    background-color: #4f46e5 !important;
    color: #ffffff !important;
}

/* Fix for low stock list Add Stock button text */
body.dark-mode .bg-indigo-50 {
    background-color: #1e293b !important;
    color: #a5b4fc !important;
}

body.dark-mode .bg-indigo-50:hover {
    background-color: #4f46e5 !important;
    color: #ffffff !important;
}

/* Ensure button text is visible on hover */
body.dark-mode button.bg-indigo-50:hover {
    color: #ffffff !important;
}

/* Fix for any other buttons that might have issues */
body.dark-mode button {
    transition: all 0.2s ease;
}

body.dark-mode button:hover {
    color: #ffffff !important;
}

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
                <a href="categories.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700" <?php echo ($role !== 'admin') ? 'style="display:none"' : ''; ?>><i class='bx bxs-category mr-2'></i> <span class="nav-text">Categories</span></a>
                <a href="products.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700" <?php echo ($role === 'cashier') ? 'style="display:none"' : ''; ?>><i class='bx bxs-box mr-2'></i> <span class="nav-text">Products</span></a>
                <a href="sales.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700" <?php echo ($role === 'stock_manager') ? 'style="display:none"' : ''; ?>><i class='bx bxs-cart-add mr-2'></i> <span class="nav-text">POS / Sales</span></a>
                <a href="stock.php" class="sidebar-link block py-3 px-5 bg-indigo-700"><i class='bx bxs-truck mr-2'></i> <span class="nav-text">Stock In</span></a>
                <a href="reports.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700" <?php echo ($role !== 'admin') ? 'style="display:none"' : ''; ?>><i class='bx bxs-report mr-2'></i> <span class="nav-text">Reports</span></a>
                <?php if($role === 'admin'): ?>
                <a href="users.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-group mr-2'></i> <span class="nav-text">Manage Users</span></a>
                <a href="logs.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-log-circle mr-2'></i> 📋 <span class="nav-text">Activity Logs</span></a>
                <a href="wholesale_customers.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-business mr-2'></i> <span class="nav-text">Wholesale Customers</span></a>
                <?php endif; ?>
            </nav>
            <div class="absolute bottom-0 w-full p-4 border-t border-indigo-700 user-info">
                <div class="flex items-center justify-between"><i class='bx bx-user-circle text-xl'></i><span class="truncate"><?php echo $_SESSION['full_name']; ?> (<?php echo $_SESSION['role']; ?>)</span><a href="logout.php" class="hover:text-red-300"><i class='bx bx-log-out text-xl'></i></a></div>
            </div>
        </div>

        <div class="main-content ml-64 flex-1 p-6">
            <h1 class="text-2xl md:text-3xl font-bold mb-6">🚚 Stock Management</h1>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-6 mb-6 stats-grid">
                <div class="stat-card bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-indigo-500"><div class="flex items-center justify-between"><div><p class="text-gray-500 text-xs md:text-sm mb-1">Total Products</p><p class="text-xl md:text-3xl font-bold text-indigo-600" id="totalProducts">0</p></div><div class="w-8 h-8 md:w-12 md:h-12 bg-indigo-100 rounded-full flex items-center justify-center"><i class='bx bxs-package text-xl md:text-2xl text-indigo-600'></i></div></div></div>
                <div class="stat-card bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-green-500"><div class="flex items-center justify-between"><div><p class="text-gray-500 text-xs md:text-sm mb-1">Total Stock Value</p><p class="text-xl md:text-3xl font-bold text-green-600" id="totalStockValue">GH₵0.00</p></div><div class="w-8 h-8 md:w-12 md:h-12 bg-green-100 rounded-full flex items-center justify-center"><i class='bx bxs-bank text-xl md:text-2xl text-green-600'></i></div></div></div>
                <div class="stat-card bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-red-500"><div class="flex items-center justify-between"><div><p class="text-gray-500 text-xs md:text-sm mb-1">Low Stock Items</p><p class="text-xl md:text-3xl font-bold text-red-600" id="lowStockCount">0</p></div><div class="w-8 h-8 md:w-12 md:h-12 bg-red-100 rounded-full flex items-center justify-center"><i class='bx bxs-error-alt text-xl md:text-2xl text-red-600'></i></div></div></div>
                <div class="stat-card bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-yellow-500"><div class="flex items-center justify-between"><div><p class="text-gray-500 text-xs md:text-sm mb-1">Total Units</p><p class="text-xl md:text-3xl font-bold text-yellow-600" id="totalUnits">0</p></div><div class="w-8 h-8 md:w-12 md:h-12 bg-yellow-100 rounded-full flex items-center justify-center"><i class='bx bxs-cube text-xl md:text-2xl text-yellow-600'></i></div></div></div>
            </div>

            <div class="stock-grid grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl shadow-sm">
                    <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-200"><h2 class="text-lg md:text-xl font-bold text-gray-800">📦 Add Stock</h2><p class="text-xs md:text-sm text-gray-500">Increase inventory for selected product</p></div>
                    <div class="p-4 md:p-6">
                        <div class="mb-4"><label class="block text-sm font-medium text-gray-700 mb-1">Search Product</label><div class="relative"><i class='bx bx-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400'></i><input type="text" id="searchProduct" placeholder="Type to search products..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500"></div></div>
                        <div class="mb-4"><label class="block text-sm font-medium text-gray-700 mb-1">Select Product</label><select id="productSelect" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" size="6"><option value="">Loading products...</option></select></div>
                        <div id="productInfo" class="bg-gray-50 rounded-lg p-4 mb-4 hidden"><div class="flex justify-between items-center"><div><p class="text-sm text-gray-500">Selected Product</p><p class="font-bold text-gray-800" id="selectedName">-</p></div><div class="text-right"><p class="text-sm text-gray-500">Current Stock</p><p class="font-bold text-indigo-600 text-xl" id="currentStock">0</p></div></div></div>
                        <div class="grid grid-cols-2 gap-4 mb-4"><div><label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label><input type="number" id="quantity" placeholder="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500"></div><div><label class="block text-sm font-medium text-gray-700 mb-1">Unit Cost (GH₵)</label><input type="number" id="unitCost" step="0.01" placeholder="0.00" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500"></div></div>
                        <button onclick="addStock()" class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition flex items-center justify-center gap-2"><i class='bx bx-plus-circle text-xl'></i> Add Stock</button>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm"><div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-200"><h2 class="text-lg md:text-xl font-bold text-gray-800">⚠️ Low Stock Alerts</h2><p class="text-xs md:text-sm text-gray-500">Products below minimum stock level</p></div><div class="p-3 md:p-4"><div id="lowStockList" class="space-y-2 max-h-[500px] overflow-y-auto"><div class="text-center text-gray-500 py-8">Loading...</div></div></div></div>
            </div>

            <div class="mt-6"><div class="bg-white rounded-xl shadow-sm overflow-hidden"><div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-200"><h2 class="text-lg md:text-xl font-bold text-gray-800">📋 Recent Stock History</h2><p class="text-xs md:text-sm text-gray-500">Last 10 stock transactions</p></div><div class="overflow-x-auto"><table class="w-full min-w-[500px]"><thead><tr class="bg-gray-50 border-b"><th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500">Date</th><th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500">Product</th><th class="px-3 md:px-6 py-2 md:py-3 text-center text-xs font-medium text-gray-500">Quantity</th><th class="px-3 md:px-6 py-2 md:py-3 text-right text-xs font-medium text-gray-500">Unit Cost</th><th class="px-3 md:px-6 py-2 md:py-3 text-right text-xs font-medium text-gray-500">Total Cost</th></tr></thead><tbody id="stockHistory" class="divide-y divide-gray-200"><tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">Loading...</td></tr></tbody></table></div></div></div>
        </div>
    </div>

    <script>
        let products = [], selectedProductId = null;
        let isSidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        function toggleCollapseSidebar() { isSidebarCollapsed = !isSidebarCollapsed; const container = document.getElementById('appContainer'); const icon = document.getElementById('toggleIcon'); if (isSidebarCollapsed) { container.classList.add('sidebar-collapsed'); icon.classList.remove('bx-chevron-left'); icon.classList.add('bx-chevron-right'); localStorage.setItem('sidebarCollapsed', 'true'); } else { container.classList.remove('sidebar-collapsed'); icon.classList.remove('bx-chevron-right'); icon.classList.add('bx-chevron-left'); localStorage.setItem('sidebarCollapsed', 'false'); } }
        if (isSidebarCollapsed && window.innerWidth > 768) { document.getElementById('appContainer').classList.add('sidebar-collapsed'); const icon = document.getElementById('toggleIcon'); if(icon) { icon.classList.remove('bx-chevron-left'); icon.classList.add('bx-chevron-right'); } }
        function toggleSidebar() { document.getElementById('sidebar')?.classList.toggle('open'); document.getElementById('sidebarOverlay')?.classList.toggle('active'); }
        function closeSidebar() { document.getElementById('sidebar')?.classList.remove('open'); document.getElementById('sidebarOverlay')?.classList.remove('active'); }
        document.querySelectorAll('#sidebar a').forEach(link => { link.addEventListener('click', function() { if (window.innerWidth <= 768) { setTimeout(() => closeSidebar(), 150); } }); });
        window.addEventListener('resize', function() { if (window.innerWidth <= 768) { document.getElementById('appContainer').classList.remove('sidebar-collapsed'); } else if (isSidebarCollapsed) { document.getElementById('appContainer').classList.add('sidebar-collapsed'); } });

        function toggleDarkMode() {
            document.body.classList.toggle('dark-mode');
            const icon = document.getElementById('darkModeIcon');
            if(document.body.classList.contains('dark-mode')) { icon.classList.remove('bx-moon'); icon.classList.add('bx-sun'); localStorage.setItem('darkMode', 'enabled'); }
            else { icon.classList.remove('bx-sun'); icon.classList.add('bx-moon'); localStorage.setItem('darkMode', 'disabled'); }
        }
        if(localStorage.getItem('darkMode') === 'enabled') { document.body.classList.add('dark-mode'); document.getElementById('darkModeIcon')?.classList.remove('bx-moon'); document.getElementById('darkModeIcon')?.classList.add('bx-sun'); }

        function formatMoney(amount) { return 'GH₵' + parseFloat(amount || 0).toFixed(2); }
        function escapeHtml(text) { if(!text) return ''; const div = document.createElement('div'); div.textContent = text; return div.innerHTML; }

        async function loadStats() {
            try { const response = await fetch('api.php?action=get_products'); const products = await response.json(); if(products.error) return;
                let totalStockValue = 0, totalUnits = 0, lowStockCount = 0;
                for(let i = 0; i < products.length; i++) { totalStockValue += (products[i].current_stock || 0) * (products[i].cost_price || 0); totalUnits += (products[i].current_stock || 0); if(products[i].current_stock <= products[i].min_stock) lowStockCount++; }
                document.getElementById('totalProducts').innerText = products.length; document.getElementById('totalStockValue').innerText = formatMoney(totalStockValue); document.getElementById('lowStockCount').innerText = lowStockCount; document.getElementById('totalUnits').innerText = totalUnits;
            } catch(e) { console.error('Error loading stats:', e); }
        }
        async function loadProducts() {
            try { const response = await fetch('api.php?action=get_products'); products = await response.json(); const select = document.getElementById('productSelect'); select.innerHTML = '<option value="">-- Select a product --</option>';
                for(let i = 0; i < products.length; i++) { const p = products[i]; const option = document.createElement('option'); option.value = p.id; option.setAttribute('data-name', p.name); option.setAttribute('data-stock', p.current_stock); option.textContent = `${p.name} - Current Stock: ${p.current_stock}`; select.appendChild(option); }
            } catch(e) { console.error('Error loading products:', e); }
        }
        async function loadLowStock() {
            try { const response = await fetch('api.php?action=get_low_stock'); const data = await response.json(); const container = document.getElementById('lowStockList');
                if(data.error || data.length === 0) { container.innerHTML = '<div class="text-center text-green-600 py-8"><i class="bx bx-check-circle text-3xl"></i><p class="mt-2">No low stock items found</p></div>'; return; }
                let html = '';
                for(let i = 0; i < data.length; i++) { const p = data[i]; html += `<div class="border rounded-lg p-3 md:p-4 hover:bg-gray-50 transition"><div class="flex justify-between items-start"><div><div class="font-bold text-gray-800 text-sm md:text-base">${escapeHtml(p.name)}</div><div class="text-xs md:text-sm text-gray-500 mt-1">Min Stock: ${p.min_stock}</div></div><div class="text-right"><div class="text-xl md:text-2xl font-bold text-red-600">${p.current_stock}</div><div class="text-xs text-gray-500">units left</div></div></div><button onclick="quickSelect(${p.id})" class="mt-3 w-full bg-indigo-50 text-indigo-600 py-2 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">+ Add Stock</button></div>`; }
                container.innerHTML = html;
            } catch(e) { console.error('Error loading low stock:', e); }
        }
        async function loadStockHistory() {
            try { const response = await fetch('api.php?action=get_stock_history'); const data = await response.json(); const tbody = document.getElementById('stockHistory');
                if(data.error || data.length === 0) { tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No stock history found<\/td><\/tr>'; return; }
                let html = '';
                for(let i = 0; i < data.length; i++) { const s = data[i]; html += `<tr class="border-b hover:bg-gray-50"><td class="px-3 md:px-6 py-2 md:py-3 text-sm">${new Date(s.date_received).toLocaleDateString()}<\/td><td class="px-3 md:px-6 py-2 md:py-3 font-medium text-sm">${escapeHtml(s.product_name)}<\/td><td class="px-3 md:px-6 py-2 md:py-3 text-center font-bold text-green-600">+${s.quantity}<\/td><td class="px-3 md:px-6 py-2 md:py-3 text-right text-sm">${formatMoney(s.unit_cost)}<\/td><td class="px-3 md:px-6 py-2 md:py-3 text-right text-sm">${formatMoney(s.quantity * s.unit_cost)}<\/td><\/tr>`; }
                tbody.innerHTML = html;
            } catch(e) { console.error('Error loading stock history:', e); }
        }
        document.getElementById('productSelect').addEventListener('change', (e) => { const opt = e.target.options[e.target.selectedIndex]; if(opt.value) { selectedProductId = opt.value; document.getElementById('selectedName').innerText = opt.getAttribute('data-name'); document.getElementById('currentStock').innerText = opt.getAttribute('data-stock'); document.getElementById('productInfo').classList.remove('hidden'); } else { selectedProductId = null; document.getElementById('productInfo').classList.add('hidden'); } });
        document.getElementById('searchProduct').addEventListener('input', (e) => { const search = e.target.value.toLowerCase(); const select = document.getElementById('productSelect'); const options = select.options; for(let i = 0; i < options.length; i++) { const text = options[i].textContent.toLowerCase(); if(text.includes(search) || search === '') options[i].style.display = ''; else options[i].style.display = 'none'; } });
        function quickSelect(id) { const select = document.getElementById('productSelect'); for(let i = 0; i < select.options.length; i++) { if(select.options[i].value == id) { select.selectedIndex = i; const event = new Event('change'); select.dispatchEvent(event); break; } } document.getElementById('quantity').focus(); }
        async function addStock() { if(!selectedProductId) { alert('Please select a product'); return; } const qty = parseInt(document.getElementById('quantity').value); const cost = parseFloat(document.getElementById('unitCost').value); if(!qty || qty <= 0) { alert('Please enter a valid quantity'); return; } const btn = event.target; const originalText = btn.innerHTML; btn.disabled = true; btn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Processing...'; try { const response = await fetch('api.php?action=update_stock', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ product_id: selectedProductId, quantity: qty, unit_cost: cost || 0 }) }); const result = await response.json(); if(result.success) { alert(`✅ Added ${qty} units successfully!`); document.getElementById('quantity').value = ''; document.getElementById('unitCost').value = ''; document.getElementById('productInfo').classList.add('hidden'); selectedProductId = null; document.getElementById('productSelect').selectedIndex = 0; loadStats(); loadProducts(); loadLowStock(); loadStockHistory(); } else { alert('Error: ' + (result.error || 'Unknown error')); } } catch(e) { alert('Error: ' + e.message); } finally { btn.disabled = false; btn.innerHTML = originalText; } }
        loadStats(); loadProducts(); loadLowStock(); loadStockHistory();
    </script>
</body>
</html>