<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PacienteController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->input('buscar', ''));

        $pacientes = User::where('role', 'estudiante')
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($subQuery) use ($buscar) {
                    $subQuery->where('name', 'LIKE', "%{$buscar}%")
                        ->orWhere('email', 'LIKE', "%{$buscar}%")
                        ->orWhere('dni', 'LIKE', "%{$buscar}%")
                        ->orWhere('codigo_universitario', 'LIKE', "%{$buscar}%");
                });
            })
            ->withCount('citas')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('pacientes.index', compact('pacientes', 'buscar'));
    }

    public function show($id)
    {
        $esMedico = Auth::user()->role === 'medico';

        $consulta = User::where('role', 'estudiante');

        // Solamente el médico recibe los datos clínicos.
        if ($esMedico) {
            $consulta->with([
                'citas' => function ($query) {
                    $query->orderBy('fecha', 'desc')
                        ->orderBy('hora', 'desc');
                }
            ]);
        }

        $paciente = $consulta->findOrFail($id);

        return view('pacientes.show', compact('paciente', 'esMedico'));
    }

    public function editPaciente($id)
    {
        if (!in_array(Auth::user()->role, ['administrativo', 'admin'], true)) {
            abort(403, 'No tienes permisos para editar los datos administrativos del paciente.');
        }

        $paciente = User::where('role', 'estudiante')->findOrFail($id);
        $rutaGuardar = route('pacientes.update', $paciente->id);

        return view('pacientes.ficha', compact('paciente', 'rutaGuardar'));
    }

    public function updatePaciente(Request $request, $id)
    {
        if (!in_array(Auth::user()->role, ['administrativo', 'admin'], true)) {
            abort(403, 'No tienes permisos para modificar los datos administrativos del paciente.');
        }

        $paciente = User::where('role', 'estudiante')->findOrFail($id);
        $datos = $this->validarDatosFicha($request, $paciente->id);
        $paciente->update($datos);

        return redirect()->route('pacientes.show', $paciente->id)
            ->with('success', 'Ficha del paciente actualizada correctamente.');
    }

    public function editFicha()
    {
        $paciente = Auth::user();

        if ($paciente->role !== 'estudiante') {
            abort(403, 'Solo los estudiantes pueden gestionar su ficha personal.');
        }

        $rutaGuardar = route('pacientes.ficha.update');

        return view('pacientes.ficha', compact('paciente', 'rutaGuardar'));
    }
    public function updateFicha(Request $request)
    {
        $paciente = Auth::user();

        if ($paciente->role !== 'estudiante') {
            abort(403, 'Solo los estudiantes pueden gestionar su ficha personal.');
        }

        $datos = $this->validarDatosFicha($request, $paciente->id);
        $paciente->update($datos);

        return redirect()->route('pacientes.ficha.edit')
            ->with('success', 'Tu ficha médica fue actualizada correctamente.');
    }

    private function validarDatosFicha(Request $request, int $userId): array
    {
        return $request->validate([
            'dni' => ['nullable', 'digits:8', "unique:users,dni,{$userId}"],
            'codigo_universitario' => ['nullable', 'string', 'max:20', "unique:users,codigo_universitario,{$userId}"],
            'telefono' => ['nullable', 'string', 'max:20'],
            'fecha_nacimiento' => ['nullable', 'date', 'before_or_equal:today'],
            'escuela_profesional' => ['nullable', 'string', 'max:120'],
        ], [
            'dni.digits' => 'El DNI debe tener exactamente 8 dígitos numéricos.',
            'dni.unique' => 'Este DNI ya está registrado por otro usuario.',
            'codigo_universitario.unique' => 'Este código universitario ya está registrado.',
            'fecha_nacimiento.before_or_equal' => 'La fecha de nacimiento no puede ser futura.',
        ]);
    }
}
