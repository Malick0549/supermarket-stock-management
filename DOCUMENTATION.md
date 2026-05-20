# SuperMarket Pro - Technical Documentation

## System Overview

SuperMarket Pro is a web-based Point of Sale (POS) and Inventory Management System designed for supermarkets, grocery stores, and retail businesses in Ghana.

## Architecture

┌─────────────────────────────────────────────────────────┐
│ Client Browser │
│ (Desktop, Tablet, Mobile - Responsive) │
└─────────────────────────┬───────────────────────────────┘
│ HTTP/HTTPS
┌─────────────────────────▼───────────────────────────────┐
│ PHP Backend │
│ - Session Management │
│ - Authentication (Role-based) │
│ - Business Logic │
│ - API Endpoints │
└─────────────────────────┬───────────────────────────────┘
│ PDO
┌─────────────────────────▼───────────────────────────────┐
│ MySQL Database │
│ - Users, Products, Categories │
│ - Sales, Stock, Logs │
└─────────────────────────────────────────────────────────┘

text

## Database Schema

### Core Tables

| Table | Purpose |
|-------|---------|
| `users` | System user accounts and authentication |
| `categories` | Product categories |
| `products` | All inventory items |
| `sales` | Transaction records |
| `sale_items` | Individual items per sale |
| `stock_in` | Stock addition history |
| `activity_logs` | Audit trail of all actions |
| `wholesale_customers` | Wholesale customer registry |
| `password_resets` | Password reset tokens |

## API Endpoints

### Products
- `action=get_products` - Get all products
- `action=add_product` - Add new product (POST)
- `action=update_product` - Update product (POST)
- `action=delete_product` - Delete product (POST)

### Sales
- `action=process_sale` - Process a sale (POST)
- `action=get_receipt` - Get receipt by number
- `action=get_sales_report` - Get sales report by period

### Stock
- `action=update_stock` - Add stock to product (POST)
- `action=get_stock_history` - Get stock transaction history
- `action=get_low_stock` - Get low stock products

### Users (Admin only)
- `action=get_users` - Get all users
- `action=add_user` - Add new user (POST)
- `action=update_user` - Update user (POST)
- `action=delete_user` - Delete user (POST)

### Activity Logs (Admin only)
- `action=get_activity_logs` - Get activity logs

## Security Implementation

### Password Hashing
```php
// Using bcrypt (cost factor 10)
$hashed = password_hash($password, PASSWORD_DEFAULT);
$verified = password_verify($input, $hashed);