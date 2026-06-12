CREATE DATABASE patitas_felices;

USE patitas_felices;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    email VARCHAR(100),
    telefono VARCHAR(20),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE adopciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mascota VARCHAR(100),
    nombre VARCHAR(100),
    email VARCHAR(100),
    telefono VARCHAR(20),
    mensaje TEXT,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE donaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    email VARCHAR(100),
    monto DECIMAL(10,2),
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE voluntarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    email VARCHAR(100),
    disponibilidad VARCHAR(200),
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);