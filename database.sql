CREATE DATABASE IF NOT EXISTS indian_farm_portal;
USE indian_farm_portal;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS orders; DROP TABLE IF EXISTS products; DROP TABLE IF EXISTS crops; DROP TABLE IF EXISTS schemes; DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), email VARCHAR(100) UNIQUE, phone_number VARCHAR(20), password VARCHAR(255), role ENUM('farmer','supplier','admin','delivery'), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE products (id INT AUTO_INCREMENT PRIMARY KEY, supplier_id INT, name VARCHAR(100), category ENUM('Seeds','Fertilizers','Tools'), description TEXT, price DECIMAL(10,2), stock INT, image_url VARCHAR(255), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (supplier_id) REFERENCES users(id) ON DELETE CASCADE);
CREATE TABLE orders (id INT AUTO_INCREMENT PRIMARY KEY, farmer_id INT, product_id INT, delivery_boy_id INT NULL, quantity INT, total_price DECIMAL(10,2), status VARCHAR(50) DEFAULT 'Pending', delivery_address TEXT, payment_method VARCHAR(50) DEFAULT 'COD', order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (farmer_id) REFERENCES users(id) ON DELETE CASCADE, FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE, FOREIGN KEY (delivery_boy_id) REFERENCES users(id) ON DELETE SET NULL);
CREATE TABLE crops (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), season VARCHAR(50), suitable_states VARCHAR(255), water_requirement VARCHAR(100), fertilizer_recommendation TEXT, soil_type VARCHAR(100), average_yield VARCHAR(100), common_diseases TEXT);
CREATE TABLE schemes (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150), description TEXT, eligibility TEXT, benefits TEXT);

INSERT INTO users (name, email, phone_number, password, role) VALUES 
('Admin Secure', 'admin@farm.in', '9999999999', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'), 
('Agri Supplies Co.', 'supplier@farm.in', '9876543210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'supplier'), 
('Ramesh Kisan', 'farmer@farm.in', '9123456780', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'farmer'),
('Raju Logistics', 'delivery@farm.in', '9000000000', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'delivery');

INSERT INTO crops (name, season, suitable_states, water_requirement, fertilizer_recommendation, soil_type, average_yield, common_diseases) VALUES 
('Wheat', 'Rabi', 'Punjab, Haryana, UP, MP', '250-400 mm', 'NPK 120:60:40 kg/ha', 'Clay loam', '15 q/acre', 'Rust, Smut'), 
('Rice', 'Kharif', 'West Bengal, UP, Punjab', '900-2500 mm', 'NPK 100:50:50 kg/ha', 'Clayey', '20 q/acre', 'Blast'),
('Cotton', 'Kharif', 'Gujarat, Maharashtra', '500-700 mm', 'NPK 120:60:60 kg/ha', 'Black soil', '10 q/acre', 'Bollworm'),
('Sugarcane', 'Annual', 'UP, Maharashtra', '1500-2500 mm', 'NPK 250:100:100 kg/ha', 'Deep loamy', '35 tons/acre', 'Red Rot'),
('Groundnut', 'Kharif', 'Gujarat, Andhra Pradesh', '500-700 mm', 'NPK 20:40:40 kg/ha', 'Sandy loam', '8 q/acre', 'Tikka Disease'),
('Potato', 'Rabi', 'UP, West Bengal, Bihar', '500 mm', 'NPK 120:80:100 kg/ha', 'Sandy loam', '100 q/acre', 'Late Blight'),
('Tomato', 'Zaid', 'Andhra Pradesh, MP', '600-800 mm', 'NPK 100:50:50 kg/ha', 'Well drained loam', '120 q/acre', 'Leaf Curl'),
('Soybean', 'Kharif', 'MP, Maharashtra', '400-500 mm', 'NPK 20:60:40 kg/ha', 'Clay loam', '12 q/acre', 'Yellow Mosaic'),
('Mustard', 'Rabi', 'Rajasthan, UP, Haryana', '200-300 mm', 'NPK 60:40:40 kg/ha', 'Loamy soil', '8 q/acre', 'White Rust');

INSERT INTO schemes (name, description, eligibility, benefits) VALUES 
('PM-KISAN', 'Pradhan Mantri Kisan Samman Nidhi.', 'All landholding farmer families.', '₹6000 per year.'), 
('Fasal Bima Yojana', 'Crop insurance scheme.', 'Farmers growing notified crops.', 'Risk cover against weather hazards.');

INSERT INTO products (supplier_id, name, category, description, price, stock, image_url) VALUES 
(2, 'Premium Wheat Seeds', 'Seeds', 'High yielding rust-proof variety.', 1800.00, 500, 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/23/Wheat_grains.jpg/500px-Wheat_grains.jpg'), 
(2, 'IR64 Paddy Seeds', 'Seeds', 'Premium quality Kharif season seeds.', 2200.00, 300, 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/8d/Rice_grains_%28IRRI%29.jpg/500px-Rice_grains_%28IRRI%29.jpg'),
(2, 'Urea 46% N (Neem Coated)', 'Fertilizers', 'Slow-release Nitrogen fertilizer.', 266.00, 10, 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e0/Urea.jpg/500px-Urea.jpg'), 
(2, 'Knapsack Sprayer (16L)', 'Tools', '16 Liter manual agricultural sprayer.', 1500.00, 80, 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/83/Knapsack_sprayer.jpg/500px-Knapsack_sprayer.jpg'),
(2, 'Neem Oil Organic Pesticide', 'Fertilizers', 'Cold-pressed organic neem oil extract.', 450.00, 150, 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/ca/Neem_oil.jpg/500px-Neem_oil.jpg'),
(2, 'Tractor Cultivator', 'Tools', 'Heavy duty 9-tine cultivator for land prep.', 25000.00, 5, 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/4b/Tractor_with_cultivator.jpg/500px-Tractor_with_cultivator.jpg'),
(2, 'Drip Irrigation Starter Kit', 'Tools', 'Complete micro-irrigation set for 1 acre.', 8500.00, 20, 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/5c/Drip_irrigation_system.jpg/500px-Drip_irrigation_system.jpg'),
(2, 'Organic Compost (50kg)', 'Fertilizers', 'Enriched vermicompost for better soil health.', 350.00, 200, 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/48/Compost_Pile.jpg/500px-Compost_Pile.jpg');