<?php
require_once 'config.php';
if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit;
}
$role = $_SESSION['role'];
if($role === 'stock_manager') {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>POS - SuperMarket Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        .sidebar-link { transition: all 0.3s ease; display: block; white-space: nowrap; overflow: hidden; }
        .sidebar-link:hover { background-color: rgba(255,255,255,0.1); padding-left: 1.5rem; }
        .product-card { transition: all 0.2s; cursor: pointer; }
        .product-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); }
        .cart-item { transition: all 0.2s; }
        .cart-item:hover { background-color: #f3f4f6; }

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
            .pos-grid { grid-template-columns: 1fr !important; gap: 1rem !important; }
            .customer-type-wrapper { top: 4rem !important; font-size: 12px !important; padding: 4px 12px !important; }
            .product-card { padding: 0.75rem !important; }
            .product-card .font-bold { font-size: 0.875rem !important; }
            .dark-mode-toggle { top: 0.75rem !important; right: 0.75rem !important; padding: 0.35rem !important; }
        }
        @media (min-width: 769px) {
            .menu-btn { display: none; }
            .close-sidebar-btn { display: none; }
            .sidebar-toggle-btn { display: flex; }
        }
        @media print {
            body * { visibility: hidden; }
            #receiptContent, #receiptContent * { visibility: visible; }
            #receiptContent { position: absolute; left: 0; top: 0; width: 100%; padding: 20px; }
        }

        *:focus { outline: none !important; box-shadow: none !important; }
        .dark-mode-toggle {
            cursor: pointer; padding: 0.5rem; border-radius: 0.5rem; background: #e2e8f0; color: #1e293b;
            position: fixed; top: 1rem; right: 1rem; z-index: 1060; transition: all 0.3s;
        }
        .dark-mode-toggle:hover { transform: scale(1.05); }
        
        .customer-type-wrapper {
            position: fixed;
            top: 1rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 999;
            background: #4f46e5;
            padding: 6px 16px;
            border-radius: 40px;
            color: white;
            font-weight: bold;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }
        .customer-type-wrapper select { background: white; color: #1e293b; padding: 4px 12px; border-radius: 20px; font-weight: bold; cursor: pointer; border: none; }
        body.dark-mode .customer-type-wrapper { background: #1e293b; }
        body.dark-mode .customer-type-wrapper select { background: #0f0f1a; color: white; }

        body.dark-mode { background-color: #1a1a2e; color: #eee; }
        body.dark-mode .bg-white { background-color: #16213e !important; color: #eee !important; }
        body.dark-mode .bg-gray-100, body.dark-mode .bg-gray-50 { background-color: #0f0f1a !important; }
        body.dark-mode .border, body.dark-mode .border-b, body.dark-mode .border-t, body.dark-mode .border-l { border-color: #2d2d44 !important; }
        body.dark-mode .text-gray-500, body.dark-mode .text-gray-600, body.dark-mode .text-gray-700 { color: #aaa !important; }
        body.dark-mode .text-gray-800 { color: #ddd !important; }
        body.dark-mode .dark-mode-toggle { background: #334155; color: #f1f5f9; }
        body.dark-mode input, body.dark-mode select, body.dark-mode textarea { background-color: #1e293b !important; border-color: #334155 !important; color: #f1f5f9 !important; }
        body.dark-mode .product-card { background-color: #1e293b !important; border-color: #334155 !important; }
        body.dark-mode .product-card:hover { background-color: #334155 !important; }
        body.dark-mode .cart-item:hover { background-color: #334155 !important; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="customer-type-wrapper"><span>👥 Customer Type:</span><select id="customer_type" onchange="updatePrices()"><option value="retail">🏪 Retail</option><option value="wholesale">🏢 Wholesale</option></select></div>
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
                <a href="sales.php" class="sidebar-link block py-3 px-5 bg-indigo-700"><i class='bx bxs-cart-add mr-2'></i> <span class="nav-text">POS / Sales</span></a>
                <a href="stock.php" class="sidebar-link block py-3 px-5 hover:bg-indigo-700" <?php echo ($role === 'cashier') ? 'style="display:none"' : ''; ?>><i class='bx bxs-truck mr-2'></i> <span class="nav-text">Stock In</span></a>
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
            <h1 class="text-2xl md:text-3xl font-bold mb-6 page-title">🛒 Point of Sale</h1>
            <div class="pos-grid grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-sm">
                        <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-200 dark:border-gray-700">
                            <h2 class="text-lg md:text-xl font-bold text-gray-800 dark:text-gray-200">📦 Products</h2>
                            <p class="text-xs md:text-sm text-gray-500 dark:text-gray-400">Click on any product to add to cart</p>
                        </div>
                        <div class="p-3 md:p-4">
                            <div class="relative mb-4"><i class='bx bx-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400'></i><input type="text" id="search" placeholder="Search product by name..." class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:border-indigo-500 dark:focus:border-indigo-400 dark:bg-gray-700 dark:text-white"></div>
                            <div id="productList" class="grid grid-cols-2 md:grid-cols-3 gap-2 md:gap-3 max-h-[500px] overflow-y-auto p-1"></div>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-sm sticky top-6">
                        <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-200 dark:border-gray-700">
                            <h2 class="text-lg md:text-xl font-bold text-gray-800 dark:text-gray-200">🛒 Current Sale</h2>
                            <p class="text-xs md:text-sm text-gray-500 dark:text-gray-400">Review items before checkout</p>
                        </div>
                        <div class="p-3 md:p-4">
                            <div id="cart" class="max-h-[350px] overflow-y-auto mb-4 space-y-2"></div>
                            <div class="border-t pt-4 mt-2 dark:border-gray-700">
                                <div class="flex justify-between items-center mb-3"><span class="text-gray-600 dark:text-gray-400 font-medium">Subtotal:</span><span class="text-xl font-bold text-indigo-600 dark:text-indigo-400" id="subtotal">GH₵0.00</span></div>
                                <div class="flex justify-between items-center mb-4"><span class="text-gray-600 dark:text-gray-400 font-medium">Total:</span><span class="text-2xl font-bold text-green-600 dark:text-green-400" id="total">GH₵0.00</span></div>
                                <div class="mb-4"><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Payment Method</label><select id="payment" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:border-indigo-500 dark:focus:border-indigo-400 dark:bg-gray-700 dark:text-white"><option value="Cash">💵 Cash</option><option value="Card">💳 Card</option><option value="Mobile Payment">📱 Mobile Payment</option></select></div>
                                <button onclick="checkout()" class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition flex items-center justify-center gap-2"><i class='bx bx-check-circle text-xl'></i> Complete Sale</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="receiptModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-md w-full max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-6 py-4 flex justify-between items-center"><h2 class="text-xl font-bold">🧾 Receipt</h2><button onclick="closeReceipt()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"><i class='bx bx-x text-2xl'></i></button></div>
            <div id="receiptContent" class="p-6"></div>
            <div class="sticky bottom-0 bg-gray-50 dark:bg-gray-900 border-t border-gray-200 dark:border-gray-700 px-6 py-4 flex gap-3"><button onclick="printReceipt()" class="flex-1 bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700"><i class='bx bx-printer'></i> Print</button><button onclick="closeReceipt()" class="flex-1 bg-gray-500 text-white py-2 rounded-lg hover:bg-gray-600">Close</button></div>
        </div>
    </div>

    <script>
        let products = [], cart = [];
        let isSidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        function toggleCollapseSidebar() {
            isSidebarCollapsed = !isSidebarCollapsed;
            const container = document.getElementById('appContainer'); const icon = document.getElementById('toggleIcon');
            if (isSidebarCollapsed) { container.classList.add('sidebar-collapsed'); icon.classList.remove('bx-chevron-left'); icon.classList.add('bx-chevron-right'); localStorage.setItem('sidebarCollapsed', 'true'); }
            else { container.classList.remove('sidebar-collapsed'); icon.classList.remove('bx-chevron-right'); icon.classList.add('bx-chevron-left'); localStorage.setItem('sidebarCollapsed', 'false'); }
        }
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
        
        async function updatePrices() { await loadProducts(); }
        async function loadProducts() {
            try { const response = await fetch('api.php?action=get_products'); products = await response.json(); displayProducts(products); }
            catch(e) { console.error('Error loading products:', e); document.getElementById('productList').innerHTML = '<p class="col-span-3 text-center text-red-500">Error loading products</p>'; }
        }
        async function displayProducts(list) {
            const container = document.getElementById('productList'); const customerType = document.getElementById('customer_type').value;
            if(!list || list.length === 0) { container.innerHTML = '<p class="col-span-3 text-center text-gray-500">No products found</p>'; return; }
            let html = '';
            for(let i = 0; i < list.length; i++) {
                const p = list[i]; const isOutOfStock = p.current_stock <= 0;
                let displayPrice = p.price_retail || p.unit_price;
                if(customerType === 'wholesale' && p.price_wholesale && p.price_wholesale > 0) displayPrice = p.price_wholesale;
                html += `<div data-id="${p.id}" data-price="${displayPrice}" data-stock="${p.current_stock}" data-name="${escapeHtml(p.name)}" onclick="addToCart(this)" class="product-card border rounded-lg p-2 md:p-3 ${isOutOfStock ? 'opacity-50 cursor-not-allowed bg-gray-100 dark:bg-gray-800' : 'hover:bg-indigo-50 dark:hover:bg-indigo-900'}">
                    <div class="font-bold text-gray-800 dark:text-gray-200 text-sm md:text-base">${escapeHtml(p.name)}</div>
                    <div class="text-indigo-600 dark:text-indigo-400 font-bold mt-1 text-sm md:text-base">${formatMoney(displayPrice)}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">Stock: ${p.current_stock}</div>
                </div>`;
            }
            container.innerHTML = html;
        }
        document.getElementById('search').addEventListener('input', (e) => { const search = e.target.value.toLowerCase(); const filtered = products.filter(p => p.name.toLowerCase().includes(search)); displayProducts(filtered); });
        function addToCart(element) {
            const id = parseInt(element.getAttribute('data-id')); const name = element.getAttribute('data-name'); const price = parseFloat(element.getAttribute('data-price')); const stock = parseInt(element.getAttribute('data-stock'));
            if(stock <= 0) { alert('Out of stock!'); return; }
            const existing = cart.find(i => i.id === id);
            if(existing) { if(existing.qty + 1 > stock) { alert(`Only ${stock} in stock!`); return; } existing.qty++; existing.subtotal = existing.qty * existing.price; }
            else { cart.push({ id, name, price: price, qty: 1, subtotal: price }); }
            updateCart();
        }
        function updateCart() {
            const container = document.getElementById('cart');
            if(cart.length === 0) { container.innerHTML = '<div class="text-center text-gray-500 py-8">No items added</div>'; document.getElementById('subtotal').innerText = formatMoney(0); document.getElementById('total').innerText = formatMoney(0); return; }
            let html = '', subtotal = 0;
            for(let i = 0; i < cart.length; i++) { const item = cart[i]; subtotal += item.subtotal;
                html += `<div class="cart-item flex justify-between items-center border-b py-2 md:py-3"><div class="flex-1"><div class="font-bold text-gray-800 dark:text-gray-200 text-sm md:text-base">${escapeHtml(item.name)}</div><div class="text-xs md:text-sm text-gray-500 dark:text-gray-400">${formatMoney(item.price)} x ${item.qty}</div></div><div class="font-bold text-indigo-600 dark:text-indigo-400 text-sm md:text-base">${formatMoney(item.subtotal)}</div><button onclick="removeItem(${i})" class="ml-3 text-red-500 hover:text-red-700"><i class='bx bx-trash text-xl'></i></button></div>`;
            }
            container.innerHTML = html; document.getElementById('subtotal').innerText = formatMoney(subtotal); document.getElementById('total').innerText = formatMoney(subtotal);
        }
        function removeItem(index) { cart.splice(index, 1); updateCart(); }
        async function checkout() {
            if(cart.length === 0) { alert('Cart is empty!'); return; }
            const total = cart.reduce((sum, item) => sum + item.subtotal, 0); const customerType = document.getElementById('customer_type').value;
            const data = { items: cart.map(item => ({ product_id: item.id, quantity: item.qty, price: item.price, subtotal: item.subtotal })), total: total, payment_method: document.getElementById('payment').value, customer_type: customerType };
            const btn = event.target; const originalText = btn.innerHTML; btn.disabled = true; btn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Processing...';
            try {
                const response = await fetch('api.php?action=process_sale', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) });
                const result = await response.json();
                if(result.success) { await showReceipt(result.receipt_no); cart = []; updateCart(); loadProducts(); alert('Sale completed successfully!'); }
                else { alert('Error: ' + (result.error || 'Unknown error')); }
            } catch(e) { alert('Error: ' + e.message); }
            finally { btn.disabled = false; btn.innerHTML = originalText; }
        }
        async function showReceipt(no) {
            try {
                const response = await fetch(`api.php?action=get_receipt&receipt_no=${no}`); const data = await response.json();
                if(data.error) { alert('Error loading receipt'); return; }
                let itemsHtml = '', total = 0;
                for(let i = 0; i < data.length; i++) { const item = data[i]; if(item.product_name) { itemsHtml += `<tr><td class="py-1">${escapeHtml(item.product_name)}<\/td><td class="px-2 text-center">x${item.quantity}<\/td><td class="text-right">${formatMoney(item.subtotal)}<\/td><\/tr>`; total = item.subtotal; } }
                const receiptHtml = `<div class="text-center font-mono"><h2 class="text-xl font-bold">🏪 SuperMarket Pro</h2><p class="text-sm text-gray-500">123 Main Street, Accra, Ghana</p><p class="text-sm text-gray-500">Tel: (233) 123-456-7890</p><div class="border-t my-3"></div><p><strong>Receipt:</strong> ${no}</p><p><strong>Date:</strong> ${new Date().toLocaleString()}</p><p><strong>Cashier:</strong> ${data[0]?.cashier_name || 'Admin'}</p><p><strong>Customer Type:</strong> ${data[0]?.customer_type === 'wholesale' ? '🏢 WHOLESALE' : '🏪 RETAIL'}</p><p><strong>Payment:</strong> ${data[0]?.payment_method}</p><div class="border-t my-3"></div><table class="w-full text-sm">${itemsHtml}</table><div class="border-t my-3"></div><p class="text-lg font-bold">Total: ${formatMoney(data[0]?.total_amount || 0)}</p><div class="border-t my-3"></div><p>Thank you for shopping!</p><p class="text-xs text-gray-500">No returns after 7 days</p><p class="text-xs text-gray-500 mt-2">🇬🇭 Made in Ghana 🇬🇭</p><\/div>`;
                document.getElementById('receiptContent').innerHTML = receiptHtml; document.getElementById('receiptModal').classList.remove('hidden'); document.getElementById('receiptModal').classList.add('flex');
            } catch(e) { alert('Error generating receipt: ' + e.message); }
        }
        function closeReceipt() { document.getElementById('receiptModal').classList.add('hidden'); document.getElementById('receiptModal').classList.remove('flex'); }
        function printReceipt() { const content = document.getElementById('receiptContent').innerHTML; const printWindow = window.open('', '_blank'); printWindow.document.write(`<html><head><title>Receipt</title><style>body{font-family:monospace;padding:20px;width:300px;margin:auto}.text-center{text-align:center}.border-t{border-top:1px solid #ccc;margin:10px 0}table{width:100%}td{padding:4px 0}.font-bold{font-weight:bold}</style></head><body>${content}</body></html>`); printWindow.document.close(); printWindow.print(); }
        loadProducts();
    </script>
</body>
</html>