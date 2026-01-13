<?php

namespace App\Http\Controllers;

use App\Models\Tramite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProcesosController extends Controller
{
    public function nueva()
    {
        // Generar ID del trámite automáticamente
        $year = date('Y');
        // Buscar id_tipo para "Autorización Nueva"
        $tipoTramite = DB::table('tipos_tramite')
            ->where('nombre', 'LIKE', '%Autorización Nueva%')
            ->orWhere('nombre', 'LIKE', '%Nueva%')
            ->first();
        
        $id_tipo = $tipoTramite ? $tipoTramite->id_tipo : 1;
        
        $count = DB::table('tramite')
            ->where('id_tipo_tramite', $id_tipo)
            ->whereYear('fecha_solicitud', $year)
            ->count();
        $next_num = $count + 1;
        $tramite_id = $next_num . "/" . $year . "/AL/AU";
        
        return view('procesos.nueva', compact('tramite_id'));
    }

    public function renovacion()
    {
        // Generar ID del trámite automáticamente para renovación
        $year = date('Y');
        // Buscar id_tipo para "Renovación"
        $tipoTramite = DB::table('tipos_tramite')
            ->where('nombre', 'LIKE', '%Renovación%')
            ->orWhere('nombre', 'LIKE', '%Renovacion%')
            ->first();
        
        $id_tipo = $tipoTramite ? $tipoTramite->id_tipo : 2;
        
        $count = DB::table('tramite')
            ->where('id_tipo_tramite', $id_tipo)
            ->whereYear('fecha_solicitud', $year)
            ->count();
        $next_num = $count + 1;
        $tramite_id = $next_num . "/" . $year . "/AL/RN";
        
        return view('procesos.renovacion', compact('tramite_id'));
    }

    public function transferencia()
    {
        // Generar ID del trámite automáticamente para transferencia
        $year = date('Y');
        // Buscar id_tipo para "Transferencia"
        $tipoTramite = DB::table('tipos_tramite')
            ->where('nombre', 'LIKE', '%Transferencia%')
            ->first();
        
        $id_tipo = $tipoTramite ? $tipoTramite->id_tipo : 3;
        
        $count = DB::table('tramite')
            ->where('id_tipo_tramite', $id_tipo)
            ->whereYear('fecha_solicitud', $year)
            ->count();
        $next_num = $count + 1;
        $tramite_id = $next_num . "/" . $year . "/AL/T";
        
        return view('procesos.transferencia', compact('tramite_id'));
    }

    public function busqueda(Request $request)
    {
        $searchId = trim($request->get('id', ''));
        $nombre = trim($request->get('nombre', ''));
        $tipo = $request->get('tipo', '');

        // Obtener lista de tipos para el select
        $tipos = DB::table('tipos_tramite')->orderBy('nombre')->get();

        // Construir consulta base
        $query = DB::table('tramite')
            ->join('tipos_tramite', 'tramite.id_tipo_tramite', '=', 'tipos_tramite.id_tipo')
            ->join('estados_tramite', 'tramite.id_estado', '=', 'estados_tramite.id_estado')
            ->join('clientes', 'tramite.id_cliente', '=', 'clientes.id_cliente')
            ->leftJoin('usuario', 'tramite.id_usuario_registro', '=', 'usuario.id_usuario')
            ->select('tramite.*', 'tipos_tramite.nombre as tipo_nombre', 'estados_tramite.nombre as estado_nombre', 'usuario.usuario as usuario_nombre', 'clientes.nombre_completo as cliente_nombre');

        // Filtrar por ID o código
        if (!empty($searchId)) {
            $query->where(function($q) use ($searchId) {
                $q->where('tramite.codigo', 'LIKE', '%' . $searchId . '%')
                  ->orWhere('tramite.id_tramite', $searchId);
            });
        }

        // Filtrar por nombre de solicitante o cliente
        if (!empty($nombre)) {
            $query->where(function($q) use ($nombre) {
                $q->where('clientes.nombre_completo', 'LIKE', '%' . $nombre . '%')
                  ->orWhere('usuario.usuario', 'LIKE', '%' . $nombre . '%');
            });
        }

        // Filtrar por tipo (puede ser id o nombre)
        if (!empty($tipo)) {
            $query->where(function($q) use ($tipo) {
                if (is_numeric($tipo)) {
                    $q->where('tramite.id_tipo_tramite', $tipo);
                } else {
                    $q->where('tipos_tramite.nombre', 'LIKE', '%' . $tipo . '%');
                }
            });
        }

        $results = $query->orderBy('tramite.id_tramite', 'desc')->limit(200)->get();

        return view('procesos.busqueda', compact('results', 'searchId', 'nombre', 'tipo', 'tipos'));
    }

    public function carga()
    {
        return view('procesos.carga');
    }
}

