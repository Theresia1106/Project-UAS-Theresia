CREATE DATABASE polling;
USE polling;

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255)
);

INSERT INTO admin(username,password)
VALUES(
'admin',
MD5('admin123')
);

CREATE TABLE opsi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_opsi VARCHAR(100) NOT NULL,
    jumlah_suara INT DEFAULT 0
);