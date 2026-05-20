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
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Users - SuperMarket Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        .sidebar-link { transition: all 0.3s ease; display: block; white-space: nowrap; overflow: hidden; }
        .sidebar-link:hover { background-color: rgba(255,255,255,0.1); padding-left: 1.5rem; }
        .stat-card { transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }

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
            .stats-grid { grid-template-columns: repeat(2, 1fr) !important; gap: 0.75rem !important; }
            .stat-card { padding: 1rem !important; }
            .stat-card .text-3xl { font-size: 1.5rem !important; }
            .dark-mode-toggle { top: 0.75rem !important; right: 0.75rem !important; padding: 0.35rem !important; }
            .overflow-x-auto { overflow-x: auto; -webkit-overflow-scrolling: touch; }
            table { min-width: 600px; }
        }
        @media (min-width: 769px) { .menu-btn { display: none; } .close-sidebar-btn { display: none; } .sidebar-toggle-btn { display: flex; } }

        *:focus { outline: none !important; }
        .dark-mode-toggle { cursor: pointer; padding: 0.5rem; border-radius: 0.5rem; background: #e2e8f0; color: #1e293b; position: fixed; top: 1rem; right: 1rem; z-index: 1060; transition: all 0.3s; }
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
        body.dark-mode .text-purple-600 { color: #c084fc !important; }
        body.dark-mode .text-blue-600 { color: #93c5fd !important; }
        body.dark-mode input, body.dark-mode select { background-color: #0f172a !important; border-color: #334155 !important; color: #f1f5f9 !important; }
        body.dark-mode .dark-mode-toggle { background: #334155; color: #f1f5f9; }
        body.dark-mode .bg-purple-100 { background-color: #4c1d95 !important; }
        body.dark-mode .text-purple-800 { color: #d8b4fe !important; }
        body.dark-mode .bg-green-100 { background-color: #065f46 !important; }
        body.dark-mode .text-green-800 { color: #86efac !important; }
        body.dark-mode .bg-blue-100 { background-color: #1e3a8a !important; }
        body.dark-mode .text-blue-800 { color: #93c5fd !important; }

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
                <a href="users.php" class="sidebar-link block py-3 px-5 bg-indigo-700"><i class='bx bxs-group mr-2'></i> <span class="nav-text">Manage Users</span></a>
                <a href="logs.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-log-circle mr-2'></i> 📋 <span class="nav-text">Activity Logs</span></a>
                <a href="wholesale_customers.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700"><i class='bx bxs-business mr-2'></i> <span class="nav-text">Wholesale Customers</span></a>
            </nav>
            <div class="absolute bottom-0 w-full p-4 border-t border-indigo-700 user-info"><div class="flex items-center justify-between"><i class='bx bx-user-circle text-xl'></i><span class="truncate"><?php echo $_SESSION['full_name']; ?> (Admin)</span><a href="logout.php" class="hover:text-red-300"><i class='bx bx-log-out text-xl'></i></a></div></div>
        </div>

        <div class="main-content ml-64 flex-1 p-6">
            <div class="flex flex-wrap justify-between items-center mb-6"><h1 class="text-2xl md:text-3xl font-bold">👥 User Management</h1><button onclick="openAddModal()" class="bg-indigo-600 text-white px-3 py-2 md:px-4 md:py-2 rounded-lg hover:bg-indigo-700 transition flex items-center gap-2"><i class='bx bx-user-plus text-xl'></i><span>Add User</span></button></div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-6 mb-6 stats-grid">
                <div class="stat-card bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-indigo-500"><div class="flex items-center justify-between"><div><p class="text-gray-500 text-xs md:text-sm mb-1">Total Users</p><p class="text-xl md:text-3xl font-bold text-indigo-600" id="totalUsers">0</p></div><div class="w-8 h-8 md:w-12 md:h-12 bg-indigo-100 rounded-full flex items-center justify-center"><i class='bx bxs-group text-xl md:text-2xl text-indigo-600'></i></div></div></div>
                <div class="stat-card bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-green-500"><div class="flex items-center justify-between"><div><p class="text-gray-500 text-xs md:text-sm mb-1">Active Users</p><p class="text-xl md:text-3xl font-bold text-green-600" id="activeUsers">0</p></div><div class="w-8 h-8 md:w-12 md:h-12 bg-green-100 rounded-full flex items-center justify-center"><i class='bx bx-user-check text-xl md:text-2xl text-green-600'></i></div></div></div>
                <div class="stat-card bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-purple-500"><div class="flex items-center justify-between"><div><p class="text-gray-500 text-xs md:text-sm mb-1">Admin Users</p><p class="text-xl md:text-3xl font-bold text-purple-600" id="adminCount">0</p></div><div class="w-8 h-8 md:w-12 md:h-12 bg-purple-100 rounded-full flex items-center justify-center"><i class='bx bx-shield-alt-2 text-xl md:text-2xl text-purple-600'></i></div></div></div>
                <div class="stat-card bg-white rounded-xl shadow-sm p-4 md:p-6 border-l-4 border-blue-500"><div class="flex items-center justify-between"><div><p class="text-gray-500 text-xs md:text-sm mb-1">Cashiers</p><p class="text-xl md:text-3xl font-bold text-blue-600" id="cashierCount">0</p></div><div class="w-8 h-8 md:w-12 md:h-12 bg-blue-100 rounded-full flex items-center justify-center"><i class='bx bx-user-voice text-xl md:text-2xl text-blue-600'></i></div></div></div>
            </div>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden"><div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-200"><h2 class="text-lg md:text-xl font-bold">📋 System Users</h2><p class="text-xs md:text-sm text-gray-500 mt-1">Manage user accounts and permissions</p></div><div class="overflow-x-auto"><table class="w-full min-w-[600px]"><thead><tr class="bg-gray-50 border-b"><th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500">ID</th><th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500">Username</th><th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500">Full Name</th><th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500">Email</th><th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500">Role</th><th class="px-3 md:px-6 py-2 md:py-3 text-center text-xs font-medium text-gray-500">Status</th><th class="px-3 md:px-6 py-2 md:py-3 text-center text-xs font-medium text-gray-500">Actions</th></tr></thead><tbody id="usersTable" class="divide-y divide-gray-200"><tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">Loading...</td></tr></tbody></table></div></div>
        </div>
    </div>

    <div id="userModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4"><div class="bg-white rounded-xl shadow-xl max-w-md w-full max-h-[90vh] overflow-y-auto"><div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center sticky top-0 bg-white"><h2 id="modalTitle" class="text-xl font-bold">Add User</h2><button onclick="closeModal()" class="text-gray-400 hover:text-gray-600"><i class='bx bx-x text-2xl'></i></button></div><div class="p-6"><input type="hidden" id="userId"><div class="mb-4"><label class="block text-sm font-medium text-gray-700 mb-1">Username</label><div class="relative"><i class='bx bx-user absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400'></i><input type="text" id="username" class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" placeholder="Enter username"></div></div><div class="mb-4"><label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label><div class="relative"><i class='bx bx-user-circle absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400'></i><input type="text" id="fullname" class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" placeholder="Enter full name"></div></div><div class="mb-4"><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><div class="relative"><i class='bx bx-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400'></i><input type="email" id="email" class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" placeholder="Enter email"></div></div><div class="mb-4"><label class="block text-sm font-medium text-gray-700 mb-1">Password</label><div class="relative"><i class='bx bx-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400'></i><input type="password" id="password" class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" placeholder="Leave blank to keep current"></div><p class="text-xs text-gray-500 mt-1">* Password required when adding new user</p></div><div class="mb-6"><label class="block text-sm font-medium text-gray-700 mb-1">Role</label><select id="role" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500"><option value="admin">👑 Admin - Full Access</option><option value="cashier">💰 Cashier - Sales Only</option><option value="stock_manager">📦 Stock Manager - Products & Stock</option></select></div><div class="flex gap-3"><button onclick="saveUser()" class="flex-1 bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 flex items-center justify-center gap-2"><i class='bx bx-save text-lg'></i> Save</button><button onclick="closeModal()" class="flex-1 bg-gray-500 text-white py-2 rounded-lg hover:bg-gray-600">Cancel</button></div></div></div></div>

    <script>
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
        function getRoleBadge(role) { switch(role) { case 'admin': return '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-800 dark:text-purple-100"><i class="bx bx-shield-alt mr-1"></i> Admin</span>'; case 'cashier': return '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100"><i class="bx bx-user-voice mr-1"></i> Cashier</span>'; case 'stock_manager': return '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100"><i class="bx bx-box mr-1"></i> Stock Manager</span>'; default: return '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">' + role + '</span>'; } }
        function getStatusBadge(isActive) { if(isActive) return '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100"><i class="bx bx-check-circle mr-1"></i> Active</span>'; else return '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100"><i class="bx bx-x-circle mr-1"></i> Inactive</span>'; }
        async function loadUsers() {
            try { const response = await fetch('api.php?action=get_users'); const users = await response.json(); if(users.error) { console.error('Error:', users.error); return; }
                let total = users.length, active = 0, adminCount = 0, cashierCount = 0;
                for(let i = 0; i < users.length; i++) { if(users[i].is_active) active++; if(users[i].role === 'admin') adminCount++; if(users[i].role === 'cashier') cashierCount++; }
                document.getElementById('totalUsers').innerText = total; document.getElementById('activeUsers').innerText = active; document.getElementById('adminCount').innerText = adminCount; document.getElementById('cashierCount').innerText = cashierCount;
                const tableBody = document.getElementById('usersTable'); if(users.length === 0) { tableBody.innerHTML = '<tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">No users found<\/td><\/tr>'; return; }
                let html = ''; for(let i = 0; i < users.length; i++) { const u = users[i]; const isCurrentUser = (u.id == <?php echo $_SESSION['user_id']; ?>); html += `<tr class="border-b hover:bg-gray-50"><td class="px-3 md:px-6 py-2 md:py-3 text-sm">${u.id}<\/td><td class="px-3 md:px-6 py-2 md:py-3 font-medium">${escapeHtml(u.username)}${isCurrentUser ? ' <span class="text-xs text-indigo-500">(You)</span>' : ''}<\/td><td class="px-3 md:px-6 py-2 md:py-3">${escapeHtml(u.full_name)}<\/td><td class="px-3 md:px-6 py-2 md:py-3">${escapeHtml(u.email || '-')}<\/td><td class="px-3 md:px-6 py-2 md:py-3">${getRoleBadge(u.role)}<\/td><td class="px-3 md:px-6 py-2 md:py-3 text-center">${getStatusBadge(u.is_active)}<\/td><td class="px-3 md:px-6 py-2 md:py-3 text-center"><button onclick="editUser(${u.id})" class="text-blue-600 hover:text-blue-800 mr-2"><i class="bx bx-edit text-xl"><\/i><\/button>${!isCurrentUser ? `<button onclick="deleteUser(${u.id})" class="text-red-600 hover:text-red-800"><i class="bx bx-trash text-xl"><\/i><\/button>` : '<span class="text-gray-300 cursor-not-allowed"><i class="bx bx-trash text-xl"><\/i><\/span>'}<\/td><\/tr>`; }
                tableBody.innerHTML = html;
            } catch(e) { console.error('Error loading users:', e); document.getElementById('usersTable').innerHTML = '<tr><td colspan="7" class="px-6 py-8 text-center text-red-500">Error loading users<\/td><\/tr>'; }
        }
        function openAddModal() { document.getElementById('userId').value = ''; document.getElementById('username').value = ''; document.getElementById('fullname').value = ''; document.getElementById('email').value = ''; document.getElementById('password').value = ''; document.getElementById('role').value = 'cashier'; document.getElementById('modalTitle').innerText = 'Add User'; document.getElementById('userModal').classList.remove('hidden'); document.getElementById('userModal').classList.add('flex'); }
        function closeModal() { document.getElementById('userModal').classList.add('hidden'); document.getElementById('userModal').classList.remove('flex'); }
        async function editUser(id) { try { const response = await fetch('api.php?action=get_users'); const users = await response.json(); const user = users.find(u => u.id == id); if(user) { document.getElementById('userId').value = user.id; document.getElementById('username').value = user.username; document.getElementById('fullname').value = user.full_name; document.getElementById('email').value = user.email || ''; document.getElementById('role').value = user.role; document.getElementById('password').value = ''; document.getElementById('modalTitle').innerText = 'Edit User'; document.getElementById('userModal').classList.remove('hidden'); document.getElementById('userModal').classList.add('flex'); } } catch(e) { alert('Error loading user: ' + e.message); } }
        async function saveUser() { const id = document.getElementById('userId').value; const username = document.getElementById('username').value.trim(); const fullname = document.getElementById('fullname').value.trim(); const email = document.getElementById('email').value.trim(); const role = document.getElementById('role').value; const password = document.getElementById('password').value; if(!username) { alert('Please enter username'); return; } if(!fullname) { alert('Please enter full name'); return; } if(!id && !password) { alert('Please enter password for new user'); return; } const data = { id: id, username: username, full_name: fullname, email: email, role: role, password: password }; const action = id ? 'update_user' : 'add_user'; const btn = event.target; const originalText = btn.innerHTML; btn.disabled = true; btn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Saving...'; try { const response = await fetch(`api.php?action=${action}`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) }); const result = await response.json(); if(result.success) { alert(id ? 'User updated!' : 'User added!'); closeModal(); loadUsers(); } else { alert('Error: ' + (result.error || 'Unknown error')); } } catch(e) { alert('Error: ' + e.message); } finally { btn.disabled = false; btn.innerHTML = originalText; } }
        async function deleteUser(id) { if(confirm('Delete this user?')) { try { const response = await fetch('api.php?action=delete_user', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id: id }) }); const result = await response.json(); if(result.success) { alert('User deleted!'); loadUsers(); } else { alert('Error: ' + (result.error || 'Cannot delete')); } } catch(e) { alert('Error: ' + e.message); } } }
        loadUsers();
    </script>
</body>
</html>