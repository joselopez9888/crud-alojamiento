-- Creación de base de datos (ajusta nombre si deseas)
CREATE DATABASE mi_app_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mi_app_db;

-- Tabla usuarios
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    tipo ENUM('usuario','admin') DEFAULT 'usuario'
);

-- Tabla alojamientos
CREATE TABLE alojamientos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    imagen VARCHAR(255),
    precio DECIMAL(10,2) DEFAULT 0
);

-- Relación usuario-alojamientos
CREATE TABLE usuario_alojamientos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    alojamiento_id INT NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (alojamiento_id) REFERENCES alojamientos(id) ON DELETE CASCADE
);

-- Ejemplo: insertar un user admin
INSERT INTO usuarios (nombre, email, password, tipo)
VALUES ('Administrador', 'admin@dominio.com', 
        -- "admin123" como ejemplo de contraseña.
        -- Genera su hash y pon aquí el valor real.
        '$2y$10\$abcdefghijklmnopqrstuvwx1234567890abcdefghijkl', 'admin');

-- Ejemplo: insertar alojamientos de muestra
INSERT INTO alojamientos (nombre, descripcion, imagen, precio) VALUES
('Casita en la playa', 'Una linda casita cerca del mar.', 'playa.jpg', 50.00),
('Cabaña en montaña', 'Rodeada de naturaleza.', 'montana.jpg', 75.00);
