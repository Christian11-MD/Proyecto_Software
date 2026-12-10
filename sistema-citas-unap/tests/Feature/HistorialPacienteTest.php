<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Cita;
use Illuminate\Foundation\Testing\RefreshDatabase;

class HistorialPacienteTest extends TestCase
{
    use RefreshDatabase;

    public function test_medico_can_view_patient_history_with_clinical_information(): void
    {
        $medico = User::factory()->create([
            'role' => 'medico',
        ]);

        $paciente = User::factory()->create([
            'role' => 'estudiante',
            'name' => 'Carlos Ramirez',
            'email' => 'carlos@test.com',
        ]);

        Cita::create([
            'user_id' => $paciente->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-09',
            'hora' => '10:30:00',
            'motivo' => 'Dolor de cabeza',
            'diagnostico' => 'Migraña',
            'observaciones' => 'Reposo y seguimiento',
            'estado' => 'atendida',
            'atendida_en' => '2026-12-09 11:00:00',
        ]);

        $response = $this->actingAs($medico)
            ->get(route('pacientes.show', $paciente->id));

        $response->assertOk();
        $response->assertSee('Carlos Ramirez');
        $response->assertSee('Dolor de cabeza');
        $response->assertSee('Migraña');
        $response->assertSee('Reposo y seguimiento');
    }

    public function test_administrativo_cannot_view_patient_clinical_information(): void
    {
        $administrativo = User::factory()->create([
            'role' => 'administrativo',
        ]);

        $paciente = User::factory()->create([
            'role' => 'estudiante',
            'name' => 'Paciente Administrativo',
        ]);

        Cita::create([
            'user_id' => $paciente->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-09',
            'hora' => '10:30:00',
            'motivo' => 'Motivo confidencial',
            'diagnostico' => 'Diagnostico confidencial',
            'observaciones' => 'Observaciones confidenciales',
            'estado' => 'atendida',
            'atendida_en' => '2026-12-09 11:00:00',
        ]);

        $response = $this->actingAs($administrativo)
            ->get(route('pacientes.show', $paciente->id));

        $response->assertOk();
        $response->assertSee('Paciente Administrativo');
        $response->assertDontSee('Motivo confidencial');
        $response->assertDontSee('Diagnostico confidencial');
        $response->assertDontSee('Observaciones confidenciales');
    }

    public function test_admin_cannot_view_patient_clinical_information(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $paciente = User::factory()->create([
            'role' => 'estudiante',
            'name' => 'Paciente Prueba Admin',
        ]);

        Cita::create([
            'user_id' => $paciente->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-09',
            'hora' => '10:30:00',
            'motivo' => 'Motivo privado',
            'diagnostico' => 'Diagnostico privado',
            'observaciones' => 'Observaciones privadas',
            'estado' => 'atendida',
            'atendida_en' => '2026-12-09 11:00:00',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('pacientes.show', $paciente->id));

        $response->assertOk();
        $response->assertSee('Paciente Prueba Admin');
        $response->assertDontSee('Motivo privado');
        $response->assertDontSee('Diagnostico privado');
        $response->assertDontSee('Observaciones privadas');
    }
}
