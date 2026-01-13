<?php
// debug_render.php - render the home view as admin (id 2)
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

// Bootstrap the application
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Use facades
Illuminate\Support\Facades\Auth::loginUsingId(2);

// Build data like HomeController@index
$tramites = Illuminate\Support\Facades\DB::table('tramites')
    ->join('tipos_tramite', 'tramites.id_tipo', '=', 'tipos_tramite.id_tipo')
    ->join('estados_tramite', 'tramites.id_estado', '=', 'estados_tramite.id_estado')
    ->leftJoin('usuarios', 'tramites.id_usuario', '=', 'usuarios.id_usuario')
    ->select('tramites.*', 'tipos_tramite.nombre as tipo_nombre', 'estados_tramite.nombre as estado_nombre', 'usuarios.nombre as usuario_nombre')
    ->orderBy('tramites.id_tramite', 'desc')
    ->limit(10)
    ->get();
$tipos = Illuminate\Support\Facades\DB::table('tipos_tramite')->get();

$view = view('home', compact('tramites','tipos'));

echo $view->render();
