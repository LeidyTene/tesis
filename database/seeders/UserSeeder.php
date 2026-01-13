<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Verificar si el usuario admin ya existe
        $admin = User::where('usuario', 'admin')->first();
        if (!$admin) {
            User::create([
                'usuario' => 'admin',
                'password_hash' => Hash::make('admin123'),
                'nombre' => 'Administrador',
                'id_rol' => 1,
                'activo' => true,
                'fecha_creacion' => now(),
            ]);
        } else {
            // Actualizar si existe pero no tiene rol correcto
            if ($admin->id_rol != 1) {
                $admin->update(['id_rol' => 1]);
            }
        }

        // Verificar si el usuario leidy ya existe
        $leidy = User::where('usuario', 'leidy')->first();
        if (!$leidy) {
            User::create([
                'usuario' => 'leidy',
                'password_hash' => Hash::make('leidy'),
                'nombre' => 'Leidy',
                'id_rol' => 2,
                'activo' => true,
                'fecha_creacion' => now(),
            ]);
        } else {
            // Actualizar si existe pero no tiene rol correcto
            if ($leidy->id_rol != 2) {
                $leidy->update(['id_rol' => 2]);
            }
        }

        // Verificar si el usuario observador ya existe
        $observador = User::where('usuario', 'observador')->first();
        if (!$observador) {
            User::create([
                'usuario' => 'observador',
                'password_hash' => Hash::make('observador'),
                'nombre' => 'Usuario Observador',
                'id_rol' => 3,
                'activo' => true,
                'fecha_creacion' => now(),
            ]);
        } else {
            // Actualizar si existe pero no tiene rol correcto
            if ($observador->id_rol != 3) {
                $observador->update(['id_rol' => 3]);
            }
        }
    }
}

