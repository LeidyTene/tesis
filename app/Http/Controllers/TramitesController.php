<?php

namespace App\Http\Controllers;

use App\Models\Tramite;
use App\Models\TipoTramite;
use App\Models\EstadoTramite;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TramitesController extends Controller
{
    public function store(Request $request)
    {
        try {
            // Validación: el formulario principal envía `responsable`, no `nombres`.
            $request->validate([
                'responsable' => 'required|string|max:255',
                'fecha' => 'required|date',
                'estado' => 'required|string|max:50',
                'observaciones' => 'nullable|string',
                'req' => 'nullable|array',

                // Campos del cliente son opcionales en el formulario principal
                'documento' => 'nullable|string|max:50',
                'telefono' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:100',
                'direccion' => 'nullable|string|max:200',
            ]);

            // 1. Crear o buscar cliente
            $cliente = Cliente::firstOrCreate(
                ['nombre_completo' => $request->responsable],
                [
                    'nombre_completo' => $request->responsable,
                    'documento' => $request->documento,
                    'telefono' => $request->telefono,
                    'email' => $request->email,
                    'direccion' => $request->direccion,
                ]
            );

            // 2. Obtener o crear tipo de tramite según el formulario
            $tipoNombre = $request->tipo ?? 'Autorización Nueva';
            $tipoTramite = TipoTramite::where('nombre', 'like', '%' . str_replace('ó', 'o', $tipoNombre) . '%')
                ->orWhere('nombre', 'like', '%' . $tipoNombre . '%')
                ->first();
            
            if (!$tipoTramite) {
                // Crear con prefijo según el tipo
                $prefijoMap = [
                    'Transferencia' => 'T',
                    'Renovación' => 'RN',
                    'Renovacion' => 'RN',
                    'Autorización Nueva' => 'AU',
                    'Nueva' => 'AU'
                ];
                $prefijo = $prefijoMap[$tipoNombre] ?? 'AU';
                
                $tipoTramite = TipoTramite::create([
                    'nombre' => $tipoNombre,
                    'prefijo' => $prefijo
                ]);
            }

            // 3. Obtener o crear estado
            $estadoTramite = EstadoTramite::where('nombre', $request->estado)
                ->first() ?? EstadoTramite::create([
                    'nombre' => $request->estado
                ]);

            // 4. Generar código del trámite
            $year = date('Y', strtotime($request->fecha));
            $correlativo = Tramite::where('id_tipo_tramite', $tipoTramite->id_tipo)
                ->whereYear('fecha_solicitud', $year)
                ->max('correlativo') + 1;
            
            $codigo = $correlativo . '/' . $year . '/AL/' . $tipoTramite->prefijo;

            // 5. Crear el trámite
            $tramite = Tramite::create([
                'codigo' => $codigo,
                'correlativo' => $correlativo,
                'anio' => $year,
                'id_cliente' => $cliente->id_cliente,
                'id_tipo_tramite' => $tipoTramite->id_tipo,
                'fecha_solicitud' => $request->fecha,
                'observaciones' => $request->observaciones,
                'id_estado' => $estadoTramite->id_estado,
                'id_usuario_registro' => Auth::id(),
                'fecha_registro' => now(),
                'categoria' => $request->input('categoria', 'Consumo Humano'),
            ]);

            // 6. Guardar los requisitos del trámite
            // Obtener requisitos del tipo de trámite
            $requisitosDelTipo = DB::table('requisito_tipo_tramite')
                ->where('id_tipo_tramite', $tipoTramite->id_tipo)
                ->pluck('id_requisito');

            // Si hay requisitos seleccionados en el formulario, usarlos
            $requisitosSeleccionados = $request->input('req', []);
            
            if (!empty($requisitosSeleccionados)) {
                // Obtener IDs de requisitos por su nombre
                $idsRequisitosSeleccionados = DB::table('requisitos')
                    ->whereIn('nombre', $requisitosSeleccionados)
                    ->pluck('id_requisito');
                
                // Guardar TODOS los requisitos del tipo
                foreach ($requisitosDelTipo as $idRequisito) {
                    $cumplido = !in_array($idRequisito, $idsRequisitosSeleccionados->toArray());
                    
                    DB::table('tramite_requisitos')->updateOrInsert(
                        [
                            'id_tramite' => $tramite->id_tramite,
                            'id_requisito' => $idRequisito,
                        ],
                        [
                            'cumplido' => $cumplido, // true si NO está en los seleccionados (ya tiene), false si está en seleccionados (falta)
                            'fecha_cumplimiento' => $cumplido ? now() : null,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]
                    );
                }
            } else {
                // Si no hay seleccionados, todos los requisitos están cumplidos
                foreach ($requisitosDelTipo as $idRequisito) {
                    DB::table('tramite_requisitos')->insert([
                        'id_tramite' => $tramite->id_tramite,
                        'id_requisito' => $idRequisito,
                        'cumplido' => true,
                        'fecha_cumplimiento' => now(),
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Trámite guardado exitosamente: ' . $codigo,
                    'tramite_id' => $codigo,
                    'codigo' => $codigo
                ]);
            }

            return redirect()->route('home')->with('success', 'Trámite guardado exitosamente: ' . $codigo);
        } catch (\Exception $e) {
            Log::error('Error al guardar trámite: ' . $e->getMessage());
            
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Error al guardar el trámite: ' . $e->getMessage()], 422);
            }
            
            return back()->withInput()->withErrors(['error' => 'Error al guardar el trámite: ' . $e->getMessage()]);
        }
    }

    public function getRequisitos($id)
    {
        try {
            // Log para debug
            Log::info("getRequisitos llamado con id: {$id}");
            
            // Verificar si existe el trámite
            $tramite = DB::table('tramite')->where('id_tramite', $id)->first();
            
            if (!$tramite) {
                return response()->json([
                    'success' => false,
                    'message' => 'Trámite no encontrado'
                ], 404);
            }
            
            // Obtener requisitos específicos del trámite
            $requisitos = DB::table('tramite_requisitos')
                ->join('requisitos', 'tramite_requisitos.id_requisito', '=', 'requisitos.id_requisito')
                ->where('tramite_requisitos.id_tramite', $id)
                ->select('requisitos.id_requisito', 'requisitos.nombre', 'tramite_requisitos.cumplido', 'tramite_requisitos.archivo')
                ->orderBy('requisitos.nombre')
                ->get()
                ->toArray();

            Log::info("Requisitos encontrados: " . count($requisitos));

            return response()->json([
                'success' => true,
                'requisitos' => $requisitos
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error en getRequisitos: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateEstado($id, Request $request)
    {
        try {
            $tramite = Tramite::findOrFail($id);
            
            // Obtener el estado por ID
            $estadoTramite = EstadoTramite::findOrFail($request->id_estado);
            
            // Actualizar el estado del trámite
            $tramite->update([
                'id_estado' => $request->id_estado,
                'observaciones' => $request->observaciones ?? $tramite->observaciones
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Estado actualizado correctamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar estado: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateRequisitos($id, Request $request)
    {
        try {
            // Verificar si existe el trámite
            $tramite = DB::table('tramite')->where('id_tramite', $id)->first();
            
            if (!$tramite) {
                return response()->json([
                    'success' => false,
                    'message' => 'Trámite no encontrado'
                ], 404);
            }
            
            // Obtener los requisitos cumplidos del request
            $requisitosCumplidos = $request->input('requisitos', []);
            
            // Actualizar todos los requisitos
            if (is_array($requisitosCumplidos)) {
                foreach ($requisitosCumplidos as $idRequisito) {
                    DB::table('tramite_requisitos')
                        ->where('id_tramite', $id)
                        ->where('id_requisito', $idRequisito)
                        ->update([
                            'cumplido' => true,
                            'fecha_cumplimiento' => now(),
                            'updated_at' => now()
                        ]);
                }
            }

            // Marcar como no cumplidos los que no están en la lista
            $todosLosRequisitos = DB::table('tramite_requisitos')
                ->where('id_tramite', $id)
                ->pluck('id_requisito')
                ->all();
            
            foreach ($todosLosRequisitos as $idRequisito) {
                if (!in_array($idRequisito, $requisitosCumplidos)) {
                    DB::table('tramite_requisitos')
                        ->where('id_tramite', $id)
                        ->where('id_requisito', $idRequisito)
                        ->update([
                            'cumplido' => false,
                            'fecha_cumplimiento' => null,
                            'updated_at' => now()
                        ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Requisitos actualizados correctamente'
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error en updateRequisitos: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $tramite = Tramite::findOrFail($id);
            
            // Eliminar requisitos relacionados
            DB::table('tramite_requisitos')->where('id_tramite', $id)->delete();
            
            // Eliminar el trámite
            $tramite->delete();
            
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Trámite eliminado correctamente'
                ], 200);
            }
            
            return redirect()->route('procesos.busqueda')->with('success', 'Trámite eliminado correctamente');
        } catch (\Exception $e) {
            Log::error('Error al eliminar trámite: ' . $e->getMessage());
            
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al eliminar el trámite: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Error al eliminar el trámite']);
        }
    }
}

