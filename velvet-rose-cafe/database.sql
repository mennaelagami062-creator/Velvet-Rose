-- ===== Velvet Rose Café database =====
-- Local (XAMPP): uncomment the next two lines first.
-- CREATE DATABASE IF NOT EXISTS velvet_rose_cafe CHARACTER SET utf8mb4;
-- USE velvet_rose_cafe;
-- Free hosting (InfinityFree etc.): open phpMyAdmin, select your database, then import this file as is.

CREATE TABLE IF NOT EXISTS menu_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category VARCHAR(30) NOT NULL,
  name VARCHAR(100) NOT NULL,
  description VARCHAR(255) NOT NULL,
  price DECIMAL(8,2) NOT NULL
);

CREATE TABLE IF NOT EXISTS reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL,
  phone VARCHAR(20),
  guests INT NOT NULL,
  res_date DATE NOT NULL,
  res_time TIME NOT NULL,
  notes VARCHAR(200),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO menu_items (category, name, description, price) VALUES
('coffee','Espresso','A strong double shot of our house blend',45),
('coffee','Cappuccino','Espresso with thick, silky milk foam',65),
('coffee','Rose latte','Espresso, steamed milk and rose syrup',85),
('coffee','Spanish latte','Sweet and creamy with condensed milk',80),
('coffee','Hot chocolate','Belgian chocolate topped with pink marshmallows',75),
('cold','Iced latte','Espresso and cold milk over ice',70),
('cold','Strawberry iced matcha','Matcha poured over fresh strawberry milk',95),
('cold','Pink lemonade','Fresh lemons, raspberries and mint',60),
('cold','Berry smoothie','Strawberry, raspberry, banana and yogurt',90),
('desserts','Cherry velvet cake','Red velvet layers with cream cheese and cherries',110),
('desserts','Pink glazed donut','Fluffy donut with raspberry glaze',45),
('desserts','Lotus cheesecake','Creamy cheesecake on a Lotus biscuit base',105),
('desserts','Chocolate fondant','Warm cake with a melting centre and ice cream',115),
('breakfast','Butter croissant','Baked every morning, flaky and golden',40),
('breakfast','Avocado toast','Sourdough, avocado, feta and chili flakes',120),
('breakfast','Pancake stack','Three pancakes with berries and maple syrup',100),
('breakfast','Cheese omelette','Three eggs, cheddar and toast',85);
