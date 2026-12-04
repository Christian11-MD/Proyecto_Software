<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index(Request $request)
    {
        $usuario = auth()->user();

        $query = ($usuario->role === 'estudiante' || !$usuario->role)
            ? Cita::where('user_id', $usuario->id)->orderByDesc('fecha')->orderByDesc('hora')
            : Cita::with('user')->orderBy('fecha')->orderBy('hora');

        $query->when($request->filled('especialidad'), function ($q) use ($request) {
            $q->where('especialidad', $request->especialidad);
        });

        $query->when($request->filled('estado'), function ($q) use ($request) {
            $q->where('estado', $request->estado);
        });

        $citas = $query->get();

        return view('citas.index', compact('citas'));
    }

    public function create()
    {
        return view('citas.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'especialidad' => ['required', 'string', 'in:Medicina General,Odontología,Psicología,Obstetricia'],
            'fecha'        => ['required', 'date', 'after_or_equal:today'],
            'hora'         => ['required', 'date_format:H:i'],
            'motivo'       => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'especialidad.required' => 'Selecciona una especialidad médica.',
            'fecha.required'        => 'La fecha es obligatoria.',
            'fecha.after_or_equal'  => 'La fecha no puede ser anterior a hoy.',
            'hora.required'         => 'La hora es obligatoria.',
            'hora.date_format'      => 'El formato de la hora no es válido.',
            'motivo.required'       => 'El motivo es obligatorio.',
            'motivo.min'            => 'El motivo debe tener al menos 5 caracteres.',
        ]);

        $horarioOcupado = Cita::where('especialidad', $datos['especialidad'])
            ->where('fecha', $datos['fecha'])
            ->where('hora', $datos['hora'])
            ->where('estado', '!=', 'cancelada')
            ->exists();

        if ($horarioOcupado) {
            return back()
                ->withErrors(['hora' => 'Ese horario ya está reservado en ' . $datos['especialidad'] . '. Por favor elige otra hora.'])
                ->withInput();
        }

        Cita::create([
            'user_id'      => $request->user()->id,
            'especialidad' => $datos['especialidad'],
            'fecha'        => $datos['fecha'],
            'hora'         => $datos['hora'],
            'motivo'       => $datos['motivo'],
            'estado'       => 'pendiente',
        ]);

        return redirect()
            ->route('citas.index')
            ->with('success', 'La solicitud de cita fue registrada correctamente.');
    }

    public function cambiarEstado(Request $request, Cita $cita)
    {
        $request->validate([
            'estado' => ['required', 'in:pendiente,confirmada,atendida,cancelada'],
        ]);

        $usuario = auth()->user();

        if ($usuario->role === 'estudiante' || !$usuario->role) {
            if ($cita->user_id !== $usuario->id || $request->estado !== 'cancelada' || $cita->estado !== 'pendiente') {
                abort(403, 'No tienes permisos para realizar esta acción.');
            }
        }

        if (in_array($cita->estado, ['atendida', 'cancelada'])) {
            return back()->withErrors(['estado' => 'No se puede modificar una cita que ya fue ' . $cita->estado . '.']);
        }

        $cita->update(['estado' => $request->estado]);

        return back()->with('success', 'Estado de la cita actualizado a ' . strtoupper($request->estado) . '.');
    }

    public function atender(Request $request, Cita $cita)
    {
        $usuario = auth()->user();

        if (!in_array($usuario->role, ['medico', 'admin'])) {
            abort(403, 'Solo el personal médico o administrador puede registrar diagnósticos.');
        }

        if ($cita->estado === 'cancelada') {
            return back()->withErrors(['diagnostico' => 'No se puede atender una cita cancelada.']);
        }

        $datos = $request->validate([
            'diagnostico'   => ['required', 'string', 'min:5', 'max:2000'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
        ], [
            'diagnostico.required' => 'El diagnóstico médico es obligatorio.',
            'diagnostico.min'      => 'El diagnóstico debe tener al menos 5 caracteres.',
        ]);

        $cita->update([
            'diagnostico'   => $datos['diagnostico'],
            'observaciones' => $datos['observaciones'] ?? null,
            'estado'        => 'atendida',
            'atendida_en'   => now(),
        ]);

        return back()->with('success', 'Atención médica registrada y cita marcada como ATENDIDA.');
    }
}
