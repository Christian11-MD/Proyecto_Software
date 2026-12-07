<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PacienteController extends Controller
{
    // 1. Búsqueda de pacientes (Admin/Medico)
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $pacientes = User::where('role', 'estudiante')
            ->where(function ($query) use ($buscar) {
                $query->where('name', 'LIKE', "%{$buscar}%")
                      ->orWhere('email', 'LIKE', "%{$buscar}%")
                      ->orWhere('dni', 'LIKE', "%{$buscar}%")
                      ->orWhere('codigo_universitario', 'LIKE', "%{$buscar}%");
            })
            ->withCount('citas')
            ->get();

        return view('pacientes.index', compact('pacientes', 'buscar'));
    }

    // 2. Ver historial clínico
    public function show($id)
    {
        $paciente = User::with(['citas' => function($query) {
            $query->orderBy('fecha', 'desc')->orderBy('hora', 'desc');
        }])->findOrFail($id);

        return view('pacientes.show', compact('paciente'));
    }

    // 3. Editar paciente (Admin)
    public function editPaciente($id)
    {
        $paciente = User::findOrFail($id);
        return view('pacientes.edit', compact('paciente'));
    }

    // 4. Actualizar paciente (Admin)
    public function updatePaciente(Request $request, $id)
    {
        $paciente = User::findOrFail($id);
        $paciente->update($request->all());
        return redirect()->route('pacientes.index')->with('success', 'Paciente actualizado correctamente.');
    }

    // 5. Editar mi ficha (Estudiante)
    public function editFicha()
    {
        $paciente = Auth::user();
        $rutaGuardar = route('pacientes.ficha.update');
        return view('pacientes.ficha', compact('paciente', 'rutaGuardar'));
    }

    // 6. Actualizar mi ficha (Estudiante)
    public function updateFicha(Request $request)
    {
        $paciente = Auth::user();
        $paciente->update($request->all());
        return redirect()->route('pacientes.ficha.edit')->with('success', 'Ficha actualizada correctamente.');
    }
}