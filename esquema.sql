CREATE DATABASE IF NOT EXISTS ligabetplay_db;
USE ligabetplay_db;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'registrador') DEFAULT 'registrador'
);

-- Insertar usuario de prueba (contraseña: admin123)
INSERT IGNORE INTO usuarios (username, password_hash, rol) 
VALUES ('admin_diego', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');