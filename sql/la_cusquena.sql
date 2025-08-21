
-- la_cusquena.sql
-- Database: la_cusquena
-- NOTE: Use utf8mb4 and InnoDB for FK support. Create DB first:
-- CREATE DATABASE la_cusquena CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE la_cusquena;

SET NAMES utf8mb4;
SET time_zone = "+00:00";

-- Users & Roles
CREATE TABLE IF NOT EXISTS roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE -- 'admin', 'secretaria'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

-- Audit log
CREATE TABLE IF NOT EXISTS audit_log (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  action VARCHAR(255) NOT NULL,
  details TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(user_id),
  FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- Lubricentro
CREATE TABLE IF NOT EXISTS productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  descripcion VARCHAR(255),
  sku VARCHAR(100),
  precio_compra DECIMAL(10,2) DEFAULT 0,
  precio_venta DECIMAL(10,2) DEFAULT 0,
  stock INT DEFAULT 0,
  activo TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS compras (
  id INT AUTO_INCREMENT PRIMARY KEY,
  producto_id INT NOT NULL,
  cantidad INT NOT NULL,
  precio_unit DECIMAL(10,2) NOT NULL,
  fecha DATE NOT NULL,
  usuario_id INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (producto_id) REFERENCES productos(id),
  FOREIGN KEY (usuario_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ventas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  producto_id INT NOT NULL,
  cantidad INT NOT NULL,
  precio_unit DECIMAL(10,2) NOT NULL,
  fecha DATE NOT NULL,
  usuario_id INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (producto_id) REFERENCES productos(id),
  FOREIGN KEY (usuario_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- Gastos generales
CREATE TABLE IF NOT EXISTS gastos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  concepto VARCHAR(150) NOT NULL,
  monto DECIMAL(10,2) NOT NULL,
  fecha DATE NOT NULL,
  observacion VARCHAR(255),
  usuario_id INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- Trabajadores y turnos
CREATE TABLE IF NOT EXISTS trabajadores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  cargo VARCHAR(120),
  turno ENUM('mañana','tarde','noche','ninguno') DEFAULT 'ninguno',
  activo TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Cotizaciones diarias (si pagó o no)
CREATE TABLE IF NOT EXISTS cotizaciones (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  trabajador_id INT NOT NULL,
  fecha DATE NOT NULL,
  pago TINYINT(1) DEFAULT 0,
  monto DECIMAL(10,2) DEFAULT 0, -- opcional
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uk_trabajador_fecha (trabajador_id, fecha),
  FOREIGN KEY (trabajador_id) REFERENCES trabajadores(id)
) ENGINE=InnoDB;

-- Préstamos a trabajadores
CREATE TABLE IF NOT EXISTS prestamos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  trabajador_id INT NOT NULL,
  monto DECIMAL(10,2) NOT NULL,
  interes_porcentaje DECIMAL(5,2) NOT NULL, -- e.g., 5.00 => 5%
  cuotas INT NOT NULL,
  fecha_inicio DATE NOT NULL,
  estado ENUM('activo','finalizado','mora') DEFAULT 'activo',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (trabajador_id) REFERENCES trabajadores(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pagos_prestamos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  prestamo_id INT NOT NULL,
  nro_cuota INT NOT NULL,
  fecha_programada DATE NOT NULL,
  fecha_pago DATE,
  monto_capital DECIMAL(10,2) NOT NULL,
  monto_interes DECIMAL(10,2) NOT NULL,
  pagado TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uk_prestamo_cuota (prestamo_id, nro_cuota),
  FOREIGN KEY (prestamo_id) REFERENCES prestamos(id)
) ENGINE=InnoDB;

-- Recaudos (puestos, cancha) en única tabla tipificada
CREATE TABLE IF NOT EXISTS recaudaciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tipo ENUM('puesto','cancha') NOT NULL,
  cliente VARCHAR(150) NOT NULL,
  fecha DATE NOT NULL,
  monto DECIMAL(10,2) NOT NULL,
  pagado TINYINT(1) DEFAULT 0,
  observacion VARCHAR(255),
  usuario_id INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- Vistas/materialized (opcional) para balances: no creamos vista para mantenerlo simple.

-- Seed minimal roles and admin user (password: admin123, change after install)
INSERT IGNORE INTO roles (id, name) VALUES (1, 'admin'), (2, 'secretaria');
-- password hash for 'admin123' using PHP password_hash default (bcrypt) precomputed here:
-- $2y$10$YxFqkLhP0b6BzYqk2c1mNeZNtV1YV0J4G4Z3h2m4E2rQvT8Xo9m3C  (dummy; we'll compute in installer)
