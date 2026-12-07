CREATE DATABASE IF NOT EXISTS vintera_db;
USE vintera_db;

-- 1. Users Table (Customers & Admin)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default Admin Account (Email: admin@vintera.com | Password: password123)
INSERT INTO users (full_name, email, password, phone, address, role) VALUES
('Vintera Admin', 'admin@vintera.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0300-1234567', 'Vintera Flagship Roastery, Karachi', 'admin');

-- 2. Coffee Categories Table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    slug VARCHAR(50) NOT NULL
);

INSERT INTO categories (name, slug) VALUES
('Hot Espresso & Classics', 'hot-classics'),
('Iced Coffees & Cold Brew', 'iced-cold-brew'),
('Signature Frappes', 'frappes'),
('Roasted Beans & Gear', 'beans-gear');

-- 3. Products Table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    is_featured TINYINT(1) DEFAULT 0,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Pre-loaded Coffee Menu (High-res reliable Unsplash visuals)
INSERT INTO products (category_id, name, description, price, image_url, is_featured) VALUES
(1, 'Vintera Signature Espresso', 'Double shot of our house-roasted Arabica blend with a rich velvety crema.', 450.00, 'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?w=600&q=80', 1),
(1, 'Spanish Cortado', 'Equal parts rich espresso and warm velvety micro-foamed condensed milk.', 580.00, 'https://images.unsplash.com/photo-1534778101976-62847782c213?w=600&q=80', 1),
(1, 'Caramel Macchiato', 'Steamed milk stained with bold espresso, vanilla syrup, and buttery caramel drizzle.', 650.00, 'https://images.unsplash.com/photo-1485808191679-5f86510681a2?w=600&q=80', 0),
(1, 'Classic Cappuccino', 'Deep espresso topped with airy, thick steamed milk foam and cocoa dusting.', 550.00, 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=600&q=80', 0),
(1, 'Vanilla Flat White', 'A smooth double espresso finished with silky steamed milk and a touch of vanilla.', 620.00, 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=600&q=80', 0),
(1, 'Cafe Mocha', 'Rich espresso and dark chocolate blended with steamed milk and a light cocoa finish.', 690.00, 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=600&q=80', 0),
(2, 'Iced Spanish Latte', 'Chilled espresso poured over ice and sweet creamy milk. Our #1 bestseller.', 680.00, 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=600&q=80', 1),
(2, '18-Hour Kyoto Cold Brew', 'Steeped slowly in cold filtered water for 18 hours for ultra-smooth chocolate notes.', 620.00, 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=600&q=80', 0),
(2, 'Iced Americano', 'Double espresso shots over crystal clear ice and chilled spring water.', 490.00, 'https://images.unsplash.com/photo-1551030173-122aabc4489c?w=600&q=80', 0),
(2, 'Iced Caramel Latte', 'Chilled espresso and milk over ice, finished with a smooth caramel drizzle.', 690.00, 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=600&q=80', 0),
(2, 'Vanilla Sweet Cream Cold Brew', 'Slow-steeped cold brew topped with house-made vanilla sweet cream.', 720.00, 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=600&q=80', 0),
(2, 'Iced Oat Milk Latte', 'Bold espresso shaken with chilled oat milk for a creamy, dairy-free cup.', 700.00, 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=600&q=80', 0),
(3, 'Dark Mocha Frappe', 'Blended ice, rich dark Belgian chocolate, espresso roast, and whipped cream.', 750.00, 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=600&q=80', 1),
(3, 'Salted Caramel Hazelnut Frappe', 'Roasted hazelnut and sea-salt caramel blended with creamy espresso ice.', 790.00, 'https://images.unsplash.com/photo-1541167760496-1628856ab772?w=600&q=80', 0),
(3, 'Classic Coffee Frappe', 'A refreshing blend of espresso, milk, and ice topped with whipped cream.', 720.00, 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=600&q=80', 0),
(3, 'Vanilla Bean Frappe', 'Creamy vanilla bean and espresso blended with ice for a smooth coffee treat.', 740.00, 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=600&q=80', 0),
(3, 'White Chocolate Frappe', 'Espresso and white chocolate blended with milk and a soft whipped topping.', 780.00, 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=600&q=80', 0),
(3, 'Mocha Cookie Frappe', 'Chocolate espresso frappe blended with cookie pieces for a crisp finish.', 800.00, 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=600&q=80', 0),
(4, 'Vintera House Blend Beans (250g)', 'Medium-dark roasted 100% single-origin Arabica beans with nutty cocoa notes.', 1850.00, 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=600&q=80', 0),
(4, 'Ethiopian Yirgacheffe Roast (250g)', 'Light floral roast with hints of bergamot and citrus for pour-over lovers.', 2100.00, 'https://images.unsplash.com/photo-1587734195503-904fca47e0e9?w=600&q=80', 0),
(4, 'Colombian Supremo Beans (250g)', 'Balanced medium roast with caramel sweetness and a gentle citrus finish.', 1950.00, 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=600&q=80', 0),
(4, 'Brazilian Santos Beans (250g)', 'Smooth, full-bodied beans with toasted hazelnut and milk chocolate notes.', 1900.00, 'https://images.unsplash.com/photo-1587734195503-904fca47e0e9?w=600&q=80', 0),
(4, 'Matte Black French Press', 'A durable 600 ml press for brewing a rich, full-bodied cup at home.', 2800.00, 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=600&q=80', 0),
(4, 'Matte Black V60 Pour-Over Kit', 'Ceramic dripper and glass server engineered for precision manual brewing.', 3400.00, 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=600&q=80', 0);

-- 4. Orders Table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    delivery_address TEXT NOT NULL,
    order_notes VARCHAR(255),
    payment_method VARCHAR(50) DEFAULT 'Cash on Delivery',
    status ENUM('Pending', 'Brewing', 'Out for Delivery', 'Delivered', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 5. Order Items Table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);