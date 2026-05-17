<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear el usuario administrador
        $user = User::updateOrCreate(
            ['username' => 'jlcalle'],
            [
                'name' => 'JL Calle',
                'email' => 'jlcalle@labinventory.com',
                'password' => Hash::make('Luna1234'),
            ]
        );

        // Asignar el rol de Super Admin (ID 1 según nuestro LabInventorySeeder)
        DB::table('role_user')->updateOrInsert(
            ['user_id' => $user->id, 'role_id' => 1]
        );
    }
}
