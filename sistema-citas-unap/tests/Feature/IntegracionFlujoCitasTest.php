<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Cita;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IntegracionFlujoCitasTest extends TestCase
{
    use RefreshDatabase;

    public function test_flujo_completo_de_cita_desde_reserva_hasta_historial_clinico(): void
    {
        // 1. Crear los usuarios que participan en el proceso.
        $estudiante = User::factory()->create([
            'role' => 'estudiante',
            'name' => 'Estudiante Integracion',
            'email' => 'estudiante.integracion@test.com',
        ]);

        $medico = User::factory()->create([
            'role' => 'medico',
            'name' => 'Medico Integracion',
            'email' => 'medico.integracion@test.com',
        ]);

        // 2. El estudiante reserva una cita.
        $respuestaReserva = $this->actingAs($estudiante)
            ->post(route('citas.store'), [
                'especialidad' => 'Medicina General',
                'fecha' => now()->addDays(5)->toDateString(),
                'hora' => '09:00',
                'motivo' => 'Dolor de cabeza frecuente',
                'prioridad' => 'normal',
            ]);

        $respuestaReserva->assertRedirect(route('citas.index'));
        $respuestaReserva->assertSessionHasNoErrors();

        // Recuperar la cita registrada.
        $cita = Cita::where('user_id', $estudiante->id)
            ->firstOrFail();

        $this->assertDatabaseHas('citas', [
            'id' => $cita->id,
            'user_id' => $estudiante->id,
            'estado' => 'pendiente',
            'motivo' => 'Dolor de cabeza frecuente',
        ]);

        // 3. El médico confirma la cita.
        $respuestaConfirmacion = $this->actingAs($medico)
            ->patch(route('citas.estado', $cita), [
                'estado' => 'confirmada',
            ]);

        $respuestaConfirmacion->assertSessionHasNoErrors();

        $this->assertDatabaseHas('citas', [
            'id' => $cita->id,
            'estado' => 'confirmada',
        ]);

        // 4. El médico atiende la cita y registra el diagnóstico.
        $respuestaAtencion = $this->actingAs($medico)
            ->patch(route('citas.atender', $cita), [
                'diagnostico' => 'Migraña leve',
                'observaciones' => 'Reposo y seguimiento médico.',
            ]);

        $respuestaAtencion->assertSessionHasNoErrors();

        $this->assertDatabaseHas('citas', [
            'id' => $cita->id,
            'estado' => 'atendida',
            'diagnostico' => 'Migraña leve',
            'observaciones' => 'Reposo y seguimiento médico.',
        ]);

        // Verificar que se registró la fecha de atención.
        $this->assertNotNull($cita->fresh()->atendida_en);

        // 5. El médico consulta el historial clínico del estudiante.
        $respuestaHistorial = $this->actingAs($medico)
            ->get(route('pacientes.show', $estudiante->id));

        $respuestaHistorial->assertOk();

        // Comprobar que el historial muestra la información registrada.
        $respuestaHistorial->assertSee('Estudiante Integracion');
        $respuestaHistorial->assertSee('Dolor de cabeza frecuente');
        $respuestaHistorial->assertSee('Migraña leve');
        $respuestaHistorial->assertSee('Reposo y seguimiento médico.');
    }
}
