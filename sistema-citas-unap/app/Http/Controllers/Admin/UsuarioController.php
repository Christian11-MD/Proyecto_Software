<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->orderBy('name');

        $query->when($request->filled('rol'), function ($q) use ($request) {
            $q->where('role', $request->rol);
        });

        $query->when($request->filled('buscar'), function ($q) use ($request) {
            $termino = $request->buscar;
            $q->where(function ($sub) use ($termino) {
                $sub->where('name', 'like', "%{$termino}%")
                    ->orWhere('email', 'like', "%{$termino}%");
            });
        });

        $usuarios = $query->get();

        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function actualizarRol(Request $request, User $usuario)
    {
        $datos = $request->validate([
            'role' => ['required', 'in:estudiante,administrativo,medico,admin'],
        ], [
            'role.required' => 'Selecciona un rol válido.',
            'role.in'       => 'El rol seleccionado no está permitido.',
        ]);

        if ($request->user()->id === $usuario->id && $datos['role'] !== 'admin') {
            return back()->withErrors(['role' => 'No puedes quitarte tu propio rol de administrador.']);
        }

        $usuario->update([
            'role' => $datos['role'],
        ]);

        return back()->with('success', "Rol de {$usuario->name} actualizado a " . strtoupper($datos['role']) . '.');
    }
}
