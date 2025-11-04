CREATE DATABASE patundshmeria;
USE patundshmeria;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user',
  email VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS properties (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  city VARCHAR(100),
  price DECIMAL(12,2),
  type ENUM('Qira','Shitje') DEFAULT 'Shitje',
  category VARCHAR(100) DEFAULT 'Banese',
  beds INT DEFAULT 0,
  baths INT DEFAULT 0,
  size INT DEFAULT 0,
  lat DECIMAL(10,8),
  lng DECIMAL(11,8),
  image VARCHAR(255),
  approved TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS favorites (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  property_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY user_prop (user_id, property_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255),
  email VARCHAR(255),
  message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- default admin (plaintext for school project)
INSERT INTO users (username, password, role, email) VALUES ('rina','1234','admin','rina@example.com');

-- sample properties (approved)
INSERT INTO properties (user_id,title,description,city,price,type,category,beds,baths,size,lat,lng,image,approved) VALUES
(NULL,'Apartament 2+1 modern','Apartament i mobiluar, pranë qendrës.','Prishtinë',350,'Qira','Banese',2,1,80,42.6629,21.1655,'img/sample1.jpg',1),
(NULL,'Shtëpi familjare me kopsht','Shtëpi e re me kopsht të madh.','Gjilan',85000,'Shitje','Shtepi',3,2,180,42.4625,21.4671,'img/sample2.jpg',1),
(NULL,'Studio pranë universitetit','Studio praktike dhe e mobiluar.','Prishtinë',220,'Qira','Banese',1,1,36,42.6629,21.1655,'img/sample3.jpg',1);
