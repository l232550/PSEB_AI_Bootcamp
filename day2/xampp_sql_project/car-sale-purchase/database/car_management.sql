-- ============================================================
-- Car Sale & Purchase Management System - Database
-- ============================================================

CREATE DATABASE IF NOT EXISTS car_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE car_management;

-- ------------------------------------------------------------
-- Table: admins
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default admin: username = admin, password = admin123
INSERT INTO admins (username, password, full_name, email) VALUES
('admin', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JuywdBm1jPuBwC2vY1Uq', 'System Administrator', 'admin@example.com');

-- ------------------------------------------------------------
-- Table: customers
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS customers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    phone VARCHAR(30) NOT NULL,
    address TEXT DEFAULT NULL,
    city VARCHAR(80) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_customers_name (name),
    INDEX idx_customers_phone (phone)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table: cars
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS cars (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    brand VARCHAR(80) NOT NULL,
    model VARCHAR(80) NOT NULL,
    registration_number VARCHAR(40) NOT NULL UNIQUE,
    year SMALLINT UNSIGNED NOT NULL,
    mileage INT UNSIGNED DEFAULT 0,
    fuel_type ENUM('Petrol','Diesel','Electric','Hybrid','CNG') NOT NULL DEFAULT 'Petrol',
    transmission ENUM('Manual','Automatic') NOT NULL DEFAULT 'Manual',
    color VARCHAR(40) DEFAULT NULL,
    condition_type ENUM('New','Used') NOT NULL DEFAULT 'Used',
    price DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    description TEXT DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    status ENUM('available','sold') NOT NULL DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_cars_brand (brand),
    INDEX idx_cars_model (model),
    INDEX idx_cars_status (status),
    INDEX idx_cars_year (year),
    INDEX idx_cars_price (price),
    INDEX idx_cars_condition (condition_type)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table: purchases
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS purchases (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    car_id INT UNSIGNED NOT NULL,
    seller_name VARCHAR(100) NOT NULL,
    seller_phone VARCHAR(30) DEFAULT NULL,
    seller_address TEXT DEFAULT NULL,
    purchase_price DECIMAL(12,2) NOT NULL,
    purchase_date DATE NOT NULL,
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_purchases_car FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE,
    INDEX idx_purchases_date (purchase_date),
    INDEX idx_purchases_car (car_id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table: sales
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS sales (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    car_id INT UNSIGNED NOT NULL,
    customer_id INT UNSIGNED NOT NULL,
    selling_price DECIMAL(12,2) NOT NULL,
    sale_date DATE NOT NULL,
    payment_status ENUM('paid','pending','partial') NOT NULL DEFAULT 'pending',
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_sales_car FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE,
    CONSTRAINT fk_sales_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    INDEX idx_sales_date (sale_date),
    INDEX idx_sales_car (car_id),
    INDEX idx_sales_customer (customer_id),
    INDEX idx_sales_payment (payment_status)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table: settings
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(80) NOT NULL UNIQUE,
    setting_value TEXT DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO settings (setting_key, setting_value) VALUES
('dealership_name', 'AutoMax Motors'),
('dealership_address', '123 Main Street, Cityville'),
('dealership_phone', '+1 555-0100'),
('dealership_email', 'info@automax.com'),
('currency_symbol', '$');

-- ------------------------------------------------------------
-- Sample data: customers
-- ------------------------------------------------------------
INSERT INTO customers (name, email, phone, address, city) VALUES
('John Smith', 'john.smith@example.com', '+1 555-1001', '45 Oak Avenue', 'Springfield'),
('Sarah Johnson', 'sarah.j@example.com', '+1 555-1002', '78 Pine Road', 'Riverton'),
('Michael Brown', 'michael.b@example.com', '+1 555-1003', '12 Maple Lane', 'Springfield'),
('Emma Davis', 'emma.d@example.com', '+1 555-1004', '90 Cedar Street', 'Lakeside'),
('David Wilson', 'david.w@example.com', '+1 555-1005', '33 Birch Drive', 'Riverton');

-- ------------------------------------------------------------
-- Sample data: cars
-- ------------------------------------------------------------
INSERT INTO cars (brand, model, registration_number, year, mileage, fuel_type, transmission, color, condition_type, price, description, status) VALUES
('Toyota', 'Camry', 'ABC-1001', 2021, 25000, 'Petrol', 'Automatic', 'White', 'Used', 22500.00, 'Well maintained sedan with full service history.', 'available'),
('Honda', 'Civic', 'ABC-1002', 2022, 18000, 'Petrol', 'Automatic', 'Silver', 'Used', 24000.00, 'One owner, low mileage, excellent condition.', 'available'),
('Ford', 'Mustang', 'ABC-1003', 2020, 32000, 'Petrol', 'Manual', 'Red', 'Used', 35000.00, 'Sporty muscle car, garage kept.', 'sold'),
('Tesla', 'Model 3', 'ABC-1004', 2023, 5000, 'Electric', 'Automatic', 'Black', 'New', 42000.00, 'Brand new electric sedan with autopilot.', 'available'),
('BMW', 'X5', 'ABC-1005', 2019, 45000, 'Diesel', 'Automatic', 'Blue', 'Used', 38000.00, 'Luxury SUV, panoramic roof, leather seats.', 'sold'),
('Hyundai', 'Elantra', 'ABC-1006', 2022, 12000, 'Petrol', 'Automatic', 'Gray', 'Used', 19500.00, 'Economical and reliable compact sedan.', 'available'),
('Chevrolet', 'Malibu', 'ABC-1007', 2020, 38000, 'Petrol', 'Automatic', 'White', 'Used', 17500.00, 'Comfortable family sedan.', 'available'),
('Nissan', 'Altima', 'ABC-1008', 2021, 22000, 'Petrol', 'Automatic', 'Silver', 'Used', 21000.00, 'Great fuel economy, clean interior.', 'sold');

-- ------------------------------------------------------------
-- Sample data: purchases
-- ------------------------------------------------------------
INSERT INTO purchases (car_id, seller_name, seller_phone, seller_address, purchase_price, purchase_date, notes) VALUES
(1, 'Robert Miller', '+1 555-2001', '10 First Street, Springfield', 19000.00, '2024-01-10', 'Purchased from private seller.'),
(2, 'Linda Garcia', '+1 555-2002', '22 Second Avenue, Riverton', 20500.00, '2024-02-05', 'Dealer trade-in.'),
(3, 'James Anderson', '+1 555-2003', '5 Third Road, Lakeside', 29000.00, '2023-11-20', 'Private seller, motivated to sell.'),
(4, 'AutoDirect Dealer', '+1 555-2004', '400 Dealer Blvd, Cityville', 39000.00, '2024-03-01', 'New vehicle from dealer.'),
(5, 'Patricia Martinez', '+1 555-2005', '18 Fourth Lane, Springfield', 31000.00, '2023-12-15', 'Trade-in from customer.');

-- ------------------------------------------------------------
-- Sample data: sales
-- ------------------------------------------------------------
INSERT INTO sales (car_id, customer_id, selling_price, sale_date, payment_status, notes) VALUES
(3, 1, 36500.00, '2024-02-15', 'paid', 'Sold to John Smith.'),
(5, 2, 40500.00, '2024-01-25', 'paid', 'Sold to Sarah Johnson.'),
(8, 3, 22500.00, '2024-03-10', 'partial', 'Sold to Michael Brown, partial payment received.');