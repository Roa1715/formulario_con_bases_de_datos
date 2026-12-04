-- Crea la base de datos y la tabla que usa formulario/guardar.php
CREATE DATABASE IF NOT EXISTS formulario_encuentranos_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE formulario_encuentranos_db;

CREATE TABLE IF NOT EXISTS contactos (
  id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre_completo    VARCHAR(100) NOT NULL,
  numero_celular     VARCHAR(20)  NOT NULL,
  correo_electronico VARCHAR(150) NOT NULL,
  creado_en          TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Usuario con permisos mínimos (cambia la contraseña por una propia):
-- CREATE USER 'formulario_app'@'localhost' IDENTIFIED BY 'UNA_CONTRASENA_FUERTE';
-- GRANT INSERT ON formulario_encuentranos_db.contactos TO 'formulario_app'@'localhost';
