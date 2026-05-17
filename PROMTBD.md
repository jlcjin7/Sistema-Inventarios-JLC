Actúa como un arquitecto de bases de datos senior especializado en MySQL y Laravel.

Necesito que generes el script SQL COMPLETO para crear la base de datos de un sistema de inventario de laboratorio llamado “LabInventory”.

REQUISITOS IMPORTANTES:
- Base de datos optimizada para MySQL 8+
- Usar ENGINE=InnoDB
- Usar utf8mb4_unicode_ci
- Crear todas las tablas con:
  - PRIMARY KEY
  - FOREIGN KEY
  - INDEX
  - UNIQUE
  - relaciones correctamente normalizadas
- NO generar tablas duplicadas
- Agregar ON DELETE CASCADE donde corresponda
- Agregar timestamps:
  - created_at
  - updated_at
- Agregar deleted_at para soft delete donde tenga sentido
- Incluir comentarios explicativos en el SQL

TABLAS EXISTENTES:
- users
- password_reset_tokens
- sessions

LAS NUEVAS TABLAS DEBEN RELACIONARSE CON users.

====================================
MÓDULO INVENTARIO
====================================

TABLA: categorias
Campos:
- id
- nombre
- descripcion
- estado

TABLA: marcas
Campos:
- id
- nombre
- descripcion
- estado

TABLA: modelos
Campos:
- id
- marca_id
- nombre
- descripcion
- estado

TABLA: ubicaciones
Campos:
- id
- nombre
- edificio
- laboratorio
- descripcion
- estado

TABLA: estados
Campos:
- id
- nombre
- color
- descripcion

TABLA: equipos
Campos:
- id
- categoria_id
- marca_id
- modelo_id
- ubicacion_id
- estado_id
- usuario_responsable_id
- codigo_interno UNIQUE
- serial UNIQUE
- nombre
- descripcion
- fecha_compra
- fecha_garantia
- costo
- proveedor
- observaciones
- imagen
- activo

RELACIONES:
- equipos pertenece a categorias
- equipos pertenece a marcas
- equipos pertenece a modelos
- equipos pertenece a ubicaciones
- equipos pertenece a estados
- equipos pertenece a users

====================================
MÓDULO MANTENIMIENTO
====================================

TABLA: mantenimientos
Campos:
- id
- equipo_id
- tecnico_id
- tipo_mantenimiento
- fecha_programada
- fecha_realizada
- costo
- descripcion_problema
- solucion
- observaciones
- estado

RELACIONES:
- mantenimiento pertenece a equipo
- mantenimiento pertenece a user (tecnico)

TABLA: historial_mantenimientos
Campos:
- id
- mantenimiento_id
- usuario_id
- accion
- descripcion
- fecha

RELACIONES:
- historial pertenece a mantenimiento
- historial pertenece a users

====================================
MÓDULO REPORTES
====================================

TABLA: reportes
Campos:
- id
- usuario_id
- nombre
- tipo_reporte
- filtros_json
- fecha_generacion

RELACIONES:
- reporte pertenece a users

TABLA: exportaciones
Campos:
- id
- reporte_id
- usuario_id
- formato
- archivo
- fecha_exportacion

RELACIONES:
- exportacion pertenece a reportes
- exportacion pertenece a users

====================================
MÓDULO ADMINISTRACIÓN
====================================

TABLA: roles
Campos:
- id
- nombre UNIQUE
- descripcion

TABLA: permisos
Campos:
- id
- nombre UNIQUE
- descripcion

TABLA PIVOTE: role_user
Campos:
- user_id
- role_id

TABLA PIVOTE: permission_role
Campos:
- permission_id
- role_id

RELACIONES:
- users pertenece a muchos roles
- roles pertenece a muchos permisos

====================================
REQUERIMIENTOS ADICIONALES
====================================

- Crear índices en:
  - serial
  - codigo_interno
  - nombres
  - foreign keys
- Usar DECIMAL para costos
- Usar BOOLEAN para estados activos
- Usar JSON para filtros_json
- Agregar restricciones UNIQUE donde corresponda
- Incluir ejemplos de INSERT iniciales:
  - estados
  - roles
  - permisos
  - categorias
- Generar el script completo desde:
  CREATE DATABASE
  USE database
  CREATE TABLE
  ALTER TABLE
  INSERT INTO

Quiero el resultado en SQL puro listo para ejecutar en MySQL Workbench o phpMyAdmin.