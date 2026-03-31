<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);

$DB_HOST = 'localhost';
$DB_NAME = 'alamgir_traders';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO("mysql:host=$DB_HOST;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$DB_NAME`");
} catch (PDOException $e) {
    die(json_encode(['error' => 'DB failed: ' . $e->getMessage()]));
}

$pdo->exec("CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(50) DEFAULT '',
    city VARCHAR(100) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$pdo->exec("CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    purchase_price DECIMAL(12,2) DEFAULT 0,
    selling_price DECIMAL(12,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$pdo->exec("CREATE TABLE IF NOT EXISTS dispatches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dc_number VARCHAR(50) NOT NULL,
    customer_id INT NOT NULL,
    dispatch_date DATE NOT NULL,
    status ENUM('dispatched','invoiced') DEFAULT 'dispatched',
    ari_total DECIMAL(14,2) DEFAULT 0,
    selling_total DECIMAL(14,2) DEFAULT 0,
    discount_text VARCHAR(255) DEFAULT '',
    discount_percentage DECIMAL(5,2) DEFAULT 0,
    discount_amount DECIMAL(14,2) DEFAULT 0,
    client_discount_type ENUM('percentage','fixed') DEFAULT 'percentage',
    client_discount_value DECIMAL(14,2) DEFAULT 0,
    client_discount_amount DECIMAL(14,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_dc_customer (dc_number, customer_id),
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Add client discount columns if table already exists (migration)
try {
    $pdo->exec("ALTER TABLE dispatches ADD COLUMN client_discount_type ENUM('percentage','fixed') DEFAULT 'percentage' AFTER discount_amount");
    $pdo->exec("ALTER TABLE dispatches ADD COLUMN client_discount_value DECIMAL(14,2) DEFAULT 0 AFTER client_discount_type");
    $pdo->exec("ALTER TABLE dispatches ADD COLUMN client_discount_amount DECIMAL(14,2) DEFAULT 0 AFTER client_discount_value");
} catch (PDOException $e) {
    // Columns already exist, ignore
}

// Migrate unique key from dc_number only to dc_number + customer_id
try {
    $pdo->exec("ALTER TABLE dispatches DROP INDEX uq_dc");
    $pdo->exec("ALTER TABLE dispatches ADD UNIQUE KEY uq_dc_customer (dc_number, customer_id)");
} catch (PDOException $e) {
    // Already migrated or index doesn't exist, ignore
}

$pdo->exec("CREATE TABLE IF NOT EXISTS dispatch_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dispatch_id INT NOT NULL,
    product_id INT DEFAULT NULL,
    product_name VARCHAR(255) NOT NULL,
    qty INT DEFAULT 0,
    ari_rate DECIMAL(12,2) DEFAULT 0,
    selling_rate DECIMAL(12,2) DEFAULT 0,
    FOREIGN KEY (dispatch_id) REFERENCES dispatches(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$pdo->exec("CREATE TABLE IF NOT EXISTS customer_payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    amount DECIMAL(14,2) NOT NULL,
    payment_date DATE NOT NULL,
    method VARCHAR(50) DEFAULT 'Cash',
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$pdo->exec("CREATE TABLE IF NOT EXISTS ari_payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    amount DECIMAL(14,2) NOT NULL,
    payment_date DATE NOT NULL,
    method VARCHAR(50) DEFAULT 'Cash',
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$pdo->exec("CREATE TABLE IF NOT EXISTS expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    description VARCHAR(255) NOT NULL,
    amount DECIMAL(14,2) NOT NULL,
    expense_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$pdo->exec("CREATE TABLE IF NOT EXISTS commissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    description VARCHAR(255) NOT NULL,
    amount DECIMAL(14,2) NOT NULL,
    commission_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$pdo->exec("CREATE TABLE IF NOT EXISTS customer_ledger (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    entry_date DATE NOT NULL,
    description VARCHAR(500) NOT NULL,
    dr_amount DECIMAL(14,2) DEFAULT 0,
    cr_amount DECIMAL(14,2) DEFAULT 0,
    ref_type VARCHAR(50) DEFAULT '',
    ref_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$pdo->exec("CREATE TABLE IF NOT EXISTS ari_ledger (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entry_date DATE NOT NULL,
    description VARCHAR(500) NOT NULL,
    dr_amount DECIMAL(14,2) DEFAULT 0,
    cr_amount DECIMAL(14,2) DEFAULT 0,
    ref_type VARCHAR(50) DEFAULT '',
    ref_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
