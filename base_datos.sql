-- Base de datos del CRUD de clientes - EstudioTes
-- Importar en phpMyAdmin o con:  mysql -u root -p < base_datos.sql

CREATE DATABASE IF NOT EXISTS estudiotes_crud
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE estudiotes_crud;

CREATE TABLE IF NOT EXISTS clientes (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nombre     VARCHAR(100) NOT NULL,
    correo     VARCHAR(120) NOT NULL UNIQUE,
    telefono   VARCHAR(20)  DEFAULT '',
    empresa    VARCHAR(100) DEFAULT '',
    creado_en  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Clientes de ejemplo
INSERT INTO clientes (nombre, correo, telefono, empresa) VALUES
    ('María López',  'maria@ejemplo.com',  '5512345678', 'Taller López'),
    ('Carlos Ruiz',  'carlos@ejemplo.com', '5598765432', 'Papelería Ruiz'),
    ('Ana Torres',   'ana@ejemplo.com',    '5511223344', '');
