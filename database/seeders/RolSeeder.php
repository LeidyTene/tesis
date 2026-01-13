<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Verificar y crear roles si no existen
        $roles = [
            [
                'id_rol' => 1,
                'nombre' => 'Administrador',
                'descripcion' => 'Usuario con acceso completo al sistema'
            ],
            [
                'id_rol' => 2,
                'nombre' => 'Tecnico',
                'descripcion' => 'Usuario técnico con permisos de gestión'
            ],
            [
                'id_rol' => 3,
                'nombre' => 'Observador',
                'descripcion' => 'Usuario con permisos de solo lectura'
            ],
        ];

        foreach ($roles as $rol) {
            $exists = DB::table('roles')->where('id_rol', $rol['id_rol'])->exists();
            if (!$exists) {
                DB::table('roles')->insert($rol);
            } else {
                // Actualizar si existe
                DB::table('roles')
                    ->where('id_rol', $rol['id_rol'])
                    ->update([
                        'nombre' => $rol['nombre'],
                        'descripcion' => $rol['descripcion']
                    ]);
            }
        }
    }
}


