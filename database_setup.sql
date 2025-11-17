-- Base de datos: users
-- Tabla: system_users

-- 1. CREAR LA BASE DE DATOS
CREATE DATABASE IF NOT EXISTS users CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE users;

-- 2. CREAR LA TABLA 'system_users'
CREATE TABLE IF NOT EXISTS system_users (
    id INT(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    contrasena_hash VARCHAR(255) NOT NULL, 
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);