CREATE DATABASE IF NOT EXISTS grandvista_events CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE grandvista_events;

CREATE TABLE IF NOT EXISTS admin (
 admin_id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL
);
CREATE TABLE IF NOT EXISTS services (
 service_id INT AUTO_INCREMENT PRIMARY KEY,
 service_name VARCHAR(100) NOT NULL,
 description TEXT,
 image VARCHAR(255),
 price DECIMAL(10,2) NULL
);
CREATE TABLE IF NOT EXISTS wedding_planner (
 wedding_id INT AUTO_INCREMENT PRIMARY KEY,
 package_name VARCHAR(100) NOT NULL,
 description TEXT,
 venue_details VARCHAR(255),
 price DECIMAL(10,2) NOT NULL DEFAULT 0,
 image VARCHAR(255)
);
CREATE TABLE IF NOT EXISTS gallery (
 gallery_id INT AUTO_INCREMENT PRIMARY KEY,
 image_title VARCHAR(100) NOT NULL,
 image_path VARCHAR(255) NOT NULL,
 category VARCHAR(50),
 description TEXT
);
CREATE TABLE IF NOT EXISTS about_us (
 about_id INT AUTO_INCREMENT PRIMARY KEY,
 company_name VARCHAR(150) NOT NULL,
 tagline VARCHAR(255),
 description TEXT,
 mission TEXT,
 vision TEXT,
 image VARCHAR(255)
);
CREATE TABLE IF NOT EXISTS contact_enquiry (
 enquiry_id INT AUTO_INCREMENT PRIMARY KEY,
 customer_name VARCHAR(100) NOT NULL,
 email VARCHAR(100) NOT NULL,
 phone VARCHAR(15),
 event_type VARCHAR(100),
 event_date DATE NULL,
 message TEXT,
 enquiry_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 status VARCHAR(30) NOT NULL DEFAULT 'Pending'
);
CREATE TABLE IF NOT EXISTS site_settings (
 setting_key VARCHAR(60) PRIMARY KEY,
 setting_value TEXT
);

-- Starter admin account: username admin, password password
-- The password is hashed. Change it after first login.
INSERT IGNORE INTO admin(username,password) VALUES
('admin','$2y$12$qLdUIso1P24GGTfST7MDI.oJKt5L/ym5NtqAPDAMtD2qQEaUjJmTW');

INSERT IGNORE INTO services(service_id,service_name,description,image,price) VALUES
(1,'Birthday Celebrations','Beautifully planned birthday parties with themes, décor, entertainment and catering coordination.','https://images.unsplash.com/photo-1530103862676-de8c9de?auto=format&fit=crop&w=900&q=80',15000),
(2,'Corporate Events','Professional event planning for conferences, launches, team events and business gatherings.','https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=900&q=80',35000),
(3,'Engagements & Anniversaries','Intimate and elegant celebrations thoughtfully arranged around your story.','https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=900&q=80',20000);

INSERT IGNORE INTO wedding_planner(wedding_id,package_name,description,venue_details,price,image) VALUES
(1,'Intimate Elegance','A warm, beautifully styled celebration for close family and friends.','Venue consultation included',75000,'https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=900&q=80'),
(2,'Classic Celebration','A complete planning experience with décor, vendor coordination and event-day management.','Venue selection assistance',150000,'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=900&q=80'),
(3,'Grand Royal Wedding','A premium wedding planning package for a memorable, detailed celebration.','Premium venue planning',300000,'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=900&q=80');

INSERT IGNORE INTO gallery(gallery_id,image_title,image_path,category,description) VALUES
(1,'Wedding Moments','https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=900&q=80','Wedding','Elegant wedding décor and celebration.'),
(2,'A Night to Remember','https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=900&q=80','Corporate','Lights, music and unforgettable moments.'),
(3,'Beautiful Details','https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=900&q=80','Wedding','Thoughtfully styled event details.'),
(4,'Birthday Joy','https://images.unsplash.com/photo-1530103862676-de8c9de?auto=format&fit=crop&w=900&q=80','Birthday','A colourful birthday celebration.');

INSERT IGNORE INTO about_us(about_id,company_name,tagline,description,mission,vision,image) VALUES
(1,'GrandVista Events','Crafting Unforgettable Celebrations','GrandVista Events helps turn special occasions into well-planned, meaningful memories. From weddings and birthdays to corporate gatherings, we bring ideas, people and details together.','To make event planning simple, personal and reliable for every customer.','To be a trusted event-planning partner known for thoughtful design and smooth execution.','https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1000&q=80');

INSERT IGNORE INTO site_settings(setting_key,setting_value) VALUES
('contact_email','hello@grandvista.example'),('contact_phone','+91 98765 43210');
