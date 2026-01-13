<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/app.php';

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::create([
    'usuario' => 'admin',
    'password_hash' => Hash::make('admin123'),
    'nombre' => 'leidy dayana',
    'apellidos' => 'tene caiza',
    'email' => 'leidytene202@gmail.com',
    'telefono' => '0998326089',
    'id_rol' => 1,
    'activo' => true,
]);

echo "Usuario registrado exitosamente: " . $user->usuario;
?>
