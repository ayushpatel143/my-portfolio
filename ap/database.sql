CREATE DATABASE IF NOT EXISTS ap_portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ap_portfolio;

CREATE TABLE IF NOT EXISTS admins (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(80) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS projects (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(150) NOT NULL,
 slug VARCHAR(180) NOT NULL UNIQUE,
 tech VARCHAR(255) DEFAULT '',
 description TEXT,
 image_url TEXT,
 project_url TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT IGNORE INTO admins(username,password) VALUES
('admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEaZ0WJ2uT7mK8qvM4W9yM4a7YyK');

INSERT IGNORE INTO projects(title,slug,tech,description,image_url,project_url) VALUES
('AP Car Rental','ap-car-rental','PHP • MySQL • Bootstrap','Responsive car rental website with admin management, bookings and car image uploads.','',''),
('NOVA News','nova-news','PHP • MySQL','Modern news platform with categories, articles and admin control.','',''),
('Cricket Box Booking','cricket-box-booking','HTML • CSS • JavaScript','Responsive sports booking interface with interactive cards.','',''),
('NOVA AI Voice Assistant','nova-ai-voice-assistant','PHP • JavaScript • MySQL','Futuristic voice assistant interface with authentication and conversational UI.','','');
