<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    /**
     * Mostrar las citas según el rol del usuario.
     */
    public function index(Request $request)
    {
        $usuario = auth()->user();
        $rol = $usuario->role ?? 'estudiante';

        // Roles autorizados para consultar citas.
        if (!in_array($rol, ['estudiante', 'medico', 'administrativo'], true)) {
            abort(403, 'No tienes permisos para acceder a las citas.');
        }

        if ($rol === 'estudiante') {
            // El estudiante solamente consulta sus propias citas.
            $query = Cita::where('user_id', $usuario->id)
                ->orderByDesc('fecha')
                ->orderByDesc('hora');
        } else {
            // Médico y administrativo consultan la agenda general.
            $query = Cita::with('user')
                ->orderBy('fecha')
                ->orderBy('hora');

            // El administrativo no recibe información clínica.
            if ($rol === 'administrativo') {
                $query->select([
                    'id',
                    'user_id',
                    'especialidad',
                    'fecha',
                    'hora',
                    'motivo',
                    'prioridad',
                    'estado',
                    'created_at',
                    'updated_at',
                ]);
            }
        }

        // --- FILTRO POR ESPECIALIDAD ---
        $query->when($request->filled('especialidad'), function ($q) use ($request) {
            $q->where('especialidad', $request->especialidad);
        });

        // --- FILTRO POR ESTADO ---
        $query->when($request->filled('estado'), function ($q) use ($request) {
            $q->where('estado', $request->estado);
        });

        // --- NUEVO: FILTRO POR FECHA ---
        $query->when($request->filled('fecha'), function ($q) use ($request) {
            $q->whereDate('fecha', $request->fecha);
        });

        $citas = $query->get();

        return view('citas.index', compact('citas'));
    }

    /**
     * Mostrar formulario para solicitar una cita.
     */
    public function create()
    {
        $usuario = auth()->user();
        $rol = $usuario->role ?? 'estudiante';

        // Solamente el estudiante puede solicitar citas.
        if ($rol !== 'estudiante') {
            abort(403, 'Solo los estudiantes pueden solicitar citas.');
        }

        return view('citas.create');
    }

    /**
     * Registrar una nueva solicitud de cita.
     */
    public function store(Request $request)
    {
        $usuario = $request->user();
        $rol = $usuario->role ?? 'estudiante';

        // Protección ante peticiones directas.
        if ($rol !== 'estudiante') {
            abort(403, 'Solo los estudiantes pueden solicitar citas.');
        }

        $datos = $request->validate([
            'especialidad' => [
                'required',
                'string',
                'in:Medicina General,Odontología,Psicología,Obstetricia'
            ],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i'],
            'motivo' => ['required', 'string', 'min:5', 'max:1000'],
            'prioridad' => ['nullable', 'in:normal,alta,urgente'],
        ], [
            'especialidad.required' => 'Selecciona una especialidad médica.',
            'fecha.required' => 'La fecha es obligatoria.',
            'fecha.after_or_equal' => 'La fecha no puede ser anterior a hoy.',
            'hora.required' => 'La hora es obligatoria.',
            'hora.date_format' => 'El formato de la hora no es válido.',
            'motivo.required' => 'El motivo es obligatorio.',
            'motivo.min' => 'El motivo debe tener al menos 5 caracteres.',
            'prioridad.in' => 'La prioridad seleccionada no es válida.',
        ]);

        $hora = $datos['hora'] . ':00';

        // Comprobar que el horario no esté ocupado.
        $horarioOcupado = Cita::where('especialidad', $datos['especialidad'])
            ->where('fecha', $datos['fecha'])
            ->where('hora', $hora)
            ->where('estado', '!=', 'cancelada')
            ->exists();

        if ($horarioOcupado) {
            return back()
                ->withErrors([
                    'hora' => 'Ese horario ya está reservado en ' .
                        $datos['especialidad'] .
                        '. Por favor elige otra hora.'
                ])
                ->withInput();
        }

        Cita::create([
            'user_id' => $usuario->id,
            'especialidad' => $datos['especialidad'],
            'fecha' => $datos['fecha'],
            'hora' => $hora,
            'motivo' => $datos['motivo'],
            'prioridad' => $datos['prioridad'] ?? 'normal',
            'estado' => 'pendiente',
        ]);

        return redirect()
            ->route('citas.index')
            ->with('success', 'La solicitud de cita fue registrada correctamente.');
    }

    /**
     * Cambiar el estado de una cita.
     */
    public function cambiarEstado(Request $request, Cita $cita)
    {
        $usuario = auth()->user();
        $rol = $usuario->role ?? 'estudiante';

        $request->validate([
            'estado' => ['required', 'in:pendiente,confirmada,atendida,cancelada'],
        ]);

        $nuevoEstado = $request->estado;

        // Solo estos roles pueden modificar estados.
        if (!in_array($rol, ['estudiante', 'medico', 'administrativo'], true)) {
            abort(403, 'No tienes permisos para gestionar citas.');
        }

        // No se permite marcar una cita como atendida
        // mediante este método. Debe utilizarse atender().
        if ($nuevoEstado === 'atendida') {
            abort(403, 'La atención debe registrarse mediante el formulario médico.');
        }

        // No se permite regresar una cita a pendiente.
        if ($nuevoEstado === 'pendiente') {
            abort(403, 'No puedes devolver una cita al estado pendiente.');
        }

        // No se pueden modificar citas finalizadas o canceladas.
        if (in_array($cita->estado, ['atendida', 'cancelada'], true)) {

            // Los estudiantes reciben acceso denegado.
            if ($rol === 'estudiante') {
                abort(
                    403,
                    'No se puede modificar una cita que ya fue ' . $cita->estado . '.'
                );
            }

            // Para los demás roles, se devuelve un mensaje de error.
            return back()->withErrors([
                'estado' => 'No se puede modificar una cita que ya fue ' .
                    $cita->estado . '.'
            ]);
        }

        // El estudiante solamente puede cancelar su propia cita pendiente.
        if ($rol === 'estudiante') {
            if (
                (int) $cita->user_id !== (int) $usuario->id ||
                $nuevoEstado !== 'cancelada' ||
                $cita->estado !== 'pendiente'
            ) {
                abort(403, 'No tienes permisos para realizar esta acción.');
            }
        }

        // El administrativo no puede cancelar citas urgentes.
        if (
            $rol === 'administrativo' &&
            $nuevoEstado === 'cancelada' &&
            $cita->prioridad === 'urgente'
        ) {
            abort(403, 'Una cita urgente requiere revisión médica antes de cancelarse.');
        }

        // Médico y administrativo pueden confirmar.
        // Ambos pueden cancelar según las restricciones anteriores.
        $cita->update([
            'estado' => $nuevoEstado,
        ]);

        return back()->with(
            'success',
            'Estado de la cita actualizado a ' . strtoupper($nuevoEstado) . '.'
        );
    }

    /**
     * Registrar la atención médica de una cita.
     */
    public function atender(Request $request, Cita $cita)
    {
        $usuario = auth()->user();
        $rol = $usuario->role ?? 'estudiante';

        // Exclusivamente el médico puede registrar información clínica.
        if ($rol !== 'medico') {
            abort(403, 'Solo el médico puede registrar diagnósticos.');
        }

        // Una cita cancelada no puede recibir atención.
        if ($cita->estado === 'cancelada') {
            return back()->withErrors([
                'diagnostico' => 'No se puede atender una cita cancelada.'
            ]);
        }

        // Una cita ya atendida no puede modificarse nuevamente.
        if ($cita->estado === 'atendida') {
            return back()->withErrors([
                'diagnostico' => 'Esta cita ya fue atendida.'
            ]);
        }

        $datos = $request->validate([
            'diagnostico' => ['required', 'string', 'min:5', 'max:2000'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
        ], [
            'diagnostico.required' => 'El diagnóstico médico es obligatorio.',
            'diagnostico.min' => 'El diagnóstico debe tener al menos 5 caracteres.',
        ]);

        $cita->update([
            'diagnostico' => $datos['diagnostico'],
            'observaciones' => $datos['observaciones'] ?? null,
            'estado' => 'atendida',
            'atendida_en' => now(),
        ]);

        return back()->with(
            'success',
            'Atención médica registrada y cita marcada como ATENDIDA.'
        );
    }
}