
CREATE DATABASE IF NOT EXISTS hall_system;
USE hall_system;

CREATE TABLE users(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(120),
email VARCHAR(120),
phone VARCHAR(20),
password VARCHAR(255),
role VARCHAR(20) DEFAULT 'user',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings(
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT,
event_name VARCHAR(200),
event_date DATE,
guests INT,
status VARCHAR(20) DEFAULT 'pending',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE facilities(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
price INT
);

INSERT INTO facilities(name,price) VALUES
('Dinner Hall',20000),
('Guest Rooms (8 AC)',8000),
('Kitchen',5000),
('Generator',3000),
('Parking',2000);
