<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LeidyUsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'usuario' => 'admin',
            'password_hash' => Hash::make('admin123'),
            'nombre' => 'leidy dayana',
            'apellidos' => 'tene caiza',
            'email' => 'leidytene202@gmail.com',
            'telefono' => '0998326089',
            'id_rol' => 1,
            'activo' => true,
        ]);
    }
}
