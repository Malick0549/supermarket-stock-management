<?php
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
    <title>Reports - SuperMarket Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        .sidebar-link { transition: all 0.3s ease; display: block; white-space: nowrap; overflow: hidden; }
        .sidebar-link:hover { background-color: rgba(255,255,255,0.1); padding-left: 1.5rem; }
        .filter-btn { transition: all 0.2s; }
        .filter-btn.active { background-color: #4f46e5; color: white; }
        .filter-btn:not(.active) { background-color: #e5e7eb; color: #374151; }
        .filter-btn:not(.active):hover { background-color: #d1d5db; }
        .receipt-row { cursor: pointer; transition: all 0.2s; }
        .receipt-row:hover { background-color: #f3f4f6; }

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
            .stats-grid { grid-template-columns: repeat(2, 1fr) !important; gap: 0.75rem !important; }
            .stat-card { padding: 1rem !important; }
            .stat-card .text-3xl { font-size: 1.5rem !important; }
            .dark-mode-toggle { top: 0.75rem !important; right: 0.75rem !important; padding: 0.35rem !important; }
            .overflow-x-auto { overflow-x: auto; -webkit-overflow-scrolling: touch; }
            table { min-width: 600px; }
            .filter-btn { padding: 0.5rem 0.75rem !important; font-size: 0.75rem !important; }
        }
        @media (min-width: 769px) {
            .menu-btn { display: none; }
            .close-sidebar-btn { display: none; }
            .sidebar-toggle-btn { display: flex; }
        }

        @media print {
            body * { visibility: hidden; }
            #receiptPrintContent, #receiptPrintContent * { visibility: visible; }
            #receiptPrintContent { position: absolute; left: 0; top: 0; width: 100%; padding: 20px; }
        }

        *:focus { outline: none !important; box-shadow: none !important; }
        .dark-mode-toggle {
            cursor: pointer; padding: 0.5rem; border-radius: 0.5rem; background: #e2e8f0; color: #1e293b;
            position: fixed; top: 1rem; right: 1rem; z-index: 1060; transition: all 0.3s;
        }
        .dark-mode-toggle:hover { transform: scale(1.05); }

        body.dark-mode { background-color: #0f172a !important; }
        body.dark-mode .bg-white { background-color: #1e293b !important; }
        body.dark-mode .bg-gray-50, body.dark-mode .bg-gray-100 { background-color: #0f172a !important; }
        body.dark-mode .border, body.dark-mode .border-b, body.dark-mode .border-t { border-color: #334155 !important; }
        body.dark-mode * { color: #e2e8f0 !important; }
        body.dark-mode .bg-indigo-800, body.dark-mode .bg-indigo-800 * { color: #ffffff !important; }
        body.dark-mode .text-gray-500, body.dark-mode .text-gray-600, body.dark-mode .text-gray-700 { color: #94a3b8 !important; }
        body.dark-mode .text-indigo-600 { color: #a5b4fc !important; }
        body.dark-mode .text-green-600 { color: #86efac !important; }
        body.dark-mode .text-blue-600 { color: #93c5fd !important; }
        body.dark-mode .text-purple-600 { color: #c084fc !important; }
        body.dark-mode .text-orange-600 { color: #fdba74 !important; }
        body.dark-mode input, body.dark-mode select, body.dark-mode textarea { background-color: #0f172a !important; border-color: #334155 !important; color: #f1f5f9 !important; }
        body.dark-mode input:focus, body.dark-mode select:focus, body.dark-mode textarea:focus { border-color: #4f46e5 !important; outline: none !important; }
        body.dark-mode .receipt-row:hover, body.dark-mode tr:hover { background-color: #334155 !important; }
        body.dark-mode .filter-btn:not(.active) { background-color: #334155 !important; color: #e2e8f0 !important; }
        body.dark-mode .filter-btn:not(.active):hover { background-color: #475569 !important; }
        body.dark-mode .filter-btn.active { background-color: #4f46e5 !important; }
        body.dark-mode .dark-mode-toggle { background: #334155; color: #f1f5f9; }
        
        .search-box { transition: all 0.2s; }
        .search-box:focus { border-color: #4f46e5; box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.2); }
        
        .badge-retail { background-color: #22c55e; color: white; padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: bold; }
        .badge-wholesale { background-color: #8b5cf6; color: white; padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: bold; }
        body.dark-mode .badge-retail { background-color: #15803d; }
        body.dark-mode .badge-wholesale { background-color: #6d28d9; }
    </style>
</head>
<body class="bg-gray-100">
    <button onclick="toggleDarkMode()" class="dark-mode-toggle shadow-lg"><i id="darkModeIcon" class='bx bx-moon text-xl'></i></button>
    <div class="menu-btn" onclick="toggleSidebar()"><i class='bx bx-menu text-2xl'></i></div>
    <button class="sidebar-toggle-btn" onclick="toggleCollapseSidebar()" title="Toggle Sidebar">
        <i class='bx bx-chevron-left text-xl' id="toggleIcon"></i>
    </button>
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
                <a href="stock.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700" <?php echo ($role === 'cashier') ? 'style="display:none"' : ''; ?>><i class='bx bxs-truck mr-2'></i> <span class="nav-text">Stock In</span></a>
                <a href="reports.php" class="sidebar-link block py-3 px-5 bg-indigo-700"><i class='bx bxs-report mr-2'></i> <span class="nav-text">Reports</span></a>
                <?php if($role === 'admin'): ?>
                <a href="users.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-group mr-2'></i> <span class="nav-text">Manage Users</span></a>
                <a href="logs.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-log-circle mr-2'></i> 📋 <span class="nav-text">Activity Logs</span></a>
                <a href="wholesale_customers.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-business mr-2'></i> <span class="nav-text">Wholesale Customers</span></a>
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
            <h1 class="text-2xl md:text-3xl font-bold mb-6">Sales Reports</h1>

            <div class="flex flex-wrap gap-2 mb-6">
                <button onclick="setFilter('today')" id="filter_today" class="filter-btn px-3 md:px-4 py-1 md:py-2 rounded-lg font-medium text-sm md:text-base">Today</button>
                <button onclick="setFilter('yesterday')" id="filter_yesterday" class="filter-btn px-3 md:px-4 py-1 md:py-2 rounded-lg font-medium text-sm md:text-base">Yesterday</button>
                <button onclick="setFilter('week')" id="filter_week" class="filter-btn px-3 md:px-4 py-1 md:py-2 rounded-lg font-medium text-sm md:text-base">This Week</button>
                <button onclick="setFilter('month')" id="filter_month" class="filter-btn px-3 md:px-4 py-1 md:py-2 rounded-lg font-medium text-sm md:text-base">This Month</button>
                <button onclick="setFilter('custom')" id="filter_custom" class="filter-btn px-3 md:px-4 py-1 md:py-2 rounded-lg font-medium text-sm md:text-base">Custom Range</button>
            </div>

            <div id="customRange" class="bg-white rounded-xl shadow-sm p-4 mb-6 hidden">
                <div class="flex flex-wrap gap-4 items-end">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">From Date</label><input type="date" id="startDate" class="p-2 border rounded-lg w-48"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">To Date</label><input type="date" id="endDate" class="p-2 border rounded-lg w-48"></div>
                    <div><button onclick="applyCustomFilter()" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">Apply</button></div>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-5 gap-3 md:gap-6 mb-8 stats-grid">
                <div class="bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-indigo-500"><p class="text-gray-500 text-xs md:text-sm mb-1">Total Sales</p><p class="text-xl md:text-3xl font-bold text-indigo-600" id="totalSales">GH₵0.00</p></div>
                <div class="bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-green-500"><p class="text-gray-500 text-xs md:text-sm mb-1">Transactions</p><p class="text-xl md:text-3xl font-bold text-green-600" id="totalTransactions">0</p></div>
                <div class="bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-blue-500"><p class="text-gray-500 text-xs md:text-sm mb-1">Average Sale</p><p class="text-xl md:text-3xl font-bold text-blue-600" id="averageSale">GH₵0.00</p></div>
                <div class="bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-purple-500"><p class="text-gray-500 text-xs md:text-sm mb-1">Total Profit</p><p class="text-xl md:text-3xl font-bold text-purple-600" id="totalProfit">GH₵0.00</p></div>
                <div class="bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-orange-500"><p class="text-gray-500 text-xs md:text-sm mb-1">Wholesale Sales</p><p class="text-xl md:text-3xl font-bold text-orange-600" id="wholesaleSales">GH₵0.00</p></div>
            </div>

            <div class="mb-4"><div class="relative"><i class='bx bx-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400'></i><input type="text" id="searchInput" placeholder="Search by receipt number, cashier, or payment method..." class="search-box w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500"></div></div>

            <div class="bg-white rounded-xl shadow-sm mb-8 overflow-hidden">
                <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-200"><h2 class="text-lg md:text-xl font-bold text-gray-800">📋 Sales Transactions</h2><p class="text-xs md:text-sm text-gray-500 mt-1">Click on any receipt number to view full details</p></div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[600px]">
                        <thead><tr class="bg-gray-50 border-b"><th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500">Receipt #</th><th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500">Date</th><th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500">Type</th><th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500">Cashier</th><th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500">Payment</th><th class="px-3 md:px-6 py-2 md:py-3 text-right text-xs font-medium text-gray-500">Total</th></tr></thead>
                        <tbody id="salesTable" class="divide-y divide-gray-200"><tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Loading...</td></tr></tbody>
                    </table>
                </div>
                </div>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-200"><h2 class="text-lg md:text-xl font-bold text-gray-800">💰 Profit Report</h2><p class="text-xs md:text-sm text-gray-500 mt-1">Top products by profit for selected period</p></div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[500px]">
                        <thead><tr class="bg-gray-50 border-b"><th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500">Product</th><th class="px-3 md:px-6 py-2 md:py-3 text-center text-xs font-medium text-gray-500">Qty Sold</th><th class="px-3 md:px-6 py-2 md:py-3 text-right text-xs font-medium text-gray-500">Selling</th><th class="px-3 md:px-6 py-2 md:py-3 text-right text-xs font-medium text-gray-500">Cost</th><th class="px-3 md:px-6 py-2 md:py-3 text-right text-xs font-medium text-gray-500">Profit</th></tr></thead>
                        <tbody id="profitTable" class="divide-y divide-gray-200"><tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">Loading...</td></tr></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="receiptModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex justify-between items-center"><h2 class="text-xl font-bold">🧾 Receipt Details</h2><button onclick="closeReceiptModal()" class="text-gray-400 hover:text-gray-600"><i class='bx bx-x text-2xl'></i></button></div>
            <div id="receiptContent" class="p-6"></div>
            <div class="sticky bottom-0 bg-gray-50 border-t border-gray-200 px-6 py-4 flex justify-end gap-3"><button onclick="printReceipt()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700"><i class='bx bx-printer'></i> Print</button><button onclick="closeReceiptModal()" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Close</button></div>
        </div>
    </div>

    <script>
        let currentFilter = 'today';
        let currentStartDate = '';
        let currentEndDate = '';
        let allSalesData = [];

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
            if (icon) { icon.classList.remove('bx-chevron-left'); icon.classList.add('bx-chevron-right'); }
        }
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

        function setFilter(filter) {
            currentFilter = filter;
            ['today','yesterday','week','month','custom'].forEach(btn => { const el = document.getElementById(`filter_${btn}`); if(el) { if(btn === filter) el.classList.add('active'); else el.classList.remove('active'); } });
            const customRange = document.getElementById('customRange');
            if(filter === 'custom') customRange.classList.remove('hidden');
            else { customRange.classList.add('hidden'); loadReport(); }
        }
        function applyCustomFilter() { currentStartDate = document.getElementById('startDate').value; currentEndDate = document.getElementById('endDate').value; if(!currentStartDate || !currentEndDate) { alert('Please select both start and end dates'); return; } loadReport(); }
        function formatMoney(amount) { return 'GH₵' + parseFloat(amount || 0).toFixed(2); }
        function escapeHtml(text) { if(!text) return ''; const div = document.createElement('div'); div.textContent = text; return div.innerHTML; }
        function getYesterdayDate() { const yesterday = new Date(); yesterday.setDate(yesterday.getDate() - 1); return yesterday.toISOString().split('T')[0]; }
        function getCurrentWeekDates() { const today = new Date(); const dayOfWeek = today.getDay(); const startDate = new Date(today); if (dayOfWeek === 0) startDate.setDate(today.getDate() - 6); else startDate.setDate(today.getDate() - (dayOfWeek - 1)); const endDate = new Date(startDate); endDate.setDate(startDate.getDate() + 6); return { start: startDate.toISOString().split('T')[0], end: endDate.toISOString().split('T')[0] }; }

        async function loadReport() {
            try {
                let url = '';
                if (currentFilter === 'today') url = 'api.php?action=get_sales_report&period=today';
                else if (currentFilter === 'yesterday') { const yesterday = getYesterdayDate(); url = `api.php?action=get_sales_report_by_date&start_date=${yesterday}&end_date=${yesterday}`; }
                else if (currentFilter === 'week') { const weekDates = getCurrentWeekDates(); url = `api.php?action=get_sales_report_week&start_date=${weekDates.start}&end_date=${weekDates.end}`; }
                else if (currentFilter === 'month') url = 'api.php?action=get_sales_report&period=month';
                else if (currentFilter === 'custom' && currentStartDate && currentEndDate) url = `api.php?action=get_sales_report_by_date&start_date=${currentStartDate}&end_date=${currentEndDate}`;
                const response = await fetch(url); const sales = await response.json();
                if(sales.error) { console.error('Error:', sales.error); allSalesData = []; document.getElementById('salesTable').innerHTML = '<tr><td colspan="6" class="px-6 py-8 text-center text-red-500">Error: ' + sales.error + '</td></tr>'; return; }
                allSalesData = Array.isArray(sales) ? sales : [];
                let total = 0, wholesaleTotal = 0;
                for(let i = 0; i < allSalesData.length; i++) { const amount = parseFloat(allSalesData[i].total_amount || 0); total += amount; if(allSalesData[i].customer_type === 'wholesale') wholesaleTotal += amount; }
                document.getElementById('totalSales').innerText = formatMoney(total);
                document.getElementById('totalTransactions').innerText = allSalesData.length;
                document.getElementById('averageSale').innerText = allSalesData.length > 0 ? formatMoney(total / allSalesData.length) : 'GH₵0.00';
                document.getElementById('wholesaleSales').innerText = formatMoney(wholesaleTotal);
                displaySalesTable(allSalesData);
                await loadProfitReport();
                document.getElementById('searchInput').value = '';
            } catch(e) { console.error('Error loading report:', e); document.getElementById('salesTable').innerHTML = '<tr><td colspan="6" class="px-6 py-8 text-center text-red-500">Connection error: ' + e.message + '</td></tr>'; }
        }

        function displaySalesTable(sales) {
            const salesTable = document.getElementById('salesTable');
            if(!sales || sales.length === 0) { salesTable.innerHTML = '<tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No sales found</td></tr>'; return; }
            let html = '';
            for(let i = 0; i < sales.length; i++) {
                const s = sales[i];
                const customerBadge = (s.customer_type === 'wholesale') ? '<span class="badge-wholesale">🏢 WHOLESALE</span>' : '<span class="badge-retail">🏪 RETAIL</span>';
                html += `<tr class="border-b receipt-row" onclick="showReceiptDetails('${s.receipt_no}')">
                    <td class="px-3 md:px-6 py-2 md:py-3 font-medium text-indigo-600">${s.receipt_no || '-'}</td>
                    <td class="px-3 md:px-6 py-2 md:py-3 text-sm">${new Date(s.sale_date).toLocaleString()}</td>
                    <td class="px-3 md:px-6 py-2 md:py-3">${customerBadge}</td>
                    <td class="px-3 md:px-6 py-2 md:py-3">${s.cashier_name || 'Admin'}</td>
                    <td class="px-3 md:px-6 py-2 md:py-3">${s.payment_method || '-'}</td>
                    <td class="px-3 md:px-6 py-2 md:py-3 text-right font-bold">${formatMoney(s.total_amount)}</td>
                </tr>`;
            }
            salesTable.innerHTML = html;
        }

        async function loadProfitReport() {
            try {
                let url = '';
                if (currentFilter === 'today') url = 'api.php?action=get_profit_report';
                else if (currentFilter === 'yesterday') { const yesterday = getYesterdayDate(); url = `api.php?action=get_profit_report_by_date&start_date=${yesterday}&end_date=${yesterday}`; }
                else if (currentFilter === 'week') { const weekDates = getCurrentWeekDates(); url = `api.php?action=get_profit_report_week&start_date=${weekDates.start}&end_date=${weekDates.end}`; }
                else if (currentFilter === 'month') url = 'api.php?action=get_profit_report';
                else if (currentFilter === 'custom' && currentStartDate && currentEndDate) url = `api.php?action=get_profit_report_by_date&start_date=${currentStartDate}&end_date=${currentEndDate}`;
                else url = 'api.php?action=get_profit_report';
                const response = await fetch(url); const data = await response.json();
                if(data.error) { console.error('Profit error:', data.error); document.getElementById('profitTable').innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-red-500">Error: ' + data.error + '</td></tr>'; return; }
                const products = data.products || data;
                if(!products || products.length === 0) { document.getElementById('profitTable').innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No profit data available</td></tr>'; document.getElementById('totalProfit').innerText = 'GH₵0.00'; return; }
                let totalProfit = 0, html = '';
                for(let i = 0; i < products.length; i++) { const p = products[i]; const profit = parseFloat(p.profit || 0); totalProfit += profit;
                    html += `<tr class="border-b"><td class="px-3 md:px-6 py-2 md:py-3 font-medium">${escapeHtml(p.name || 'Unknown')}</td><td class="px-3 md:px-6 py-2 md:py-3 text-center">${p.sold || 0}</td><td class="px-3 md:px-6 py-2 md:py-3 text-right">${formatMoney(p.unit_price)}</td><td class="px-3 md:px-6 py-2 md:py-3 text-right">${formatMoney(p.cost_price)}</td><td class="px-3 md:px-6 py-2 md:py-3 text-right text-green-600 font-bold">${formatMoney(profit)}</td></tr>`;
                }
                document.getElementById('profitTable').innerHTML = html;
                document.getElementById('totalProfit').innerText = formatMoney(totalProfit);
            } catch(e) { console.error('Error loading profit:', e); document.getElementById('profitTable').innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-red-500">Error loading profit data</td></tr>'; }
        }

        document.getElementById('searchInput').addEventListener('input', function(e) { const searchTerm = e.target.value.toLowerCase(); if(!allSalesData || allSalesData.length === 0) return; const filtered = allSalesData.filter(sale => (sale.receipt_no && sale.receipt_no.toLowerCase().includes(searchTerm)) || (sale.cashier_name && sale.cashier_name.toLowerCase().includes(searchTerm)) || (sale.payment_method && sale.payment_method.toLowerCase().includes(searchTerm))); displaySalesTable(filtered); });

        async function showReceiptDetails(receiptNo) {
            try {
                const response = await fetch(`api.php?action=get_receipt&receipt_no=${receiptNo}`); const items = await response.json();
                if(items.error) { alert('Error loading receipt details'); return; }
                const sale = items[0]; const productItems = items.filter(item => item.product_name);
                let itemsHtml = '', subtotal = 0;
                for(let i = 0; i < productItems.length; i++) { const item = productItems[i]; const itemTotal = parseFloat(item.subtotal || 0); subtotal += itemTotal;
                    itemsHtml += `<tr class="border-b"><td class="py-2">${escapeHtml(item.product_name)}<\/td><td class="py-2 text-center">${item.quantity}<\/td><td class="py-2 text-right">${formatMoney(item.unit_price)}<\/td><td class="py-2 text-right font-medium">${formatMoney(itemTotal)}<\/td><\/tr>`;
                }
                const receiptHtml = `<div class="font-mono"><div class="text-center mb-6"><h2 class="text-xl font-bold">🏪 SuperMarket Pro</h2><p class="text-sm text-gray-500">123 Main Street, Accra, Ghana</p><p class="text-sm text-gray-500">Tel: (233) 123-456-7890</p><\/div><div class="border-t border-b py-3 mb-4"><div class="flex justify-between text-sm"><span class="font-medium">Receipt No:</span><span>${sale.receipt_no}</span><\/div><div class="flex justify-between text-sm mt-1"><span class="font-medium">Date:</span><span>${new Date(sale.sale_date).toLocaleString()}</span><\/div><div class="flex justify-between text-sm mt-1"><span class="font-medium">Customer Type:</span><span>${sale.customer_type === 'wholesale' ? '🏢 WHOLESALE' : '🏪 RETAIL'}</span><\/div><div class="flex justify-between text-sm mt-1"><span class="font-medium">Cashier:</span><span>${sale.cashier_name || 'Admin'}</span><\/div><div class="flex justify-between text-sm mt-1"><span class="font-medium">Payment:</span><span>${sale.payment_method || 'Cash'}</span><\/div><\/div><table class="w-full text-sm mb-4"><thead><tr class="border-b"><th class="text-left py-2">Item</th><th class="text-center py-2">Qty</th><th class="text-right py-2">Price</th><th class="text-right py-2">Total</th><\/tr><\/thead><tbody>${itemsHtml}<\/tbody><tfoot><tr class="border-t"><td colspan="3" class="py-2 text-right font-bold">Total:</td><td class="py-2 text-right font-bold">${formatMoney(subtotal)}<\/td><\/tr><\/tfoot><\/table><div class="text-center text-sm text-gray-500 border-t pt-4 mt-4"><p>Thank you for shopping!</p><p class="text-xs">No returns after 7 days</p><p class="text-xs mt-2">🇬🇭 Made in Ghana 🇬🇭</p><\/div><\/div>`;
                document.getElementById('receiptContent').innerHTML = receiptHtml;
                document.getElementById('receiptModal').classList.remove('hidden'); document.getElementById('receiptModal').classList.add('flex');
            } catch(e) { console.error('Error loading receipt:', e); alert('Error loading receipt details'); }
        }
        function closeReceiptModal() { document.getElementById('receiptModal').classList.add('hidden'); document.getElementById('receiptModal').classList.remove('flex'); }
        function printReceipt() { const content = document.getElementById('receiptContent').innerHTML; const printWindow = window.open('', '_blank'); printWindow.document.write(`<html><head><title>Receipt</title><style>body{font-family:monospace;padding:20px;width:300px;margin:auto}.text-center{text-align:center}.border-t{border-top:1px solid #ccc;margin:10px 0}.border-b{border-bottom:1px solid #ccc}table{width:100%}td,th{padding:4px 0}.font-bold{font-weight:bold}</style></head><body>${content}</body></html>`); printWindow.document.close(); printWindow.print(); }
        setFilter('today');
    </script>
</body>
</html> 