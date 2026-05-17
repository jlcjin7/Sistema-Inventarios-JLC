<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Crear Permisos
        $permissions = [
            // Equipos
            ['nombre' => 'equipos.view', 'descripcion' => 'Ver lista y detalles de equipos'],
            ['nombre' => 'equipos.create', 'descripcion' => 'Registrar nuevos equipos'],
            ['nombre' => 'equipos.edit', 'descripcion' => 'Editar información de equipos'],
            ['nombre' => 'equipos.delete', 'descripcion' => 'Eliminar equipos del sistema'],
            
            // Mantenimientos
            ['nombre' => 'mantenimientos.view', 'descripcion' => 'Ver lista de mantenimientos'],
            ['nombre' => 'mantenimientos.create', 'descripcion' => 'Programar mantenimientos'],
            ['nombre' => 'mantenimientos.edit', 'descripcion' => 'Actualizar y finalizar mantenimientos'],
            ['nombre' => 'mantenimientos.delete', 'descripcion' => 'Eliminar registros de mantenimiento'],
            
            // Administración
            ['nombre' => 'users.manage', 'descripcion' => 'Gestionar usuarios y roles'],
            ['nombre' => 'reports.view', 'descripcion' => 'Ver y generar reportes'],
        ];

        foreach ($permissions as $p) {
            Permission::updateOrCreate(['nombre' => $p['nombre']], $p);
        }

        // 2. Crear Roles y asignar permisos
        
        // Administrador: Todos los permisos
        $adminRole = Role::updateOrCreate(['nombre' => 'Administrador'], [
            'descripcion' => 'Acceso total al sistema'
        ]);
        $adminRole->permissions()->sync(Permission::all());

        // Asegurar que el usuario administrador tenga este rol
        $adminUser = \App\Models\User::where('username', 'jlcalle')->first();
        if ($adminUser) {
            $adminUser->roles()->sync([$adminRole->id]);
        }

        // Técnico: Ver equipos y gestionar mantenimientos
        $tecnicoRole = Role::updateOrCreate(['nombre' => 'Técnico'], [
            'descripcion' => 'Responsable de servicios técnicos'
        ]);
        $tecnicoRole->permissions()->sync(
            Permission::whereIn('nombre', [
                'equipos.view',
                'mantenimientos.view',
                'mantenimientos.create',
                'mantenimientos.edit'
            ])->get()
        );

        // Operador: Solo ver equipos y programar servicios
        $operadorRole = Role::updateOrCreate(['nombre' => 'Operador'], [
            'descripcion' => 'Personal de laboratorio'
        ]);
        $operadorRole->permissions()->sync(
            Permission::whereIn('nombre', [
                'equipos.view',
                'mantenimientos.view',
                'mantenimientos.create'
            ])->get()
        );
    }
}
