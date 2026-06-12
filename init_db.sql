-- Crear base de datos y tabla para Patitas Felices
CREATE DATABASE IF NOT EXISTS patitas_felices CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE patitas_felices;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  telefono VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
