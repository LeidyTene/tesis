<?php

namespace App\Http\Controllers;

use App\Models\Tramite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // Obtener trámites recientes y tipos de trámite
        $tramites = DB::table('tramite')
            ->join('tipos_tramite', 'tramite.id_tipo_tramite', '=', 'tipos_tramite.id_tipo')
            ->join('estados_tramite', 'tramite.id_estado', '=', 'estados_tramite.id_estado')
            ->join('clientes', 'tramite.id_cliente', '=', 'clientes.id_cliente')
            ->leftJoin('usuario', 'tramite.id_usuario_registro', '=', 'usuario.id_usuario')
            ->select('tramite.*', 'tipos_tramite.nombre as tipo_nombre', 'estados_tramite.nombre as estado_nombre', 'usuario.usuario as usuario_nombre', 'clientes.nombre_completo as cliente_nombre')
            ->orderBy('tramite.id_tramite', 'desc')
            ->limit(10)
            ->get();
        $tipos = DB::table('tipos_tramite')->get();
        return view('home', compact('tramites','tipos'));
    }

    public function reporte()
    {
        // Obtener todos los trámites para el reporte
        $tramites = DB::table('tramite')
            ->join('tipos_tramite', 'tramite.id_tipo_tramite', '=', 'tipos_tramite.id_tipo')
            ->join('estados_tramite', 'tramite.id_estado', '=', 'estados_tramite.id_estado')
            ->join('clientes', 'tramite.id_cliente', '=', 'clientes.id_cliente')
            ->leftJoin('usuario', 'tramite.id_usuario_registro', '=', 'usuario.id_usuario')
            ->select('tramite.*', 'tipos_tramite.nombre as tipo_nombre', 'estados_tramite.nombre as estado_nombre', 'usuario.usuario as usuario_nombre', 'clientes.nombre_completo as cliente_nombre')
            ->orderBy('tramite.id_tramite', 'desc')
            ->limit(200)
            ->get();
        return view('reporte', compact('tramites'));
    }

    public function observador()
    {
        // Obtener todos los trámites para el observador
        $tramites = DB::table('tramite')
            ->join('tipos_tramite', 'tramite.id_tipo_tramite', '=', 'tipos_tramite.id_tipo')
            ->join('estados_tramite', 'tramite.id_estado', '=', 'estados_tramite.id_estado')
            ->join('clientes', 'tramite.id_cliente', '=', 'clientes.id_cliente')
            ->leftJoin('usuario', 'tramite.id_usuario_registro', '=', 'usuario.id_usuario')
            ->select('tramite.*', 'tipos_tramite.nombre as tipo_nombre', 'estados_tramite.nombre as estado_nombre', 'usuario.usuario as usuario_nombre', 'clientes.nombre_completo as cliente_nombre')
            ->orderBy('tramite.id_tramite', 'desc')
            ->get();
        $tipos = DB::table('tipos_tramite')->get();
        return view('observador', compact('tramites', 'tipos'));
    }
}

