<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClientesController extends Controller
{
    public function store(Request $request)
    {
        try {
            // Log para debugging
            \Log::info('ClientesController.store called', [
                'method' => $request->method(),
                'content_type' => $request->header('content-type'),
                'data' => $request->all()
            ]);

            $validated = $request->validate([
                'nombres' => 'required|string|max:255',
                'documento' => 'nullable|string|max:255',
                'telefono' => 'required|string|max:20',
                'email' => 'nullable|email|max:255',
                'direccion' => 'nullable|string|max:500',
            ]);

            // Guardar en la columna existente 'nombres' y en 'nombre_completo' si existe,
            // para mantener compatibilidad con queries que usan 'nombre_completo'.
            // Construir datos usando la columna real en la BD: 'nombre_completo'
            $clienteData = [
                'nombre_completo' => $validated['nombres'],
                'documento' => $validated['documento'] ?? null,
                'telefono' => $validated['telefono'],
                'email' => $validated['email'] ?? null,
                'direccion' => $validated['direccion'] ?? null,
            ];

            $cliente = Cliente::create($clienteData);

            return response()->json([
                'success' => true,
                'cliente' => $cliente,
                'message' => 'Cliente registrado exitosamente'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error en ClientesController.store: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar el cliente: ' . $e->getMessage()
            ], 500);
        }
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        
        $clientes = Cliente::where('nombres', 'like', "%{$query}%")
            ->orWhere('documento', 'like', "%{$query}%")
            ->orWhere('telefono', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        return response()->json($clientes);
    }
}
