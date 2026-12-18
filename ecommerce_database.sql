-- =========================================
-- CREATE DATABASE
-- =========================================

CREATE DATABASE ecommercee_db;

USE ecommercee_db;

-- =========================================
-- USERS TABLE
-- =========================================

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('admin','customer') DEFAULT 'customer',
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- CATEGORIES TABLE
-- =========================================

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    category_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- PRODUCTS TABLE
-- =========================================

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    slug VARCHAR(255),
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    old_price DECIMAL(10,2),
    stock INT DEFAULT 0,
    sku VARCHAR(100),
    product_image VARCHAR(255),
    featured TINYINT(1) DEFAULT 0,
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (category_id)
    REFERENCES categories(id)
    ON DELETE CASCADE
);

-- =========================================
-- PRODUCT IMAGES TABLE
-- =========================================

CREATE TABLE product_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    image VARCHAR(255),

    FOREIGN KEY (product_id)
    REFERENCES products(id)
    ON DELETE CASCADE
);

-- =========================================
-- CART TABLE
-- =========================================

CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE,

    FOREIGN KEY (product_id)
    REFERENCES products(id)
    ON DELETE CASCADE
);

-- =========================================
-- ORDERS TABLE
-- =========================================

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT,

    order_number VARCHAR(100),

    fullname VARCHAR(100),
    email VARCHAR(150),
    phone VARCHAR(20),

    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    country VARCHAR(100),
    zip_code VARCHAR(20),

    subtotal DECIMAL(10,2),
    shipping_fee DECIMAL(10,2),
    discount DECIMAL(10,2),
    total_amount DECIMAL(10,2),

    payment_method VARCHAR(50),

    payment_status ENUM(
        'Pending',
        'Paid',
        'Failed'
    ) DEFAULT 'Pending',

    order_status ENUM(
        'Pending',
        'Processing',
        'Shipped',
        'Delivered',
        'Cancelled'
    ) DEFAULT 'Pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE SET NULL
);

-- =========================================
-- ORDER ITEMS TABLE
-- =========================================

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,

    order_id INT NOT NULL,
    product_id INT NOT NULL,

    quantity INT DEFAULT 1,
    price DECIMAL(10,2),

    FOREIGN KEY (order_id)
    REFERENCES orders(id)
    ON DELETE CASCADE,

    FOREIGN KEY (product_id)
    REFERENCES products(id)
    ON DELETE CASCADE
);

-- =========================================
-- PAYMENTS TABLE
-- =========================================

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,

    order_id INT,
    transaction_id VARCHAR(255),

    payment_gateway VARCHAR(50),

    amount DECIMAL(10,2),

    payment_status VARCHAR(50),

    paid_at TIMESTAMP NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (order_id)
    REFERENCES orders(id)
    ON DELETE CASCADE
);

-- =========================================
-- REVIEWS TABLE
-- =========================================

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,

    product_id INT,
    user_id INT,

    rating INT DEFAULT 5,
    review TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (product_id)
    REFERENCES products(id)
    ON DELETE CASCADE,

    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE
);

-- =========================================
-- WISHLIST TABLE
-- =========================================

CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT,
    product_id INT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE,

    FOREIGN KEY (product_id)
    REFERENCES products(id)
    ON DELETE CASCADE
);

-- =========================================
-- COUPONS TABLE
-- =========================================

CREATE TABLE coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,

    coupon_code VARCHAR(100) UNIQUE,

    discount_percent INT,

    expiry_date DATE,

    status TINYINT(1) DEFAULT 1,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- SETTINGS TABLE
-- =========================================

CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,

    site_name VARCHAR(255),
    site_email VARCHAR(255),
    phone VARCHAR(50),
    address TEXT,
    logo VARCHAR(255),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- INSERT ADMIN ACCOUNT
-- =========================================

INSERT INTO users(
    fullname,
    email,
    password,
    role
)

VALUES(
    'Administrator',
    'admin@gmail.com',
    '$2y$10$wH2eVj9B2mB5TQJ1B4S2Wey7Qn4s3o3xjY4rA4M5M4xK2W8LQ6T7K',
    'admin'
);

-- =========================================
-- INSERT SAMPLE CATEGORIES
-- =========================================

INSERT INTO categories(category_name) VALUES
('Mechanical Sewing'),
('Embroidery Machine'),
('Industrial Sewing'),
('Accessories'),
('Spare Parts');

-- =========================================
-- INSERT SAMPLE PRODUCTS
-- =========================================

INSERT INTO products(
    category_id,
    product_name,
    slug,
    description,
    price,
    old_price,
    stock,
    sku,
    product_image,
    featured
)

VALUES

(
    1,
    'Brother XM2701 Sewing Machine',
    'brother-xm2701-sewing-machine',
    'High quality sewing machine perfect for beginners.',
    199.99,
    249.99,
    20,
    'BR-XM2701',
    'machine1.jpg',
    1
),

(
    2,
    'Embroidery Machine PE770',
    'embroidery-machine-pe770',
    'Professional embroidery machine.',
    899.99,
    999.99,
    10,
    'EMB-PE770',
    'machine2.jpg',
    1
),

(
    4,
    'Sewing Accessories Kit',
    'sewing-accessories-kit',
    'Full accessories kit for sewing.',
    29.99,
    39.99,
    50,
    'KIT-001',
    'kit.jpg',
    0
);

-- =========================================
-- INSERT SETTINGS
-- =========================================

INSERT INTO settings(
    site_name,
    site_email,
    phone,
    address
)

VALUES(
    'DynamicStore',
    'info@dynamicstore.com',
    '+234 800 000 0000',
    'Lagos, Nigeria'
);
