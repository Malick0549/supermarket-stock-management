# 🏪 SuperMarket Pro - Stock Management System

A comprehensive Point of Sale (POS) and Inventory Management System for supermarkets, grocery stores, and retail businesses.

## 📋 Features

### 👥 User Roles
- **Admin** - Full system access (Users, Reports, Categories, Products, Stock, Sales)
- **Cashier** - Sales processing only (POS + Dashboard)
- **Stock Manager** - Inventory management (Products + Stock In + Dashboard)

### 🚀 Core Features
- ✅ **Point of Sale (POS)** - Fast checkout with retail/wholesale pricing
- ✅ **Product Management** - Add, edit, delete products with categories
- ✅ **Stock Management** - Track inventory levels, low stock alerts
- ✅ **Sales Reports** - Daily, weekly, monthly sales with profit calculation
- ✅ **User Management** - Create and manage system users (Admin only)
- ✅ **Activity Logs** - Track all user actions for audit (Admin only)
- ✅ **Wholesale Customers** - Manage wholesale customer database
- ✅ **Dark Mode** - Eye-friendly dark theme toggle
- ✅ **Mobile Responsive** - Works perfectly on phones and tablets
- ✅ **Auto Logout** - Security feature after 30 minutes inactivity
- ✅ **Login Attempts** - Account locks after 5 failed attempts

### 💰 Pricing Features
- **Retail Price** - Regular customer pricing
- **Wholesale Price** - Bulk purchase discounts
- **Ghana Cedis (GH₵)** - Currency support

## 🛠️ Tech Stack

| Technology | Purpose |
|------------|---------|
| PHP 7.4+ | Backend logic |
| MySQL | Database |
| HTML5/CSS3 | Structure & styling |
| Tailwind CSS | Responsive UI framework |
| JavaScript | Interactive features |
| BoxIcons | Icon library |

## 📁 Project Structure


## 🗄️ Database Setup

### Run this SQL to create the database:

```sql
CREATE DATABASE supermarket_db;
USE supermarket_db;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'cashier', 'stock_manager') DEFAULT 'cashier',
    is_active TINYINT DEFAULT 1,
    login_attempts INT DEFAULT 0,
    locked_until DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    category_id INT,
    unit_price DECIMAL(10,2) NOT NULL,
    cost_price DECIMAL(10,2) NOT NULL,
    current_stock INT DEFAULT 0,
    min_stock INT DEFAULT 5,
    price_retail DECIMAL(10,2),
    price_wholesale DECIMAL(10,2),
    wholesale_min_qty INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Sales table
CREATE TABLE sales (
    id INT PRIMARY KEY AUTO_INCREMENT,
    receipt_no VARCHAR(50) UNIQUE NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) DEFAULT 'Cash',
    cashier_name VARCHAR(100),
    customer_type VARCHAR(20) DEFAULT 'retail',
    customer_id INT,
    sale_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sale items table
CREATE TABLE sale_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sale_id INT,
    product_id INT,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (sale_id) REFERENCES sales(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Stock in table
CREATE TABLE stock_in (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT,
    quantity INT NOT NULL,
    unit_cost DECIMAL(10,2) NOT NULL,
    notes TEXT,
    date_received TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Activity logs table
CREATE TABLE activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    username VARCHAR(50),
    action_type VARCHAR(50),
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Wholesale customers table
CREATE TABLE wholesale_customers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    business_name VARCHAR(100) NOT NULL,
    tin_number VARCHAR(50),
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Password resets table
CREATE TABLE password_resets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);