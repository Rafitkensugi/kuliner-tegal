CREATE DATABASE db_tegal;
USE db_tegal;

CREATE TABLE users (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  password VARCHAR(255)
);
CREATE TABLE makanan (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100),
  gambar VARCHAR(255)
);
INSERT INTO users VALUES (1, 'admin', MD5('admin'));