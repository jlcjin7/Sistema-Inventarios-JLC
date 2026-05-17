-- =============================================================================
-- BASE DE DATOS: LabInventory
-- ARQUITECTO: DB Senior (Claude)
-- FECHA: 2026-05-14
-- MOTOR: MySQL 8.0+ | ENGINE: InnoDB
-- CHARSET: utf8mb4 | COLLATION: utf8mb4_unicode_ci
-- =============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 1. CREACIÓN DE LA BASE DE DATOS
CREATE DATABASE IF NOT EXISTS inventario CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE inventario;

-- =============================================================================
-- TABLAS BASE (EXISTENTES EN LARAVEL)
-- =============================================================================

-- Tabla de Usuarios
CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `remember_token` VARCHAR(100) DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`),
    INDEX `idx_users_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabla de usuarios del sistema';

-- Tabla de Tokens de Reset de Password
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
    `email` VARCHAR(255) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Sesiones
CREATE TABLE IF NOT EXISTS `sessions` (
    `id` VARCHAR(255) NOT NULL,
    `user_id` BIGINT UNSIGNED DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `user_agent` TEXT DEFAULT NULL,
    `payload` LONGTEXT NOT NULL,
    `last_activity` INT NOT NULL,
    PRIMARY KEY (`id`),
    KEY `sessions_user_id_index` (`user_id`),
    KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =============================================================================
-- MÓDULO ADMINISTRACIÓN (Roles y Permisos)
-- =============================================================================

CREATE TABLE IF NOT EXISTS `roles` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(50) NOT NULL,
    `descripcion` TEXT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `roles_nombre_unique` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `permisos` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(100) NOT NULL,
    `descripcion` TEXT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `permisos_nombre_unique` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla Pivote: Usuarios y Roles
CREATE TABLE IF NOT EXISTS `role_user` (
    `user_id` BIGINT UNSIGNED NOT NULL,
    `role_id` BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (`user_id`, `role_id`),
    CONSTRAINT `fk_role_user_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_role_user_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla Pivote: Roles y Permisos
CREATE TABLE IF NOT EXISTS `permission_role` (
    `permission_id` BIGINT UNSIGNED NOT NULL,
    `role_id` BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (`permission_id`, `role_id`),
    CONSTRAINT `fk_permission_role_perm` FOREIGN KEY (`permission_id`) REFERENCES `permisos` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_permission_role_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =============================================================================
-- MÓDULO INVENTARIO
-- =============================================================================

CREATE TABLE IF NOT EXISTS `categorias` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(100) NOT NULL,
    `descripcion` TEXT NULL,
    `estado` BOOLEAN DEFAULT TRUE,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_categorias_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `marcas` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(100) NOT NULL,
    `descripcion` TEXT NULL,
    `estado` BOOLEAN DEFAULT TRUE,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_marcas_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `modelos` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `marca_id` BIGINT UNSIGNED NOT NULL,
    `nombre` VARCHAR(100) NOT NULL,
    `descripcion` TEXT NULL,
    `estado` BOOLEAN DEFAULT TRUE,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_modelos_marca` FOREIGN KEY (`marca_id`) REFERENCES `marcas` (`id`) ON DELETE CASCADE,
    INDEX `idx_modelos_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ubicaciones` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(100) NOT NULL,
    `edificio` VARCHAR(100) NULL,
    `laboratorio` VARCHAR(100) NULL,
    `descripcion` TEXT NULL,
    `estado` BOOLEAN DEFAULT TRUE,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_ubicaciones_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `estados` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(50) NOT NULL,
    `color` VARCHAR(20) DEFAULT '#000000',
    `descripcion` TEXT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `equipos` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `categoria_id` BIGINT UNSIGNED NOT NULL,
    `marca_id` BIGINT UNSIGNED NOT NULL,
    `modelo_id` BIGINT UNSIGNED NOT NULL,
    `ubicacion_id` BIGINT UNSIGNED NOT NULL,
    `estado_id` BIGINT UNSIGNED NOT NULL,
    `usuario_responsable_id` BIGINT UNSIGNED NULL,
    `codigo_interno` VARCHAR(50) NOT NULL,
    `serial` VARCHAR(100) NOT NULL,
    `nombre` VARCHAR(150) NOT NULL,
    `descripcion` TEXT NULL,
    `fecha_compra` DATE NULL,
    `fecha_garantia` DATE NULL,
    `costo` DECIMAL(12, 2) DEFAULT 0.00,
    `proveedor` VARCHAR(150) NULL,
    `observaciones` TEXT NULL,
    `imagen` VARCHAR(255) NULL,
    `activo` BOOLEAN DEFAULT TRUE,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `equipos_codigo_unique` (`codigo_interno`),
    UNIQUE KEY `equipos_serial_unique` (`serial`),
    CONSTRAINT `fk_equipos_cat` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
    CONSTRAINT `fk_equipos_marca` FOREIGN KEY (`marca_id`) REFERENCES `marcas` (`id`),
    CONSTRAINT `fk_equipos_modelo` FOREIGN KEY (`modelo_id`) REFERENCES `modelos` (`id`),
    CONSTRAINT `fk_equipos_ubic` FOREIGN KEY (`ubicacion_id`) REFERENCES `ubicaciones` (`id`),
    CONSTRAINT `fk_equipos_est` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`),
    CONSTRAINT `fk_equipos_user` FOREIGN KEY (`usuario_responsable_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
    INDEX `idx_equipos_nombre` (`nombre`),
    INDEX `idx_equipos_serial` (`serial`),
    INDEX `idx_equipos_codigo` (`codigo_interno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =============================================================================
-- MÓDULO MANTENIMIENTO
-- =============================================================================

CREATE TABLE IF NOT EXISTS `mantenimientos` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `equipo_id` BIGINT UNSIGNED NOT NULL,
    `tecnico_id` BIGINT UNSIGNED NOT NULL,
    `tipo_mantenimiento` ENUM('Preventivo', 'Correctivo', 'Predictivo') NOT NULL,
    `fecha_programada` DATETIME NOT NULL,
    `fecha_realizada` DATETIME NULL,
    `costo` DECIMAL(12, 2) DEFAULT 0.00,
    `descripcion_problema` TEXT NULL,
    `solucion` TEXT NULL,
    `observaciones` TEXT NULL,
    `estado` ENUM('Pendiente', 'En Proceso', 'Completado', 'Cancelado') DEFAULT 'Pendiente',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_mant_equipo` FOREIGN KEY (`equipo_id`) REFERENCES `equipos` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_mant_user` FOREIGN KEY (`tecnico_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `historial_mantenimientos` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `mantenimiento_id` BIGINT UNSIGNED NOT NULL,
    `usuario_id` BIGINT UNSIGNED NOT NULL,
    `accion` VARCHAR(100) NOT NULL,
    `descripcion` TEXT NULL,
    `fecha` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_hist_mant` FOREIGN KEY (`mantenimiento_id`) REFERENCES `mantenimientos` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_hist_user` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =============================================================================
-- MÓDULO REPORTES
-- =============================================================================

CREATE TABLE IF NOT EXISTS `reportes` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `usuario_id` BIGINT UNSIGNED NOT NULL,
    `nombre` VARCHAR(150) NOT NULL,
    `tipo_reporte` VARCHAR(100) NOT NULL,
    `filtros_json` JSON NULL,
    `fecha_generacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_rep_user` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `exportaciones` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reporte_id` BIGINT UNSIGNED NOT NULL,
    `usuario_id` BIGINT UNSIGNED NOT NULL,
    `formato` ENUM('PDF', 'Excel', 'CSV') NOT NULL,
    `archivo` VARCHAR(255) NOT NULL,
    `fecha_exportacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_exp_rep` FOREIGN KEY (`reporte_id`) REFERENCES `reportes` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_exp_user` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =============================================================================
-- INSERT DE DATOS INICIALES
-- =============================================================================

-- Estados de Equipos
INSERT IGNORE INTO `estados` (`id`, `nombre`, `color`, `descripcion`) VALUES
(1, 'Excelente', '#10b981', 'Equipo nuevo o en perfectas condiciones'),
(2, 'Bueno', '#3b82f6', 'Equipo con uso normal pero funcional'),
(3, 'Regular', '#f59e0b', 'Equipo requiere atención o tiene detalles estéticos'),
(4, 'Mantenimiento', '#ef4444', 'Equipo fuera de servicio por reparación'),
(5, 'De Baja', '#6b7280', 'Equipo obsoleto o irreparable');

-- Roles
INSERT IGNORE INTO `roles` (`id`, `nombre`, `descripcion`) VALUES
(1, 'Super Admin', 'Acceso total al sistema'),
(2, 'Administrador', 'Gestión de inventario y reportes'),
(3, 'Técnico', 'Gestión de mantenimientos'),
(4, 'Consulta', 'Solo lectura de inventario');

-- Permisos
INSERT IGNORE INTO `permisos` (`id`, `nombre`, `descripcion`) VALUES
(1, 'users.manage', 'Crear, editar y eliminar usuarios'),
(2, 'equipos.manage', 'CRUD completo de equipos'),
(3, 'mant.manage', 'Gestionar mantenimientos'),
(4, 'reports.view', 'Ver y exportar reportes');

-- Categorías Iniciales
INSERT IGNORE INTO `categorias` (`id`, `nombre`, `descripcion`) VALUES
(1, 'Laptops', 'Equipos portátiles'),
(2, 'Desktops', 'Computadoras de escritorio'),
(3, 'Monitores', 'Pantallas y monitores'),
(4, 'Periféricos', 'Teclados, mouse, etc.'),
(5, 'Redes', 'Routers, switches y cableado');

SET FOREIGN_KEY_CHECKS = 1;
