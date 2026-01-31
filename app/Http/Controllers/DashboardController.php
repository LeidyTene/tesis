<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Contar total de trámites
        $totalTramites = DB::table('tramite')->count();
        
        // LAS 4 FASES - Mapeo de id_estado
        // 1 = Ingresado/Revisión, 2 = Pendiente, 3 = En proceso, 4 = Finalizado
        $tramitesEnRevision = DB::table('tramite')->where('id_estado', 1)->count();
        $tramitesPendiente = DB::table('tramite')->where('id_estado', 2)->count();
        $tramitesEnProceso = DB::table('tramite')->where('id_estado', 3)->count();
        $tramitesFinalizados = DB::table('tramite')->where('id_estado', 4)->count();
        
        // LOS 3 TIPOS - Contar por id_tipo_tramite
        $tiposLabels = ['Autorización Nueva', 'Transferencia', 'Renovación'];
        $tiposDatos = [
            DB::table('tramite')->where('id_tipo_tramite', 1)->count(), // Autorización Nueva
            DB::table('tramite')->where('id_tipo_tramite', 3)->count(), // Transferencia
            DB::table('tramite')->where('id_tipo_tramite', 2)->count()  // Renovación
        ];
        
        // CATEGORÍAS - Contar por categoría (solo Autorización Nueva)
        $categoriasLabels = ['Consumo Humano', 'Riego', 'Abrevadero', 'Obras'];
        $categoriasDatos = [
            DB::table('tramite')->where('id_tipo_tramite', 1)->where('categoria', 'Consumo Humano')->count(),
            DB::table('tramite')->where('id_tipo_tramite', 1)->where('categoria', 'Riego')->count(),
            DB::table('tramite')->where('id_tipo_tramite', 1)->where('categoria', 'Abrevadero')->count(),
            DB::table('tramite')->where('id_tipo_tramite', 1)->where('categoria', 'Obras')->count()
        ];
        
        // Últimos 10 trámites registrados
        $tramitesRecientes = DB::table('tramite')
            ->leftJoin('clientes', 'tramite.id_cliente', '=', 'clientes.id_cliente')
            ->leftJoin('tipos_tramite', 'tramite.id_tipo_tramite', '=', 'tipos_tramite.id_tipo')
            ->select(
                'tramite.id_tramite',
                'tramite.id_estado',
                'tramite.fecha_solicitud',
                'tramite.categoria',
                'tramite.id_tipo_tramite',
                'tipos_tramite.nombre as tipo',
                'clientes.nombre_completo'
            )
            ->orderBy('tramite.fecha_registro', 'desc')
            ->take(10)
            ->get();
        
        return view('procesos.dashboard', [
            'totalTramites' => $totalTramites,
            'tramitesPendiente' => $tramitesPendiente,
            'tramitesEnProceso' => $tramitesEnProceso,
            'tramitesEnRevision' => $tramitesEnRevision,
            'tramitesFinalizados' => $tramitesFinalizados,
            'tiposLabels' => $tiposLabels,
            'tiposDatos' => $tiposDatos,
            'categoriasLabels' => $categoriasLabels,
            'categoriasDatos' => $categoriasDatos,
            'tramitesRecientes' => $tramitesRecientes
        ]);
    }
}
