<?php
require_once 'config.php';

$action = $_GET['action'] ?? '';

// Function to log activities
function logActivity($pdo, $action_type, $description) {
    global $ip;
    try {
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, username, action_type, description, ip_address) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['user_id'] ?? null,
            $_SESSION['username'] ?? 'system',
            $action_type,
            $description,
            $ip ?? '127.0.0.1'
        ]);
    } catch(Exception $e) {
        // Silent fail - don't break the main function
    }
}

// Simple error handler
function sendResponse($data) {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

try {
    switch($action) {
        
        // ============ PRODUCTS ============
        case 'get_products':
            $stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.name");
            sendResponse($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;
            
        case 'add_product':
            $data = json_decode(file_get_contents('php://input'), true);
            if(empty($data['name']) || empty($data['unit_price'])) {
                sendResponse(['success' => false, 'error' => 'Product name and price required']);
                break;
            }
            $stmt = $pdo->prepare("INSERT INTO products (name, category_id, unit_price, cost_price, current_stock, min_stock, price_retail, price_wholesale, wholesale_min_qty) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $result = $stmt->execute([
                $data['name'],
                !empty($data['category_id']) ? $data['category_id'] : null,
                $data['unit_price'],
                $data['cost_price'] ?? 0,
                $data['current_stock'] ?? 0,
                $data['min_stock'] ?? 5,
                $data['price_retail'] ?? $data['unit_price'],
                $data['price_wholesale'] ?? 0,
                $data['wholesale_min_qty'] ?? 10
            ]);
            
            if($result) {
                logActivity($pdo, 'add_product', "Added product: " . $data['name']);
            }
            
            sendResponse(['success' => $result, 'id' => $pdo->lastInsertId()]);
            break;
            
        case 'update_product':
            $data = json_decode(file_get_contents('php://input'), true);
            if(empty($data['id'])) {
                sendResponse(['success' => false, 'error' => 'Product ID required']);
                break;
            }
            $stmt = $pdo->prepare("UPDATE products SET name = ?, category_id = ?, unit_price = ?, cost_price = ?, min_stock = ?, price_retail = ?, price_wholesale = ?, wholesale_min_qty = ? WHERE id = ?");
            $result = $stmt->execute([
                $data['name'],
                !empty($data['category_id']) ? $data['category_id'] : null,
                $data['unit_price'],
                $data['cost_price'],
                $data['min_stock'],
                $data['price_retail'] ?? $data['unit_price'],
                $data['price_wholesale'] ?? 0,
                $data['wholesale_min_qty'] ?? 10,
                $data['id']
            ]);
            
            if($result) {
                logActivity($pdo, 'edit_product', "Edited product: " . $data['name']);
            }
            
            sendResponse(['success' => $result]);
            break;
            
        case 'delete_product':
            $data = json_decode(file_get_contents('php://input'), true);
            if(empty($data['id'])) {
                sendResponse(['success' => false, 'error' => 'Product ID required']);
                break;
            }
            
            $stmt = $pdo->prepare("SELECT name FROM products WHERE id = ?");
            $stmt->execute([$data['id']]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            $productName = $product['name'] ?? 'Unknown';
            
            try {
                $pdo->beginTransaction();
                
                $stmt = $pdo->prepare("DELETE FROM sale_items WHERE product_id = ?");
                $stmt->execute([$data['id']]);
                
                $stmt = $pdo->prepare("DELETE FROM stock_in WHERE product_id = ?");
                $stmt->execute([$data['id']]);
                
                $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
                $result = $stmt->execute([$data['id']]);
                
                $pdo->commit();
                
                if($result) {
                    logActivity($pdo, 'delete_product', "Deleted product: " . $productName);
                }
                
                sendResponse(['success' => $result]);
            } catch(Exception $e) {
                $pdo->rollBack();
                sendResponse(['success' => false, 'error' => $e->getMessage()]);
            }
            break;
            
        case 'update_stock':
            $data = json_decode(file_get_contents('php://input'), true);
            if(empty($data['product_id']) || empty($data['quantity'])) {
                sendResponse(['success' => false, 'error' => 'Product ID and quantity required']);
                break;
            }
            
            $stmt = $pdo->prepare("SELECT name FROM products WHERE id = ?");
            $stmt->execute([$data['product_id']]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $stmt = $pdo->prepare("UPDATE products SET current_stock = current_stock + ? WHERE id = ?");
            $stmt->execute([$data['quantity'], $data['product_id']]);
            $stmt2 = $pdo->prepare("INSERT INTO stock_in (product_id, quantity, unit_cost, notes) VALUES (?, ?, ?, ?)");
            $stmt2->execute([$data['product_id'], $data['quantity'], $data['unit_cost'] ?? 0, $data['notes'] ?? '']);
            
            logActivity($pdo, 'stock_in', "Added {$data['quantity']} units to product: " . ($product['name'] ?? 'Unknown'));
            
            sendResponse(['success' => true]);
            break;
            
        case 'get_low_stock':
            $stmt = $pdo->query("SELECT id, name, current_stock, min_stock FROM products WHERE current_stock <= min_stock");
            sendResponse($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;
            
        // ============ CATEGORIES ============
        case 'get_categories':
    $stmt = $pdo->query("SELECT id, name, description FROM categories ORDER BY name");
    sendResponse($stmt->fetchAll(PDO::FETCH_ASSOC));
    break;
            
        case 'add_category':
            $data = json_decode(file_get_contents('php://input'), true);
            if(empty($data['name'])) {
                sendResponse(['success' => false, 'error' => 'Category name required']);
                break;
            }
            // Check for duplicate
            $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE name = ?");
            $checkStmt->execute([$data['name']]);
            if($checkStmt->fetchColumn() > 0) {
                sendResponse(['success' => false, 'error' => 'Category already exists']);
                break;
            }
            $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
            $result = $stmt->execute([$data['name'], $data['description'] ?? '']);
            sendResponse(['success' => $result, 'id' => $pdo->lastInsertId()]);
            break;
            
        case 'update_category':
            $data = json_decode(file_get_contents('php://input'), true);
            if(empty($data['id']) || empty($data['name'])) {
                sendResponse(['success' => false, 'error' => 'Category ID and name required']);
                break;
            }
            $stmt = $pdo->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
            $result = $stmt->execute([$data['name'], $data['description'] ?? '', $data['id']]);
            sendResponse(['success' => $result]);
            break;
            
        case 'delete_category':
            $data = json_decode(file_get_contents('php://input'), true);
            if(empty($data['id'])) {
                sendResponse(['success' => false, 'error' => 'Category ID required']);
                break;
            }
            // Check if category has products
            $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
            $checkStmt->execute([$data['id']]);
            if($checkStmt->fetchColumn() > 0) {
                sendResponse(['success' => false, 'error' => 'Cannot delete category with existing products']);
                break;
            }
            $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
            $result = $stmt->execute([$data['id']]);
            sendResponse(['success' => $result]);
            break;
            
        // ============ SALES ============
        case 'process_sale':
            $data = json_decode(file_get_contents('php://input'), true);
            if(empty($data['items']) || empty($data['total'])) {
                sendResponse(['success' => false, 'error' => 'Sale items and total required']);
                break;
            }
            
            $receipt_no = 'RCP' . date('YmdHis') . rand(100, 999);
            $customer_type = $data['customer_type'] ?? 'retail';
            $customer_id = $data['customer_id'] ?? null;
            
            try {
                $pdo->beginTransaction();
                
                $stmt = $pdo->prepare("INSERT INTO sales (receipt_no, total_amount, payment_method, cashier_name, customer_type, customer_id) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$receipt_no, $data['total'], $data['payment_method'], $_SESSION['full_name'] ?? 'Admin', $customer_type, $customer_id]);
                $sale_id = $pdo->lastInsertId();
                
                foreach($data['items'] as $item) {
                    $stmt2 = $pdo->prepare("INSERT INTO sale_items (sale_id, product_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)");
                    $stmt2->execute([$sale_id, $item['product_id'], $item['quantity'], $item['price'], $item['subtotal']]);
                    $stmt3 = $pdo->prepare("UPDATE products SET current_stock = current_stock - ? WHERE id = ?");
                    $stmt3->execute([$item['quantity'], $item['product_id']]);
                }
                
                $pdo->commit();
                
                logActivity($pdo, 'sale', "Sale completed: $receipt_no - Total: GH₵" . $data['total'] . " - Type: $customer_type");
                
                sendResponse(['success' => true, 'receipt_no' => $receipt_no]);
                
            } catch(Exception $e) {
                $pdo->rollBack();
                sendResponse(['success' => false, 'error' => $e->getMessage()]);
            }
            break;
            
        case 'get_receipt':
            $receipt_no = $_GET['receipt_no'] ?? '';
            if(empty($receipt_no)) {
                sendResponse(['error' => 'Receipt number required']);
                break;
            }
            $stmt = $pdo->prepare("SELECT s.*, si.product_id, si.quantity, si.unit_price, si.subtotal, p.name as product_name 
                                    FROM sales s 
                                    LEFT JOIN sale_items si ON s.id = si.sale_id 
                                    LEFT JOIN products p ON si.product_id = p.id 
                                    WHERE s.receipt_no = ?");
            $stmt->execute([$receipt_no]);
            sendResponse($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;
            
        case 'get_daily_sales':
            $stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) as total, COUNT(*) as count FROM sales WHERE DATE(sale_date) = CURDATE()");
            sendResponse($stmt->fetch(PDO::FETCH_ASSOC));
            break;
            
        case 'get_sales_report':
            $period = $_GET['period'] ?? 'today';
            if($period == 'today') {
                $stmt = $pdo->query("SELECT s.*, COUNT(si.id) as items_sold FROM sales s LEFT JOIN sale_items si ON s.id = si.sale_id WHERE DATE(s.sale_date) = CURDATE() GROUP BY s.id ORDER BY s.sale_date DESC");
            } elseif($period == 'week') {
                $stmt = $pdo->query("SELECT s.*, COUNT(si.id) as items_sold FROM sales s LEFT JOIN sale_items si ON s.id = si.sale_id WHERE YEARWEEK(s.sale_date) = YEARWEEK(CURDATE()) GROUP BY s.id ORDER BY s.sale_date DESC");
            } else {
                $stmt = $pdo->query("SELECT s.*, COUNT(si.id) as items_sold FROM sales s LEFT JOIN sale_items si ON s.id = si.sale_id WHERE MONTH(s.sale_date) = MONTH(CURDATE()) GROUP BY s.id ORDER BY s.sale_date DESC");
            }
            sendResponse($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;
            
        case 'get_profit_report':
            try {
                $stmt = $pdo->query("SELECT 
                                        p.name, 
                                        SUM(si.quantity) as sold,
                                        AVG(si.unit_price) as avg_selling_price,
                                        p.cost_price,
                                        SUM(si.quantity * (si.unit_price - p.cost_price)) as profit 
                                    FROM sale_items si 
                                    JOIN products p ON si.product_id = p.id 
                                    GROUP BY p.id 
                                    ORDER BY profit DESC 
                                    LIMIT 10");
                $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $formatted = array_map(function($item) {
                    return [
                        'name' => $item['name'],
                        'sold' => intval($item['sold']),
                        'unit_price' => floatval($item['avg_selling_price']),
                        'cost_price' => floatval($item['cost_price']),
                        'profit' => floatval($item['profit'])
                    ];
                }, $result);
                
                sendResponse($formatted);
            } catch(Exception $e) {
                sendResponse(['error' => $e->getMessage()]);
            }
            break;
            
        case 'get_inventory_stats':
            $stmt = $pdo->query("SELECT SUM(current_stock * cost_price) as total_value, COUNT(*) as total_products, SUM(CASE WHEN current_stock <= min_stock THEN 1 ELSE 0 END) as low_stock_count FROM products");
            sendResponse($stmt->fetch(PDO::FETCH_ASSOC));
            break;
            
        // ============ STOCK HISTORY ============
        case 'get_stock_history':
            $stmt = $pdo->query("SELECT s.*, p.name as product_name 
                                 FROM stock_in s 
                                 JOIN products p ON s.product_id = p.id 
                                 ORDER BY s.date_received DESC 
                                 LIMIT 50");
            sendResponse($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;
            
        // ============ SALES REPORT BY DATE ============
        case 'get_sales_report_by_date':
            $start_date = $_GET['start_date'] ?? '';
            $end_date = $_GET['end_date'] ?? '';
            
            $sql = "SELECT s.*, COUNT(si.id) as items_sold FROM sales s LEFT JOIN sale_items si ON s.id = si.sale_id WHERE 1=1";
            
            if(!empty($start_date)) {
                $sql .= " AND DATE(s.sale_date) >= '$start_date'";
            }
            if(!empty($end_date)) {
                $sql .= " AND DATE(s.sale_date) <= '$end_date'";
            }
            
            $sql .= " GROUP BY s.id ORDER BY s.sale_date DESC";
            
            $stmt = $pdo->query($sql);
            sendResponse($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;
            
        // ============ PROFIT REPORT BY DATE ============
        case 'get_profit_report_by_date':
            $start_date = $_GET['start_date'] ?? '';
            $end_date = $_GET['end_date'] ?? '';
            
            $sql = "SELECT 
                        p.id,
                        p.name, 
                        COALESCE(SUM(si.quantity), 0) as sold,
                        p.unit_price,
                        p.cost_price,
                        COALESCE(SUM(si.quantity * (si.unit_price - p.cost_price)), 0) as profit 
                    FROM products p
                    LEFT JOIN sale_items si ON p.id = si.product_id
                    LEFT JOIN sales s ON si.sale_id = s.id";
            
            if(!empty($start_date) || !empty($end_date)) {
                $sql .= " WHERE 1=1";
                if(!empty($start_date)) {
                    $sql .= " AND DATE(s.sale_date) >= '$start_date'";
                }
                if(!empty($end_date)) {
                    $sql .= " AND DATE(s.sale_date) <= '$end_date'";
                }
            }
            
            $sql .= " GROUP BY p.id ORDER BY profit DESC LIMIT 20";
            
            $stmt = $pdo->query($sql);
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $totalProfit = array_sum(array_column($products, 'profit'));
            
            sendResponse([
                'products' => $products,
                'total_profit' => $totalProfit
            ]);
            break;
            
        // ============ USERS ============
        case 'get_users':
            if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
                sendResponse(['error' => 'Unauthorized']);
                break;
            }
            $stmt = $pdo->query("SELECT id, username, full_name, email, role, is_active FROM users ORDER BY id");
            sendResponse($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;
            
        case 'add_user':
            if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
                sendResponse(['error' => 'Unauthorized']);
                break;
            }
            $data = json_decode(file_get_contents('php://input'), true);
            if(empty($data['username']) || empty($data['password']) || empty($data['full_name'])) {
                sendResponse(['success' => false, 'error' => 'Username, password and full name required']);
                break;
            }
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, email, role, is_active) VALUES (?, ?, ?, ?, ?, 1)");
            $result = $stmt->execute([$data['username'], $hashedPassword, $data['full_name'], $data['email'] ?? '', $data['role'] ?? 'cashier']);
            
            if($result) {
                logActivity($pdo, 'add_user', "Added user: " . $data['username']);
            }
            
            sendResponse(['success' => $result]);
            break;
            
        case 'update_user':
            if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
                sendResponse(['error' => 'Unauthorized']);
                break;
            }
            $data = json_decode(file_get_contents('php://input'), true);
            if(empty($data['id'])) {
                sendResponse(['success' => false, 'error' => 'User ID required']);
                break;
            }
            if(!empty($data['password'])) {
                $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET username = ?, password = ?, full_name = ?, email = ?, role = ? WHERE id = ?");
                $result = $stmt->execute([$data['username'], $hashedPassword, $data['full_name'], $data['email'], $data['role'], $data['id']]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET username = ?, full_name = ?, email = ?, role = ? WHERE id = ?");
                $result = $stmt->execute([$data['username'], $data['full_name'], $data['email'], $data['role'], $data['id']]);
            }
            
            if($result) {
                logActivity($pdo, 'edit_user', "Edited user: " . $data['username']);
            }
            
            sendResponse(['success' => $result]);
            break;
            
        case 'delete_user':
            if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
                sendResponse(['error' => 'Unauthorized']);
                break;
            }
            $data = json_decode(file_get_contents('php://input'), true);
            if(empty($data['id'])) {
                sendResponse(['success' => false, 'error' => 'User ID required']);
                break;
            }
            if($data['id'] == $_SESSION['user_id']) {
                sendResponse(['success' => false, 'error' => 'Cannot delete your own account']);
                break;
            }
            
            $stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
            $stmt->execute([$data['id']]);
            $username = $stmt->fetchColumn();
            
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $result = $stmt->execute([$data['id']]);
            
            if($result) {
                logActivity($pdo, 'delete_user', "Deleted user: " . $username);
            }
            
            sendResponse(['success' => $result]);
            break;
            
        // ============ ACTIVITY LOGS ============
        case 'get_activity_logs':
            if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
                sendResponse(['error' => 'Unauthorized']);
                break;
            }
            
            $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 500;
            $start_date = $_GET['start_date'] ?? '';
            $end_date = $_GET['end_date'] ?? '';
            $action_type = $_GET['action_type'] ?? '';
            
            $sql = "SELECT l.*, u.full_name as user_name FROM activity_logs l LEFT JOIN users u ON l.user_id = u.id WHERE 1=1";
            
            if(!empty($start_date)) {
                $sql .= " AND DATE(l.created_at) >= '" . $start_date . "'";
            }
            if(!empty($end_date)) {
                $sql .= " AND DATE(l.created_at) <= '" . $end_date . "'";
            }
            if(!empty($action_type) && $action_type != 'all') {
                $sql .= " AND l.action_type = '" . $action_type . "'";
            }
            
            $sql .= " ORDER BY l.created_at DESC LIMIT " . $limit;
            
            $stmt = $pdo->query($sql);
            sendResponse($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;
            
        // ============ LOGIN/LOGOUT LOG ============
        case 'login_log':
            $data = json_decode(file_get_contents('php://input'), true);
            logActivity($pdo, $data['action'], $data['description']);
            sendResponse(['success' => true]);
            break;
            
        // ============ WHOLESALE PRICE ENDPOINT ============
        case 'get_price':
            $id = $_GET['id'] ?? 0;
            $type = $_GET['type'] ?? 'retail';
            $quantity = $_GET['quantity'] ?? 1;
            
            if($type == 'wholesale') {
                $stmt = $pdo->prepare("SELECT price_wholesale, wholesale_min_qty, price_retail FROM products WHERE id = ?");
                $stmt->execute([$id]);
                $product = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if($product && $product['price_wholesale'] > 0 && $quantity >= ($product['wholesale_min_qty'] ?? 10)) {
                    $price = $product['price_wholesale'];
                } else {
                    $price = $product['price_retail'] ?? 0;
                }
            } else {
                $stmt = $pdo->prepare("SELECT price_retail as price FROM products WHERE id = ?");
                $stmt->execute([$id]);
                $product = $stmt->fetch(PDO::FETCH_ASSOC);
                $price = $product['price'] ?? 0;
            }
            
            sendResponse(['price' => floatval($price)]);
            break;
            
        // ============ WHOLESALE CUSTOMERS CRUD ============
        case 'get_wholesale_customers':
            $stmt = $pdo->query("SELECT * FROM wholesale_customers ORDER BY business_name");
            sendResponse($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;
            
        case 'add_wholesale_customer':
            $data = json_decode(file_get_contents('php://input'), true);
            if(empty($data['business_name'])) {
                sendResponse(['success' => false, 'error' => 'Business name required']);
                break;
            }
            $stmt = $pdo->prepare("INSERT INTO wholesale_customers (business_name, tin_number, phone) VALUES (?, ?, ?)");
            $result = $stmt->execute([$data['business_name'], $data['tin_number'] ?? '', $data['phone'] ?? '']);
            sendResponse(['success' => $result, 'id' => $pdo->lastInsertId()]);
            break;
            
        case 'update_wholesale_customer':
            $data = json_decode(file_get_contents('php://input'), true);
            if(empty($data['id'])) {
                sendResponse(['success' => false, 'error' => 'Customer ID required']);
                break;
            }
            $stmt = $pdo->prepare("UPDATE wholesale_customers SET business_name = ?, tin_number = ?, phone = ? WHERE id = ?");
            $result = $stmt->execute([$data['business_name'], $data['tin_number'] ?? '', $data['phone'] ?? '', $data['id']]);
            sendResponse(['success' => $result]);
            break;
            
        case 'delete_wholesale_customer':
            $data = json_decode(file_get_contents('php://input'), true);
            if(empty($data['id'])) {
                sendResponse(['success' => false, 'error' => 'Customer ID required']);
                break;
            }
            $stmt = $pdo->prepare("DELETE FROM wholesale_customers WHERE id = ?");
            $result = $stmt->execute([$data['id']]);
            sendResponse(['success' => $result]);
            break;

            // ============ WEEKLY SALES REPORT ============
case 'get_sales_report_week':
    $start_date = $_GET['start_date'] ?? '';
    $end_date = $_GET['end_date'] ?? '';
    
    if(empty($start_date) || empty($end_date)) {
        sendResponse(['error' => 'Start date and end date required']);
        break;
    }
    
    $stmt = $pdo->prepare("SELECT s.*, COUNT(si.id) as items_sold 
                           FROM sales s 
                           LEFT JOIN sale_items si ON s.id = si.sale_id 
                           WHERE DATE(s.sale_date) BETWEEN ? AND ?
                           GROUP BY s.id 
                           ORDER BY s.sale_date DESC");
    $stmt->execute([$start_date, $end_date]);
    sendResponse($stmt->fetchAll(PDO::FETCH_ASSOC));
    break;

// ============ WEEKLY PROFIT REPORT ============
case 'get_profit_report_week':
    $start_date = $_GET['start_date'] ?? '';
    $end_date = $_GET['end_date'] ?? '';
    
    if(empty($start_date) || empty($end_date)) {
        sendResponse(['error' => 'Start date and end date required']);
        break;
    }
    
    $stmt = $pdo->prepare("SELECT 
                                p.id,
                                p.name, 
                                COALESCE(SUM(si.quantity), 0) as sold,
                                p.unit_price,
                                p.cost_price,
                                COALESCE(SUM(si.quantity * (si.unit_price - p.cost_price)), 0) as profit 
                            FROM products p
                            LEFT JOIN sale_items si ON p.id = si.product_id
                            LEFT JOIN sales s ON si.sale_id = s.id
                            WHERE DATE(s.sale_date) BETWEEN ? AND ?
                            GROUP BY p.id 
                            ORDER BY profit DESC 
                            LIMIT 20");
    $stmt->execute([$start_date, $end_date]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $totalProfit = array_sum(array_column($products, 'profit'));
    
    sendResponse([
        'products' => $products,
        'total_profit' => $totalProfit
    ]);
    break;
            
        default:
            sendResponse(['error' => 'Invalid action: ' . $action]);
    }
} catch(Exception $e) {
    sendResponse(['error' => $e->getMessage()]);
}

?>