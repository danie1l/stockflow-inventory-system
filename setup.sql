CREATE DATABASE IF NOT EXISTS stockflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE stockflow;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  sku VARCHAR(60) NOT NULL UNIQUE,
  name VARCHAR(160) NOT NULL,
  category VARCHAR(100) NOT NULL,
  cost_price DECIMAL(12,2) NOT NULL DEFAULT 0,
  selling_price DECIMAL(12,2) NOT NULL DEFAULT 0,
  quantity INT NOT NULL DEFAULT 0,
  reorder_level INT NOT NULL DEFAULT 5,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS stock_movements (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_id INT UNSIGNED NOT NULL,
  movement_type ENUM('purchase','sale','adjustment') NOT NULL,
  quantity INT NOT NULL,
  note VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_movement_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

INSERT IGNORE INTO users (name,email,password)
VALUES ('Admin','admin@stockflow.local','$2y$12$7eRD1P7Y/kJPtM4.ohliw.iSqFT6PKFirqEfy8Oetopw/.yp1spiO');

INSERT IGNORE INTO products (sku,name,category,cost_price,selling_price,quantity,reorder_level) VALUES
('SKU-1001','Wireless Mouse','Accessories',4500,6500,24,8),
('SKU-1002','USB-C Hub','Accessories',12500,18000,7,10),
('SKU-1003','Laptop Stand','Office',8500,12000,18,5),
('SKU-1004','Mechanical Keyboard','Accessories',22000,29500,3,5),
('SKU-1005','Notebook A5','Stationery',1200,2000,45,12);

INSERT INTO stock_movements (product_id,movement_type,quantity,note)
SELECT id,'adjustment',quantity,'Opening stock' FROM products
WHERE sku IN ('SKU-1001','SKU-1002','SKU-1003','SKU-1004','SKU-1005')
AND NOT EXISTS (SELECT 1 FROM stock_movements);
