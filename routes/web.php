<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\TramitesController;
use App\Http\Controllers\ProcesosController;
use App\Http\Controllers\ClientesController;
use App\Http\Controllers\ReportesController;
use App\Http\Controllers\DashboardController;
use App\Models\Tramite;

// Rutas públicas
Route::get('/', function () {
    if (\Illuminate\Support\Facades\Auth::check()) {
        return redirect()->route('home');
    }
    return redirect()->route('login');
});

// Rutas de autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas
Route::middleware('auth')->group(function () {
    // Home
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/inicio', [HomeController::class, 'index'])->name('inicio');
    Route::get('/reporte', [HomeController::class, 'reporte'])->name('procesos.reporte');
    
    // Observador
    Route::get('/observador', [HomeController::class, 'observador'])->name('observador');

    // Dashboard
    Route::get('/procesos/dashboard', [DashboardController::class, 'index'])->name('procesos.dashboard');

    // Búsqueda pública para todos los usuarios autenticados (incluye Observador)
    Route::get('/busqueda', [ProcesosController::class, 'busqueda'])->name('procesos.busqueda');
    Route::get('/tramites/{id}/requisitos', [TramitesController::class, 'getRequisitos'])->name('tramites.requisitos');
    Route::put('/tramites/{id}/requisitos', [TramitesController::class, 'updateRequisitos'])->name('tramites.updateRequisitos');
    Route::put('/tramites/{id}/estado', [TramitesController::class, 'updateEstado'])->name('tramites.updateEstado');

    // Reportes
    Route::get('/reportes/descargar/{formato}', [ReportesController::class, 'descargar'])->name('reportes.descargar');

    // Trámites y procesos que modifican datos (solo Administrador y Técnico)
    Route::middleware('role:1,2')->group(function () {
        // Trámites
        Route::post('/tramites', [TramitesController::class, 'store'])->name('tramites.store');
        Route::delete('/tramites/{id}', [TramitesController::class, 'destroy'])->name('tramites.destroy');

        // Clientes
        Route::post('/clientes', [ClientesController::class, 'store'])->name('clientes.store');
        Route::get('/clientes/search', [ClientesController::class, 'search'])->name('clientes.search');

        // Procesos (creación/edición)
        Route::get('/nueva', [ProcesosController::class, 'nueva'])->name('procesos.nueva');
        Route::get('/renovacion', [ProcesosController::class, 'renovacion'])->name('procesos.renovacion');
        Route::get('/transferencia', [ProcesosController::class, 'transferencia'])->name('procesos.transferencia');
        Route::get('/carga', [ProcesosController::class, 'carga'])->name('procesos.carga');

        // Importación de trámites (nuevo controlador dedicado)
        Route::get('/procesos/importar', [\App\Http\Controllers\ImportarTramitesController::class, 'showImportForm'])->name('procesos.importar');
        Route::post('/procesos/importar-excel', [\App\Http\Controllers\ImportarTramitesController::class, 'importarExcel'])->name('procesos.importar.excel');
    });

    // Admin routes (solo rol 1)
    Route::prefix('admin')->name('admin.')->middleware('role:1')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/usuarios', [UsuariosController::class, 'index'])->name('usuarios');
        Route::post('/usuarios', [UsuariosController::class, 'store'])->name('usuarios.store');
        Route::put('/usuarios/{id}', [UsuariosController::class, 'update'])->name('usuarios.update');
        Route::post('/usuarios/{id}', [UsuariosController::class, 'update'])->name('usuarios.update.post');
        Route::delete('/usuarios/{id}', [UsuariosController::class, 'destroy'])->name('usuarios.destroy');
    });

    Route::get('/prueba', function () {
        return 'Funciona!';
    });
});

// Nueva ruta para la API
Route::get('/api/autorizaciones', function () {
    $codigo = request('codigo');
    $tramite = Tramite::where('codigo', $codigo)->first();
    if ($tramite) {
        return response()->json(['success' => true, 'categoria' => $tramite->categoria]);
    }
    return response()->json(['success' => false]);
});
