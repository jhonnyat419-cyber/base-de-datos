-- Script SQL para crear la base de datos CRUD_Admin y la tabla administradores
CREATE DATABASE IF NOT EXISTS CRUD_Admin;
USE CRUD_Admin;

CREATE TABLE IF NOT EXISTS administradores (
    primer_nombre VARCHAR(50) NOT NULL,
    segundo_nombre VARCHAR(50),
    primer_apellido VARCHAR(50) NOT NULL,
    segundo_apellido VARCHAR(50),
    cedula VARCHAR(20) PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Administrador precargado (contraseña en texto plano como pide el taller)
INSERT INTO administradores (primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, cedula, email, password)
VALUES ('Admin', '', 'Principal', '', '1001', 'admin@admin.com', '12345678')
ON DUPLICATE KEY UPDATE email=email;
