CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(50),
 mobile VARCHAR(11) UNIQUE,
 password VARCHAR(255),
 balance INT DEFAULT 0
);

CREATE TABLE transactions (
 id INT AUTO_INCREMENT PRIMARY KEY,
 sender INT,
 receiver INT,
 amount INT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
