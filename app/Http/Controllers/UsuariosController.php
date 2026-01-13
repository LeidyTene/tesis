<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsuariosController extends Controller
{
    public function index()
    {
        $usuarios = User::orderBy('id_usuario', 'desc')->get();
        return view('admin.usuarios', compact('usuarios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'usuario' => 'required|string|max:50|unique:usuario,usuario',
            'password' => 'required|string|min:6',
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'email' => 'nullable|email|max:100|unique:usuario,email',
            'telefono' => 'nullable|string|max:20',
            'rol' => 'required|integer|in:1,2,3',
            'activo' => 'nullable|boolean',
        ]);

        User::create([
            'usuario' => $request->usuario,
            'password_hash' => Hash::make($request->password),
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'id_rol' => $request->rol,
            'activo' => $request->input('activo', 1),
        ]);

        return redirect()->route('admin.usuarios')->with('success', 'Usuario creado exitosamente');
    }

    public function update(Request $request, $id)
    {
        $user = User::where('id_usuario', $id)->firstOrFail();

        $request->validate([
            'usuario' => 'required|string|max:50|unique:usuario,usuario,' . $id . ',id_usuario',
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'email' => 'nullable|email|max:100|unique:usuario,email,' . $id . ',id_usuario',
            'telefono' => 'nullable|string|max:20',
            'rol' => 'required|integer|in:1,2,3',
            'activo' => 'nullable|boolean',
            'password' => 'nullable|string|min:6',
        ]);

        $data = [
            'usuario' => $request->usuario,
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'id_rol' => $request->rol,
            'activo' => $request->input('activo', 1),
        ];

        if ($request->filled('password')) {
            $data['password_hash'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.usuarios')->with('success', 'Usuario actualizado exitosamente');
    }

    public function destroy($id)
    {
        $user = User::where('id_usuario', $id)->firstOrFail();

        // No permitir eliminar el propio usuario
        if ($user->id_usuario == Auth::id()) {
            return redirect()->route('admin.usuarios')->with('error', 'No puedes eliminar tu propio usuario');
        }

        $user->delete();

        return redirect()->route('admin.usuarios')->with('success', 'Usuario eliminado exitosamente');
    }
}

