<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LabInventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Estados de Equipos
        DB::table('estados')->insertOrIgnore([
            ['id' => 1, 'nombre' => 'Excelente', 'color' => '#10b981', 'descripcion' => 'Equipo nuevo o en perfectas condiciones'],
            ['id' => 2, 'nombre' => 'Bueno', 'color' => '#3b82f6', 'descripcion' => 'Equipo con uso normal pero funcional'],
            ['id' => 3, 'nombre' => 'Regular', 'color' => '#f59e0b', 'descripcion' => 'Equipo requiere atención o tiene detalles estéticos'],
            ['id' => 4, 'nombre' => 'Mantenimiento', 'color' => '#ef4444', 'descripcion' => 'Equipo fuera de servicio por reparación'],
            ['id' => 5, 'nombre' => 'De Baja', 'color' => '#6b7280', 'descripcion' => 'Equipo obsoleto o irreparable'],
        ]);

        // Roles
        DB::table('roles')->insertOrIgnore([
            ['id' => 1, 'nombre' => 'Super Admin', 'descripcion' => 'Acceso total al sistema'],
            ['id' => 2, 'nombre' => 'Administrador', 'descripcion' => 'Gestión de inventario y reportes'],
            ['id' => 3, 'nombre' => 'Técnico', 'descripcion' => 'Gestión de mantenimientos'],
            ['id' => 4, 'nombre' => 'Consulta', 'descripcion' => 'Solo lectura de inventario'],
        ]);

        // Permisos
        DB::table('permisos')->insertOrIgnore([
            ['id' => 1, 'nombre' => 'users.manage', 'descripcion' => 'Crear, editar y eliminar usuarios'],
            ['id' => 2, 'nombre' => 'equipos.manage', 'descripcion' => 'CRUD completo de equipos'],
            ['id' => 3, 'nombre' => 'mant.manage', 'descripcion' => 'Gestionar mantenimientos'],
            ['id' => 4, 'nombre' => 'reports.view', 'descripcion' => 'Ver y exportar reportes'],
        ]);

        // Categorías Iniciales
        DB::table('categorias')->insertOrIgnore([
            ['id' => 1, 'nombre' => 'Laptops', 'descripcion' => 'Equipos portátiles'],
            ['id' => 2, 'nombre' => 'Desktops', 'descripcion' => 'Computadoras de escritorio'],
            ['id' => 3, 'nombre' => 'Monitores', 'descripcion' => 'Pantallas y monitores'],
            ['id' => 4, 'nombre' => 'Periféricos', 'descripcion' => 'Teclados, mouse, etc.'],
            ['id' => 5, 'nombre' => 'Redes', 'descripcion' => 'Routers, switches y cableado'],
        ]);

        // Marcas
        DB::table('marcas')->insertOrIgnore([
            ['id' => 1, 'nombre' => 'Dell', 'descripcion' => 'Dell Inc.'],
            ['id' => 2, 'nombre' => 'HP', 'descripcion' => 'Hewlett-Packard'],
            ['id' => 3, 'nombre' => 'Apple', 'descripcion' => 'Apple Inc.'],
            ['id' => 4, 'nombre' => 'Lenovo', 'descripcion' => 'Lenovo Group'],
            ['id' => 5, 'nombre' => 'Logitech', 'descripcion' => 'Logitech International'],
        ]);

        // Modelos
        DB::table('modelos')->insertOrIgnore([
            ['id' => 1, 'marca_id' => 1, 'nombre' => 'Latitude 5420', 'descripcion' => 'Laptop empresarial'],
            ['id' => 2, 'marca_id' => 1, 'nombre' => 'OptiPlex 7090', 'descripcion' => 'Desktop compacto'],
            ['id' => 3, 'marca_id' => 2, 'nombre' => 'ProBook 450 G8', 'descripcion' => 'Laptop HP'],
            ['id' => 4, 'marca_id' => 3, 'nombre' => 'MacBook Pro M1', 'descripcion' => 'Laptop Apple'],
            ['id' => 5, 'marca_id' => 5, 'nombre' => 'G502 Hero', 'descripcion' => 'Mouse Gaming'],
        ]);

        // Ubicaciones
        DB::table('ubicaciones')->insertOrIgnore([
            ['id' => 1, 'nombre' => 'Laboratorio A', 'edificio' => 'Edificio Central', 'laboratorio' => 'Lab-101'],
            ['id' => 2, 'nombre' => 'Laboratorio B', 'edificio' => 'Edificio Central', 'laboratorio' => 'Lab-102'],
            ['id' => 3, 'nombre' => 'Soporte Técnico', 'edificio' => 'Anexo', 'laboratorio' => 'ST-01'],
            ['id' => 4, 'nombre' => 'Almacén General', 'edificio' => 'Bodega', 'laboratorio' => 'ALM-01'],
        ]);
    }
}
