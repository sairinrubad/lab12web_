CREATE DATABASE IF NOT EXISTS lab10web CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab10web;

CREATE TABLE IF NOT EXISTS artikel (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(200) NOT NULL,
  isi TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL
);

-- Akun demo: username "sairin", password "312510134"
INSERT INTO users (username, nama, password_hash) VALUES
('sairin', 'Sairin bin Rubad', '$2y$10$L/Uty0qEKpJPbhVlrOoTU.8rMRM2SzEIWGmQYeq0nqdsY9SXyxtfi')
ON DUPLICATE KEY UPDATE nama = VALUES(nama);

INSERT INTO artikel (judul, isi) VALUES
('Belajar REST API', 'REST API adalah gaya perancangan API berbasis resource dan HTTP method.'),
('Mengenal JSON', 'JSON adalah format pertukaran data berbentuk teks yang ringan dan mudah dibaca.'),
('Fetch API dan AJAX', 'Fetch memungkinkan JavaScript mengambil data dari server tanpa reload halaman.');
