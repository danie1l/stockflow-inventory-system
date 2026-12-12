# StockFlow — Inventory Management System

StockFlow is a PHP and MySQL inventory management application built to demonstrate practical full-stack development.

## Features
- Secure session-based admin login and password hashing
- Product catalogue with unique SKUs
- Add and edit product details
- Stock purchases, sales and quantity adjustments
- Prevents sales that exceed available stock
- Low-stock alerts based on reorder levels
- Dashboard with product count, stock units and inventory cost value
- Search and stock-level filtering
- Stock movement history
- Responsive interface

## Requirements
- PHP 8.0+
- MySQL 5.7+ or MariaDB
- Apache (XAMPP is an easy local option)

## Local setup
1. Install and open XAMPP. Start **Apache** and **MySQL**.
2. Copy the `stockflow-inventory-system` folder into `C:\xampp\htdocs\`.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `setup.sql` using the Import tab. This creates the `stockflow` database, tables and demo records.
5. If your MySQL username or password differs from the defaults, update `config/database.php`.
6. Visit `http://localhost/stockflow-inventory-system/login.php`.

## Demo login
- Email: `admin@stockflow.local`
- Password: `password`

Change the demo password and configure a production database before deploying this application publicly. The included credentials and sample data are for local demonstration only.
