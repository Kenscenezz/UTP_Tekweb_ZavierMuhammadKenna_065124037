CREATE DATABASE IF NOT EXISTS db_sprintx_store;

USE db_sprintx_store;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price INT NOT NULL,
    stock INT NOT NULL,
    image VARCHAR(100) NOT NULL,
    description TEXT NOT NULL
);

INSERT INTO products (name, category, price, stock, image, description) VALUES
('SprintX Velocity Pro', 'Road Running', 899000, 15, 'shoe-1.jpg', 'Sepatu lari ringan dengan desain modern untuk aktivitas running harian dan latihan jarak menengah.'),
('SprintX Batik Motion', 'Lifestyle Running', 1099000, 10, 'shoe-2.jpg', 'Sepatu lari dengan sentuhan motif batik modern yang memadukan budaya Indonesia dan gaya sport global.'),
('SprintX Seoul Runner', 'Korean Style', 999000, 12, 'shoe-3.jpg', 'Sepatu bergaya Korean streetwear dengan warna clean dan desain minimalis yang cocok untuk olahraga maupun daily outfit.'),
('SprintX Aero Flex', 'Performance', 1299000, 8, 'shoe-4.jpg', 'Sepatu performa tinggi dengan bantalan empuk, grip kuat, dan desain aerodinamis untuk pelari aktif.');