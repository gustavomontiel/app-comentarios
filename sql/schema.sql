-- ============================================================================
-- DDL: Esquema relacional para App de Comentarios
-- Stack: MySQL 8+ / Laragon
-- Especificación: specs/001-publicar-comentarios (requirements.md y design.md)
-- Decisión ADR: D-02 (Dos tablas físicas independientes para garantizar 1 nivel)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `app_comentarios`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `app_comentarios`;

-- ----------------------------------------------------------------------------
-- Tabla: comentarios (comentarios principales)
-- Reglas: RN-001 (longitud 3-500), RN-003 (autor VARCHAR 100), RN-004 (orden desc)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `comentarios` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `autor` VARCHAR(100) NOT NULL,
  `contenido` VARCHAR(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fechaCreacion` DATETIME(6) NOT NULL,
  INDEX `idx_comentarios_orden` (`fechaCreacion` DESC, `id` DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabla: respuestas (respuestas anidadas a comentarios)
-- Reglas: RN-005 (orden asc), RN-006 (máximo 1 nivel de profundidad garantizado por FK)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `respuestas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `comentarioId` INT NOT NULL,
  `autor` VARCHAR(100) NOT NULL,
  `contenido` VARCHAR(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fechaCreacion` DATETIME(6) NOT NULL,
  CONSTRAINT `fk_respuestas_comentario`
    FOREIGN KEY (`comentarioId`)
    REFERENCES `comentarios` (`id`)
    ON DELETE CASCADE,
  INDEX `idx_respuestas_orden` (`fechaCreacion` ASC, `id` ASC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
