<?php
require_once 'config.php';
if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit;
}
$role = $_SESSION['role'];
if($role !== 'admin') {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Wholesale Customers - SuperMarket Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        .sidebar-link { transition: all 0.3s ease; display: block; white-space: nowrap; overflow: hidden; }
        .sidebar-link:hover { background-color: rgba(255,255,255,0.1); padding-left: 1.5rem; }

        .sidebar-collapsed .desktop-sidebar { width: 70px !important; }
        .sidebar-collapsed .desktop-sidebar .sidebar-link span, .sidebar-collapsed .desktop-sidebar .logo-text, .sidebar-collapsed .desktop-sidebar .user-info span, .sidebar-collapsed .desktop-sidebar .nav-text { display: none !important; }
        .sidebar-collapsed .desktop-sidebar .sidebar-link i { margin-right: 0 !important; font-size: 1.5rem !important; text-align: center; width: 100%; }
        .sidebar-collapsed .desktop-sidebar .sidebar-link { text-align: center; padding: 0.75rem 0 !important; }
        .sidebar-collapsed .desktop-sidebar .p-5 { text-align: center; padding: 1rem 0 !important; }
        .sidebar-collapsed .desktop-sidebar .p-5 .logo-icon { font-size: 2rem; }
        .sidebar-collapsed .main-content { margin-left: 70px !important; }
        .sidebar-collapsed .desktop-sidebar .absolute.bottom-0 .flex { justify-content: center !important; }
        .sidebar-collapsed .desktop-sidebar .absolute.bottom-0 .flex span { display: none !important; }

        .sidebar-toggle-btn { position: fixed; left: 1rem; bottom: 1rem; z-index: 1070; background: #4f46e5; color: white; padding: 0.5rem; border-radius: 0.5rem; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.2); transition: all 0.3s; }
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
            .dark-mode-toggle { top: 0.75rem !important; right: 0.75rem !important; padding: 0.35rem !important; }
            .overflow-x-auto { overflow-x: auto; -webkit-overflow-scrolling: touch; }
            table { min-width: 500px; }
        }
        @media (min-width: 769px) { .menu-btn { display: none; } .close-sidebar-btn { display: none; } .sidebar-toggle-btn { display: flex; } }

        *:focus { outline: none !important; }
        .dark-mode-toggle { cursor: pointer; padding: 0.5rem; border-radius: 0.5rem; background: #e2e8f0; color: #1e293b; position: fixed; top: 1rem; right: 1rem; z-index: 1060; transition: all 0.3s; }
        
        body.dark-mode { background-color: #0f172a !important; }
        body.dark-mode .bg-white { background-color: #1e293b !important; }
        body.dark-mode .bg-gray-50, body.dark-mode .bg-gray-100 { background-color: #0f172a !important; }
        body.dark-mode .border, body.dark-mode .border-b { border-color: #334155 !important; }
        body.dark-mode * { color: #e2e8f0 !important; }
        body.dark-mode .bg-indigo-800, body.dark-mode .bg-indigo-800 * { color: #ffffff !important; }
        body.dark-mode .text-gray-500, body.dark-mode .text-gray-600, body.dark-mode .text-gray-700 { color: #94a3b8 !important; }
        body.dark-mode .text-gray-800 { color: #e2e8f0 !important; }
        body.dark-mode .text-indigo-600 { color: #a5b4fc !important; }
        body.dark-mode .text-red-600 { color: #fca5a5 !important; }
        body.dark-mode .text-green-600 { color: #86efac !important; }
        body.dark-mode .text-blue-600 { color: #93c5fd !important; }
        body.dark-mode input, body.dark-mode select { background-color: #0f172a !important; border-color: #334155 !important; color: #f1f5f9 !important; }
        body.dark-mode .dark-mode-toggle { background: #334155; color: #f1f5f9 !important; }
        
        .search-input { transition: all 0.2s ease; }
        .search-input:focus { border-color: #4f46e5; box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.2); }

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
            <div class="p-5 border-b border-indigo-700 mt-8 md:mt-0"><div class="logo-icon text-2xl">🏪</div><div class="logo-text font-bold text-xl mt-1">SuperMarket Pro</div></div>
            <nav class="mt-5">
                <a href="dashboard.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-dashboard mr-2'></i> <span class="nav-text">Dashboard</span></a>
                <a href="categories.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-category mr-2'></i> <span class="nav-text">Categories</span></a>
                <a href="products.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-box mr-2'></i> <span class="nav-text">Products</span></a>
                <a href="sales.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-cart-add mr-2'></i> <span class="nav-text">POS / Sales</span></a>
                <a href="stock.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-truck mr-2'></i> <span class="nav-text">Stock In</span></a>
                <a href="reports.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-report mr-2'></i> <span class="nav-text">Reports</span></a>
                <a href="users.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-group mr-2'></i> <span class="nav-text">Manage Users</span></a>
                <a href="logs.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-log-circle mr-2'></i> 📋 <span class="nav-text">Activity Logs</span></a>
                <a href="wholesale_customers.php" class="sidebar-link block py-3 px-5 bg-indigo-700"><i class='bx bxs-business mr-2'></i> <span class="nav-text">Wholesale Customers</span></a>
            </nav>
            <div class="absolute bottom-0 w-full p-4 border-t border-indigo-700 user-info"><div class="flex items-center justify-between"><i class='bx bx-user-circle text-xl'></i><span class="truncate"><?php echo $_SESSION['full_name']; ?> (<?php echo $_SESSION['role']; ?>)</span><a href="logout.php" class="hover:text-red-300"><i class='bx bx-log-out text-xl'></i></a></div></div>
        </div>

        <div class="main-content ml-64 flex-1 p-6">
            <div class="flex justify-between items-center mb-6"><h1 class="text-2xl md:text-3xl font-bold">🏢 Wholesale Customers</h1><button onclick="openAddModal()" class="bg-indigo-600 text-white px-3 py-2 md:px-4 md:py-2 rounded-lg hover:bg-indigo-700 transition flex items-center gap-2"><i class='bx bx-plus-circle'></i> Add Customer</button></div>

            <div class="mb-6"><div class="relative"><i class='bx bx-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xl'></i><input type="text" id="searchCustomerInput" placeholder="Search by business name, TIN number, or phone number..." class="search-input w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-indigo-500 dark:bg-gray-700 dark:text-white dark:border-gray-600"></div><p class="text-xs text-gray-500 mt-2" id="searchResultCount"></p></div>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden"><div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-200"><h2 class="text-lg md:text-xl font-bold">📋 Customer List</h2></div><div class="overflow-x-auto"><table class="w-full min-w-[500px]"><thead><tr class="bg-gray-50 border-b"><th class="px-3 md:px-6 py-2 md:py-3 text-left">ID</th><th class="px-3 md:px-6 py-2 md:py-3 text-left">Business Name</th><th class="px-3 md:px-6 py-2 md:py-3 text-left">TIN Number</th><th class="px-3 md:px-6 py-2 md:py-3 text-left">Phone</th><th class="px-3 md:px-6 py-2 md:py-3 text-left">Created At</th><th class="px-3 md:px-6 py-2 md:py-3 text-center">Actions</th></tr></thead><tbody id="customersTable" class="divide-y divide-gray-200"><tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Loading...</td></tr></tbody></table></div></div>
        </div>
    </div>

    <div id="customerModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4"><div class="bg-white rounded-xl shadow-xl max-w-md w-full"><div class="px-6 py-4 border-b flex justify-between items-center"><h2 id="modalTitle" class="text-xl font-bold">Add Wholesale Customer</h2><button onclick="closeModal()" class="text-gray-400 hover:text-gray-600"><i class='bx bx-x text-2xl'></i></button></div><div class="p-6"><input type="hidden" id="customerId"><div class="mb-4"><label class="block text-sm font-medium mb-1">Business Name *</label><input type="text" id="businessName" class="w-full px-3 py-2 border rounded-lg focus:border-indigo-500" placeholder="Enter business name"></div><div class="mb-4"><label class="block text-sm font-medium mb-1">TIN Number</label><input type="text" id="tinNumber" class="w-full px-3 py-2 border rounded-lg focus:border-indigo-500" placeholder="Tax Identification Number"></div><div class="mb-6"><label class="block text-sm font-medium mb-1">Phone Number</label><input type="text" id="phone" class="w-full px-3 py-2 border rounded-lg focus:border-indigo-500" placeholder="Contact number"></div><div class="flex gap-3"><button onclick="saveCustomer()" class="flex-1 bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700">Save</button><button onclick="closeModal()" class="flex-1 bg-gray-500 text-white py-2 rounded-lg hover:bg-gray-600">Cancel</button></div></div></div></div>

    <script>
        let allCustomersData = [];
        let isSidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        function toggleCollapseSidebar() { isSidebarCollapsed = !isSidebarCollapsed; const container = document.getElementById('appContainer'); const icon = document.getElementById('toggleIcon'); if (isSidebarCollapsed) { container.classList.add('sidebar-collapsed'); icon.classList.remove('bx-chevron-left'); icon.classList.add('bx-chevron-right'); localStorage.setItem('sidebarCollapsed', 'true'); } else { container.classList.remove('sidebar-collapsed'); icon.classList.remove('bx-chevron-right'); icon.classList.add('bx-chevron-left'); localStorage.setItem('sidebarCollapsed', 'false'); } }
        if (isSidebarCollapsed && window.innerWidth > 768) { document.getElementById('appContainer').classList.add('sidebar-collapsed'); const icon = document.getElementById('toggleIcon'); if(icon) { icon.classList.remove('bx-chevron-left'); icon.classList.add('bx-chevron-right'); } }
        function toggleSidebar() { document.getElementById('sidebar')?.classList.toggle('open'); document.getElementById('sidebarOverlay')?.classList.toggle('active'); }
        function closeSidebar() { document.getElementById('sidebar')?.classList.remove('open'); document.getElementById('sidebarOverlay')?.classList.remove('active'); }
        document.querySelectorAll('#sidebar a').forEach(link => { link.addEventListener('click', function() { if (window.innerWidth <= 768) { setTimeout(() => closeSidebar(), 150); } }); });
        window.addEventListener('resize', function() { if (window.innerWidth <= 768) { document.getElementById('appContainer').classList.remove('sidebar-collapsed'); } else if (isSidebarCollapsed) { document.getElementById('appContainer').classList.add('sidebar-collapsed'); } });

        function toggleDarkMode() { document.body.classList.toggle('dark-mode'); const icon = document.getElementById('darkModeIcon'); if(document.body.classList.contains('dark-mode')) { icon.classList.remove('bx-moon'); icon.classList.add('bx-sun'); localStorage.setItem('darkMode', 'enabled'); } else { icon.classList.remove('bx-sun'); icon.classList.add('bx-moon'); localStorage.setItem('darkMode', 'disabled'); } }
        if(localStorage.getItem('darkMode') === 'enabled') { document.body.classList.add('dark-mode'); document.getElementById('darkModeIcon')?.classList.remove('bx-moon'); document.getElementById('darkModeIcon')?.classList.add('bx-sun'); }

        function escapeHtml(text) { if(!text) return ''; const div = document.createElement('div'); div.textContent = text; return div.innerHTML; }
        document.getElementById('searchCustomerInput').addEventListener('input', function(e) { const searchTerm = e.target.value.toLowerCase(); filterCustomers(searchTerm); });
        function filterCustomers(searchTerm) { if(!allCustomersData || allCustomersData.length === 0) return; if(searchTerm === '') { displayCustomersTable(allCustomersData); updateSearchResultCount(allCustomersData.length, allCustomersData.length); return; } const filtered = allCustomersData.filter(customer => (customer.business_name && customer.business_name.toLowerCase().includes(searchTerm)) || (customer.tin_number && customer.tin_number.toLowerCase().includes(searchTerm)) || (customer.phone && customer.phone.toLowerCase().includes(searchTerm))); displayCustomersTable(filtered); updateSearchResultCount(filtered.length, allCustomersData.length); }
        function updateSearchResultCount(filteredCount, totalCount) { const countElement = document.getElementById('searchResultCount'); if(countElement) { if(filteredCount === totalCount) countElement.innerHTML = `Showing all ${totalCount} customers`; else countElement.innerHTML = `Found ${filteredCount} of ${totalCount} customers`; } }
        function displayCustomersTable(customers) { const tbody = document.getElementById('customersTable'); if(!customers || customers.length === 0) { tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No customers found<\/td><\/tr>'; return; } let html = ''; for(let c of customers) { html += `<tr class="border-b hover:bg-gray-50"><td class="px-3 md:px-6 py-2 md:py-3">${c.id}<\/td><td class="px-3 md:px-6 py-2 md:py-3 font-bold">${escapeHtml(c.business_name)}<\/td><td class="px-3 md:px-6 py-2 md:py-3">${escapeHtml(c.tin_number || '-')}<\/td><td class="px-3 md:px-6 py-2 md:py-3">${escapeHtml(c.phone || '-')}<\/td><td class="px-3 md:px-6 py-2 md:py-3">${new Date(c.created_at).toLocaleDateString()}<\/td><td class="px-3 md:px-6 py-2 md:py-3 text-center"><button onclick="editCustomer(${c.id})" class="text-blue-600 hover:text-blue-800 mr-2"><i class='bx bx-edit text-xl'><\/i><\/button><button onclick="deleteCustomer(${c.id})" class="text-red-600 hover:text-red-800"><i class='bx bx-trash text-xl'><\/i><\/button><\/td><\/tr>`; } tbody.innerHTML = html; }
        async function loadCustomers() { try { const response = await fetch('api.php?action=get_wholesale_customers'); const customers = await response.json(); allCustomersData = customers; displayCustomersTable(customers); updateSearchResultCount(customers.length, customers.length); document.getElementById('searchCustomerInput').value = ''; } catch(e) { console.error('Error:', e); document.getElementById('customersTable').innerHTML = '<tr><td colspan="6" class="px-6 py-8 text-center text-red-500">Error loading customers<\/td><\/tr>'; } }
        function openAddModal() { document.getElementById('customerId').value = ''; document.getElementById('businessName').value = ''; document.getElementById('tinNumber').value = ''; document.getElementById('phone').value = ''; document.getElementById('modalTitle').innerHTML = 'Add Wholesale Customer'; document.getElementById('customerModal').classList.remove('hidden'); document.getElementById('customerModal').classList.add('flex'); setTimeout(() => document.getElementById('businessName').focus(), 100); }
        function closeModal() { document.getElementById('customerModal').classList.add('hidden'); document.getElementById('customerModal').classList.remove('flex'); }
        async function editCustomer(id) { const response = await fetch('api.php?action=get_wholesale_customers'); const customers = await response.json(); const customer = customers.find(c => c.id == id); if(customer) { document.getElementById('customerId').value = customer.id; document.getElementById('businessName').value = customer.business_name; document.getElementById('tinNumber').value = customer.tin_number || ''; document.getElementById('phone').value = customer.phone || ''; document.getElementById('modalTitle').innerHTML = 'Edit Wholesale Customer'; document.getElementById('customerModal').classList.remove('hidden'); document.getElementById('customerModal').classList.add('flex'); setTimeout(() => document.getElementById('businessName').focus(), 100); } }
        async function saveCustomer() { const id = document.getElementById('customerId').value; const data = { business_name: document.getElementById('businessName').value.trim(), tin_number: document.getElementById('tinNumber').value, phone: document.getElementById('phone').value }; if(!data.business_name) { alert('Business name required'); return; } const action = id ? 'update_wholesale_customer' : 'add_wholesale_customer'; if(id) data.id = parseInt(id); const response = await fetch(`api.php?action=${action}`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) }); const result = await response.json(); if(result.success) { alert(id ? 'Customer updated!' : 'Customer added!'); closeModal(); loadCustomers(); } else { alert('Error: ' + (result.error || 'Unknown error')); } }
        async function deleteCustomer(id) { if(confirm('Delete this wholesale customer?')) { const response = await fetch('api.php?action=delete_wholesale_customer', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id: id }) }); const result = await response.json(); if(result.success) { alert('Customer deleted!'); loadCustomers(); } else { alert('Error deleting customer'); } } }
        loadCustomers();
    </script>
</body>
</html>