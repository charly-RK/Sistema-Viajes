-- Database Schema: Agencia de Viajes (Sistema-Viajes)
-- Target Database: MySQL 8+ / MariaDB 10+

CREATE DATABASE IF NOT EXISTS `agencia` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `agencia`;

-- Table: destinos
CREATE TABLE IF NOT EXISTS `destinos` (
  `id_destino` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_destino` varchar(255) NOT NULL,
  `foto_destino` longblob DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `resenas` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_destino`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(50) NOT NULL,
  `rol` enum('admin','usuario','visitante') DEFAULT 'usuario',
  `fotoU` longblob DEFAULT NULL,
  `contra` varchar(255) NOT NULL,
  `nombre` varchar(50) DEFAULT '',
  `apellido` varchar(50) DEFAULT '',
  `correo` varchar(100) NOT NULL,
  `cedula` varchar(100) DEFAULT '',
  `telefono` varchar(10) DEFAULT NULL,
  `direccion` varchar(100) DEFAULT '',
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `idx_usuario_unique` (`usuario`),
  UNIQUE KEY `idx_correo_unique` (`correo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: paquetes
CREATE TABLE IF NOT EXISTS `paquetes` (
  `id_paquete` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_paquete` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `id_destino` int(11) NOT NULL,
  `cantidad_personas_max` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_paquete`),
  KEY `idx_paquete_destino` (`id_destino`),
  CONSTRAINT `fk_paquetes_destino` FOREIGN KEY (`id_destino`) REFERENCES `destinos` (`id_destino`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: reservas
CREATE TABLE IF NOT EXISTS `reservas` (
  `id_reserva` int(11) NOT NULL AUTO_INCREMENT,
  `fecha_reserva` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `id_user` int(11) NOT NULL,
  `id_paquete` int(11) NOT NULL,
  `cantidad_personas` int(11) NOT NULL,
  PRIMARY KEY (`id_reserva`),
  KEY `idx_reservas_user` (`id_user`),
  KEY `idx_reservas_paquete` (`id_paquete`),
  CONSTRAINT `fk_reservas_user` FOREIGN KEY (`id_user`) REFERENCES `usuarios` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reservas_paquete` FOREIGN KEY (`id_paquete`) REFERENCES `paquetes` (`id_paquete`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
