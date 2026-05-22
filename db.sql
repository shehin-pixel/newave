-- NEWAVE MySQL database schema
-- Import this file in phpMyAdmin or run:
-- mysql -u root -p < db.sql

CREATE DATABASE IF NOT EXISTS newave_store
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE newave_store;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS stripe_webhook_events;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS cart_items;
DROP TABLE IF EXISTS carts;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS product_images;
DROP TABLE IF EXISTS product_colors;
DROP TABLE IF EXISTS product_sizes;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS collections;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS footer_links;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NULL,
    phone VARCHAR(30) NULL,
    role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

INSERT INTO users (name, email, password_hash, role) VALUES
    ('admin', 'admin@gmail.com', '$2y$12$jkOluVIcSsVQntHpL5FlAOyckEPGtfuDQcQWzpuyD.bbbtbIbMeR6', 'admin');

CREATE TABLE categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    page_url VARCHAR(160) NOT NULL,
    hero_title VARCHAR(160) NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_categories_slug (slug)
) ENGINE=InnoDB;

CREATE TABLE collections (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_collections_category_slug (category_id, slug),
    CONSTRAINT fk_collections_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id BIGINT UNSIGNED NOT NULL,
    collection_id BIGINT UNSIGNED NULL,
    name VARCHAR(180) NOT NULL,
    slug VARCHAR(220) NOT NULL,
    description TEXT NULL,
    price_paise INT UNSIGNED NOT NULL,
    compare_at_price_paise INT UNSIGNED NULL,
    currency CHAR(3) NOT NULL DEFAULT 'INR',
    image_url TEXT NULL,
    source_page VARCHAR(160) NULL,
    stock_quantity INT UNSIGNED NOT NULL DEFAULT 1,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_products_slug (slug),
    KEY idx_products_category (category_id),
    KEY idx_products_collection (collection_id),
    KEY idx_products_active_price (is_active, price_paise),
    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE RESTRICT,
    CONSTRAINT fk_products_collection
        FOREIGN KEY (collection_id) REFERENCES collections(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE product_sizes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,
    size_label VARCHAR(30) NOT NULL,
    stock_quantity INT UNSIGNED NOT NULL DEFAULT 1,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    UNIQUE KEY uq_product_sizes (product_id, size_label),
    CONSTRAINT fk_product_sizes_product
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE product_colors (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,
    color_name VARCHAR(80) NOT NULL,
    hex_code CHAR(7) NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    UNIQUE KEY uq_product_colors (product_id, color_name),
    CONSTRAINT fk_product_colors_product
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE product_images (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,
    image_url TEXT NOT NULL,
    alt_text VARCHAR(220) NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_product_images_product
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE carts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    session_id VARCHAR(128) NULL,
    status ENUM('active', 'ordered', 'abandoned') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_carts_user_status (user_id, status),
    KEY idx_carts_session_status (session_id, status),
    CONSTRAINT fk_carts_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE cart_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cart_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NULL,
    product_name VARCHAR(180) NOT NULL,
    category_name VARCHAR(80) NOT NULL,
    collection_name VARCHAR(100) NULL,
    unit_price_paise INT UNSIGNED NOT NULL,
    currency CHAR(3) NOT NULL DEFAULT 'INR',
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    selected_size VARCHAR(30) NULL,
    selected_color VARCHAR(80) NULL,
    image_url TEXT NULL,
    product_url VARCHAR(160) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_cart_product_options (cart_id, product_id, selected_size, selected_color),
    CONSTRAINT fk_cart_items_cart
        FOREIGN KEY (cart_id) REFERENCES carts(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_cart_items_product
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(40) NOT NULL,
    user_id BIGINT UNSIGNED NULL,
    customer_name VARCHAR(120) NOT NULL,
    customer_email VARCHAR(190) NOT NULL,
    customer_phone VARCHAR(30) NULL,
    delivery_address_line1 VARCHAR(190) NULL,
    delivery_address_line2 VARCHAR(190) NULL,
    delivery_city VARCHAR(100) NULL,
    delivery_state VARCHAR(100) NULL,
    delivery_postal_code VARCHAR(30) NULL,
    status ENUM('pending', 'confirmed', 'paid', 'processing', 'shipped', 'delivered', 'cancelled') NOT NULL DEFAULT 'confirmed',
    payment_method ENUM('cod', 'stripe') NOT NULL,
    payment_status ENUM('pending', 'paid', 'failed', 'refunded') NOT NULL DEFAULT 'pending',
    subtotal_paise INT UNSIGNED NOT NULL DEFAULT 0,
    delivery_paise INT UNSIGNED NOT NULL DEFAULT 0,
    total_paise INT UNSIGNED NOT NULL DEFAULT 0,
    currency CHAR(3) NOT NULL DEFAULT 'INR',
    stripe_checkout_session_id VARCHAR(255) NULL,
    secret_password VARCHAR(24) NULL,
    secret_verified_at TIMESTAMP NULL,
    notes TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_orders_order_number (order_number),
    KEY idx_orders_customer_email (customer_email),
    KEY idx_orders_user_created (user_id, created_at),
    CONSTRAINT fk_orders_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE order_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NULL,
    product_name VARCHAR(180) NOT NULL,
    category_name VARCHAR(80) NOT NULL,
    collection_name VARCHAR(100) NULL,
    unit_price_paise INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    selected_size VARCHAR(30) NULL,
    selected_color VARCHAR(80) NULL,
    image_url TEXT NULL,
    product_url VARCHAR(160) NULL,
    line_total_paise INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_order_items_order (order_id),
    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_order_items_product
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE payments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id BIGINT UNSIGNED NOT NULL,
    provider ENUM('cod', 'stripe') NOT NULL,
    provider_reference VARCHAR(255) NULL,
    amount_paise INT UNSIGNED NOT NULL,
    currency CHAR(3) NOT NULL DEFAULT 'INR',
    status ENUM('pending', 'paid', 'failed', 'refunded') NOT NULL DEFAULT 'pending',
    raw_response JSON NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_payments_provider_reference (provider, provider_reference),
    CONSTRAINT fk_payments_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE stripe_webhook_events (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    stripe_event_id VARCHAR(255) NULL,
    event_type VARCHAR(120) NOT NULL,
    payload JSON NOT NULL,
    processed_at TIMESTAMP NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_stripe_event_id (stripe_event_id)
) ENGINE=InnoDB;

CREATE TABLE contact_messages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    subject VARCHAR(180) NULL,
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied', 'archived') NOT NULL DEFAULT 'new',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_contact_messages_status_created (status, created_at),
    CONSTRAINT fk_contact_messages_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE footer_links (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(80) NOT NULL,
    url VARCHAR(160) NOT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_footer_links_label (label)
) ENGINE=InnoDB;

INSERT INTO categories (name, slug, page_url, hero_title, sort_order) VALUES
    ('Shirts', 'shirts', 'shirts.php', 'Premium shirts', 10),
    ('Pants', 'pants', 'pants.php', 'Signature trousers', 20),
    ('Vintage', 'vintage', 'vintage.php', 'Heritage pieces', 30),
    ('T-Shirts', 'tshirts', 'tshirts.php', 'Luxury basics', 40),
    ('Formals', 'formals', 'formals.php', 'Elevated tailoring', 50);

INSERT INTO footer_links (label, url, sort_order) VALUES
    ('Instagram', 'instagram.php', 10),
    ('Contact', 'contact.php', 20),
    ('About', 'about.php', 30),
    ('Privacy Policy', 'privacy.php', 40),
    ('Terms', 'terms.php', 50);

INSERT INTO collections (category_id, name, slug, sort_order)
SELECT id, 'Plain', 'plain', 10 FROM categories WHERE slug = 'shirts'
UNION ALL SELECT id, 'Checks', 'checks', 20 FROM categories WHERE slug = 'shirts'
UNION ALL SELECT id, 'Printed', 'printed', 30 FROM categories WHERE slug = 'shirts'
UNION ALL SELECT id, 'Jeans', 'jeans', 10 FROM categories WHERE slug = 'pants'
UNION ALL SELECT id, 'Cargo', 'cargo', 20 FROM categories WHERE slug = 'pants'
UNION ALL SELECT id, 'Linen', 'linen', 30 FROM categories WHERE slug = 'pants'
UNION ALL SELECT id, 'Vintage Shirts', 'vintage-shirts', 10 FROM categories WHERE slug = 'vintage'
UNION ALL SELECT id, 'Denim', 'denim', 20 FROM categories WHERE slug = 'vintage'
UNION ALL SELECT id, 'Plain', 'plain', 10 FROM categories WHERE slug = 'tshirts'
UNION ALL SELECT id, 'Polo', 'polo', 20 FROM categories WHERE slug = 'tshirts'
UNION ALL SELECT id, 'Printed', 'printed', 30 FROM categories WHERE slug = 'tshirts'
UNION ALL SELECT id, 'Suits', 'suits', 10 FROM categories WHERE slug = 'formals'
UNION ALL SELECT id, 'Formal Shirts', 'formal-shirts', 20 FROM categories WHERE slug = 'formals'
UNION ALL SELECT id, 'Trousers', 'trousers', 30 FROM categories WHERE slug = 'formals';

-- Small starter catalog matching the visible homepage collections.
INSERT INTO products (
    category_id,
    collection_id,
    name,
    slug,
    description,
    price_paise,
    image_url,
    source_page,
    stock_quantity,
    is_featured
)
SELECT c.id, col.id, 'Linear Oxford Shirt', 'linear-oxford-shirt',
       'Elevated essential shirt with luxe drape.', 99900,
       'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=900&q=80',
       'shirts.php', 8, 1
FROM categories c
LEFT JOIN collections col ON col.category_id = c.id AND col.slug = 'plain'
WHERE c.slug = 'shirts'
UNION ALL
SELECT c.id, col.id, 'Acane Black Denim', 'acane-black-denim',
       'Modern black denim with a clean straight fit.', 159900,
       'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?auto=format&fit=crop&w=900&q=80',
       'pants.php', 6, 1
FROM categories c
LEFT JOIN collections col ON col.category_id = c.id AND col.slug = 'jeans'
WHERE c.slug = 'pants'
UNION ALL
SELECT c.id, col.id, 'Washed Blue Straight Jeans', 'washed-blue-straight-jeans',
       'Vintage blue denim curated for everyday styling.', 139900,
       'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=900&q=80',
       'vintage.php', 5, 1
FROM categories c
LEFT JOIN collections col ON col.category_id = c.id AND col.slug = 'denim'
WHERE c.slug = 'vintage'
UNION ALL
SELECT c.id, col.id, 'Core Heavyweight Tee', 'core-heavyweight-tee',
       'Soft heavyweight tee with a premium basic finish.', 49900,
       'assets/tshirt-model.jpg',
       'tshirts.php', 12, 1
FROM categories c
LEFT JOIN collections col ON col.category_id = c.id AND col.slug = 'plain'
WHERE c.slug = 'tshirts'
UNION ALL
SELECT c.id, col.id, 'Black Two-Piece Suit', 'black-two-piece-suit',
       'Sharp black formal suit for elevated occasions.', 499900,
       'assets/formal-suit-model.jpg',
       'formals.php', 3, 1
FROM categories c
LEFT JOIN collections col ON col.category_id = c.id AND col.slug = 'suits'
WHERE c.slug = 'formals';

INSERT INTO product_sizes (product_id, size_label, sort_order)
SELECT p.id, s.size_label, s.sort_order
FROM products p
JOIN (
    SELECT 'linear-oxford-shirt' slug, 'S' size_label, 10 sort_order UNION ALL
    SELECT 'linear-oxford-shirt', 'M', 20 UNION ALL
    SELECT 'linear-oxford-shirt', 'L', 30 UNION ALL
    SELECT 'linear-oxford-shirt', 'XL', 40 UNION ALL
    SELECT 'acane-black-denim', '28', 10 UNION ALL
    SELECT 'acane-black-denim', '30', 20 UNION ALL
    SELECT 'acane-black-denim', '32', 30 UNION ALL
    SELECT 'acane-black-denim', '34', 40 UNION ALL
    SELECT 'acane-black-denim', '36', 50 UNION ALL
    SELECT 'washed-blue-straight-jeans', '28', 10 UNION ALL
    SELECT 'washed-blue-straight-jeans', '30', 20 UNION ALL
    SELECT 'washed-blue-straight-jeans', '32', 30 UNION ALL
    SELECT 'washed-blue-straight-jeans', '34', 40 UNION ALL
    SELECT 'washed-blue-straight-jeans', '36', 50 UNION ALL
    SELECT 'core-heavyweight-tee', 'S', 10 UNION ALL
    SELECT 'core-heavyweight-tee', 'M', 20 UNION ALL
    SELECT 'core-heavyweight-tee', 'L', 30 UNION ALL
    SELECT 'core-heavyweight-tee', 'XL', 40 UNION ALL
    SELECT 'core-heavyweight-tee', 'XXL', 50 UNION ALL
    SELECT 'black-two-piece-suit', '38', 10 UNION ALL
    SELECT 'black-two-piece-suit', '40', 20 UNION ALL
    SELECT 'black-two-piece-suit', '42', 30 UNION ALL
    SELECT 'black-two-piece-suit', '44', 40
) s ON s.slug = p.slug;

INSERT INTO product_colors (product_id, color_name, sort_order)
SELECT p.id, c.color_name, 10
FROM products p
JOIN (
    SELECT 'linear-oxford-shirt' slug, 'White' color_name UNION ALL
    SELECT 'acane-black-denim', 'Black' UNION ALL
    SELECT 'washed-blue-straight-jeans', 'Vintage Blue' UNION ALL
    SELECT 'core-heavyweight-tee', 'Black' UNION ALL
    SELECT 'black-two-piece-suit', 'Black'
) c ON c.slug = p.slug;
