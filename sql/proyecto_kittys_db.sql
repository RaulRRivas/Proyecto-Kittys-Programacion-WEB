-- ============================================================================
-- Script de Base de Datos para Proyecto Kittys (MySQL / MariaDB en XAMPP)
-- Base de datos: proyecto_kittys_db
-- Compatible con phpMyAdmin y MySQL 8 / MariaDB 10.4+
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `proyecto_kittys_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `proyecto_kittys_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `detalle_pagos`;
DROP TABLE IF EXISTS `pagos`;
DROP TABLE IF EXISTS `registros`;
DROP TABLE IF EXISTS `productos_cuotas`;
SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- 1. Tabla: productos_cuotas
-- Almacena las cuotas de inscripcion (jugador/coach) y productos oficiales,
-- controlando su precio, cupo/stock disponible y ventas realizadas.
-- ----------------------------------------------------------------------------
CREATE TABLE `productos_cuotas` (
  `id_producto` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(120) NOT NULL,
  `tipo_perfil` VARCHAR(40) NOT NULL COMMENT 'participante, ponente o producto',
  `precio` DECIMAL(10,2) NOT NULL,
  `cupo_disponible` INT NOT NULL DEFAULT 30,
  `ventas_realizadas` INT NOT NULL DEFAULT 0,
  `descripcion` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id_producto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Tabla: registros
-- Almacena las inscripciones capturadas desde registro.php para participantes
-- (jugadores) y ponentes (coaches/instructores).
-- ----------------------------------------------------------------------------
CREATE TABLE `registros` (
  `id_registro` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(120) NOT NULL,
  `correo` VARCHAR(120) NOT NULL,
  `rol` VARCHAR(30) NOT NULL COMMENT 'participante o ponente',
  `institucion` VARCHAR(150) DEFAULT NULL,
  `asistencia` VARCHAR(30) DEFAULT NULL,
  `titulo_ponencia` VARCHAR(180) DEFAULT NULL,
  `area_tematica` VARCHAR(100) DEFAULT NULL,
  `resumen` TEXT DEFAULT NULL,
  `fecha_registro` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_registro`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Tabla: pagos
-- Encabezado de cada orden cobrada en pagos.php mediante PayPal Checkout.
-- ----------------------------------------------------------------------------
CREATE TABLE `pagos` (
  `id_pago` INT NOT NULL AUTO_INCREMENT,
  `folio` VARCHAR(40) NOT NULL,
  `order_id` VARCHAR(80) DEFAULT NULL,
  `id_producto` INT NOT NULL,
  `nombre_cliente` VARCHAR(120) NOT NULL,
  `correo_paypal` VARCHAR(120) DEFAULT NULL,
  `rol_cliente` VARCHAR(30) NOT NULL,
  `cantidad_unidades` INT NOT NULL DEFAULT 1,
  `monto` DECIMAL(10,2) NOT NULL,
  `metodo_pago` VARCHAR(80) NOT NULL DEFAULT 'PayPal',
  `fecha_pago` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pago`),
  UNIQUE KEY `uk_pagos_folio` (`folio`),
  KEY `idx_pagos_producto` (`id_producto`),
  CONSTRAINT `fk_pagos_producto` FOREIGN KEY (`id_producto`)
    REFERENCES `productos_cuotas` (`id_producto`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Tabla: detalle_pagos
-- Desglose por articulo de cada compra realizada desde el carrito multi-producto.
-- ----------------------------------------------------------------------------
CREATE TABLE `detalle_pagos` (
  `id_detalle` INT NOT NULL AUTO_INCREMENT,
  `id_pago` INT NOT NULL,
  `id_producto` INT NOT NULL,
  `nombre_producto` VARCHAR(120) NOT NULL,
  `cantidad` INT NOT NULL DEFAULT 1,
  `precio_unitario` DECIMAL(10,2) NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id_detalle`),
  KEY `idx_detalle_pago` (`id_pago`),
  KEY `idx_detalle_producto` (`id_producto`),
  CONSTRAINT `fk_detalle_pago` FOREIGN KEY (`id_pago`)
    REFERENCES `pagos` (`id_pago`)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_detalle_producto` FOREIGN KEY (`id_producto`)
    REFERENCES `productos_cuotas` (`id_producto`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Datos iniciales (Semilla)
-- ----------------------------------------------------------------------------
INSERT INTO `productos_cuotas` (`id_producto`, `nombre`, `tipo_perfil`, `precio`, `cupo_disponible`, `ventas_realizadas`, `descripcion`) VALUES
(1, 'Pase Jugador - Temporada y Clinicas', 'participante', 850.00, 40, 12, 'Clinicas en cancha, partidos de fogueo y credencial oficial.'),
(2, 'Acreditacion Coach / Ponente', 'ponente', 450.00, 15, 4, 'Espacio para clinica tecnica, sala tactica y constancia.'),
(3, 'Jersey Oficial Kittys Rosa/Negro', 'producto', 650.00, 25, 8, 'Jersey oficial de la academia con diseno rosa y negro.');

INSERT INTO `registros` (`nombre`, `correo`, `rol`, `institucion`, `asistencia`, `titulo_ponencia`, `area_tematica`, `resumen`) VALUES
('Sofia Martinez', 'sofia@ejemplo.com', 'participante', 'Academia Kittys', 'Presencial', NULL, NULL, NULL),
('Coach Laura Mendez', 'laura@ejemplo.com', 'ponente', NULL, NULL, 'Defensa de campo y cobertura', 'Defensa', 'Posicionamiento, lectura de remate y cobertura ofensiva para jugadores y equipos.');
