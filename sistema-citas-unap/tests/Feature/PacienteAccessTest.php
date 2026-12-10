<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PacienteAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_patient_list(): void
    {
        $response = $this->get('/pacientes');

        $response->assertRedirect('/login');
    }

    public function test_student_cannot_access_patient_list(): void
    {
        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $response = $this->actingAs($student)->get('/pacientes');

        $response->assertForbidden();
    }

    public function test_medico_can_access_patient_list(): void
    {
        $medico = User::factory()->create([
            'role' => 'medico',
        ]);

        $response = $this->actingAs($medico)->get('/pacientes');

        $response->assertOk();
        $response->assertViewIs('pacientes.index');
    }

    public function test_medico_can_search_patients_by_name(): void
    {
        $medico = User::factory()->create([
            'role' => 'medico',
        ]);

        $paciente = User::factory()->create([
            'name' => 'Juan Perez',
            'email' => 'juan.perez@test.com',
            'role' => 'estudiante',
        ]);

        User::factory()->create([
            'name' => 'Maria Lopez',
            'role' => 'estudiante',
        ]);

        $response = $this->actingAs($medico)
            ->get('/pacientes?buscar=Juan');

        $response->assertOk();
        $response->assertSee('Juan Perez');
        $response->assertDontSee('Maria Lopez');
    }


    public function test_medico_can_view_patient_history_with_appointments(): void
    {
        $medico = User::factory()->create([
            'role' => 'medico',
        ]);

        $paciente = User::factory()->create([
            'role' => 'estudiante',
            'name' => 'Carlos Ramirez',
            'email' => 'carlos@test.com',
        ]);

        \App\Models\Cita::create([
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
        $response->assertViewIs('pacientes.show');
        $response->assertSee('Carlos Ramirez');
        $response->assertSee('Medicina General');
        $response->assertSee('Dolor de cabeza');
        $response->assertSee('Migraña');
        $response->assertSee('Reposo y seguimiento');
        $response->assertSee('Citas atendidas');
    }

    public function test_student_can_access_own_medical_record(): void
    {
        $student = User::factory()->create([
            'role' => 'estudiante',
            'name' => 'Pedro Quispe',
            'email' => 'pedro@test.com',
        ]);

        $response = $this->actingAs($student)
            ->get(route('pacientes.ficha.edit'));

        $response->assertOk();
        $response->assertViewIs('pacientes.ficha');
        $response->assertSee('Pedro Quispe');
        $response->assertSee('Datos personales y universitarios');
        $response->assertSee('Guardar información');
    }

    public function test_student_can_update_own_medical_record(): void
    {
        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $response = $this->actingAs($student)
            ->put(route('pacientes.ficha.update'), [
                'dni' => '12345678',
                'codigo_universitario' => '20261001',
                'telefono' => '987654321',
                'fecha_nacimiento' => '2003-05-15',
                'escuela_profesional' => 'Ingeniería de Sistemas',
            ]);

        $response->assertRedirect(route('pacientes.ficha.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'dni' => '12345678',
            'codigo_universitario' => '20261001',
            'telefono' => '987654321',
            'fecha_nacimiento' => '2003-05-15 00:00:00',
            'escuela_profesional' => 'Ingeniería de Sistemas',
        ]);
    }

    public function test_student_cannot_update_record_with_invalid_dni(): void
    {
        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $response = $this->actingAs($student)
            ->put(route('pacientes.ficha.update'), [
                'dni' => '1234567',
                'codigo_universitario' => '20261002',
                'telefono' => '987654321',
                'fecha_nacimiento' => '2003-05-15',
                'escuela_profesional' => 'Ingeniería de Sistemas',
            ]);

        $response->assertSessionHasErrors('dni');

        $this->assertDatabaseMissing('users', [
            'id' => $student->id,
            'dni' => '1234567',
        ]);
    }

    public function test_student_cannot_update_record_with_future_birth_date(): void
    {
        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $response = $this->actingAs($student)
            ->put(route('pacientes.ficha.update'), [
                'dni' => '12345678',
                'codigo_universitario' => '20261003',
                'telefono' => '987654321',
                'fecha_nacimiento' => '2030-05-15',
                'escuela_profesional' => 'Ingeniería de Sistemas',
            ]);

        $response->assertSessionHasErrors('fecha_nacimiento');

        $this->assertDatabaseMissing('users', [
            'id' => $student->id,
            'fecha_nacimiento' => '2030-05-15',
        ]);
    }


    public function test_administrativo_can_access_patient_list(): void
    {
        $administrativo = User::factory()->create([
            'role' => 'administrativo',
        ]);

        $response = $this->actingAs($administrativo)
            ->get(route('pacientes.index'));

        $response->assertOk();
        $response->assertViewIs('pacientes.index');
    }

    public function test_administrativo_can_view_patient_personal_data_without_clinical_history(): void
    {
        $administrativo = User::factory()->create([
            'role' => 'administrativo',
        ]);

        $paciente = User::factory()->create([
            'role' => 'estudiante',
            'name' => 'Paciente Administrativo',
            'dni' => '12345678',
            'codigo_universitario' => '20261001',
        ]);

        \App\Models\Cita::create([
            'user_id' => $paciente->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-09',
            'hora' => '10:30:00',
            'motivo' => 'Motivo confidencial de prueba',
            'diagnostico' => 'Diagnostico confidencial de prueba',
            'observaciones' => 'Observaciones confidenciales de prueba',
            'estado' => 'atendida',
            'atendida_en' => '2026-12-09 11:00:00',
        ]);

        $response = $this->actingAs($administrativo)
            ->get(route('pacientes.show', $paciente->id));

        $response->assertOk();
        $response->assertSee('Paciente Administrativo');
        $response->assertSee('12345678');
        $response->assertSee('20261001');

        $response->assertDontSee('Motivo confidencial de prueba');
        $response->assertDontSee('Diagnostico confidencial de prueba');
        $response->assertDontSee('Observaciones confidenciales de prueba');

        $response->assertViewHas('esMedico', false);

        $response->assertViewHas('paciente', function ($pacienteVista) {
            return !$pacienteVista->relationLoaded('citas');
        });
    }

    public function test_admin_cannot_view_patient_clinical_history(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $paciente = User::factory()->create([
            'role' => 'estudiante',
            'name' => 'Paciente Prueba Admin',
        ]);

        \App\Models\Cita::create([
            'user_id' => $paciente->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-09',
            'hora' => '10:30:00',
            'motivo' => 'Motivo privado del paciente',
            'diagnostico' => 'Diagnostico privado del paciente',
            'observaciones' => 'Observaciones privadas del paciente',
            'estado' => 'atendida',
            'atendida_en' => '2026-12-09 11:00:00',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('pacientes.show', $paciente->id));

        $response->assertOk();
        $response->assertSee('Paciente Prueba Admin');

        $response->assertDontSee('Motivo privado del paciente');
        $response->assertDontSee('Diagnostico privado del paciente');
        $response->assertDontSee('Observaciones privadas del paciente');

        $response->assertViewHas('esMedico', false);

        $response->assertViewHas('paciente', function ($pacienteVista) {
            return !$pacienteVista->relationLoaded('citas');
        });
    }

    public function test_administrativo_can_search_patients_by_name(): void
    {
        $administrativo = User::factory()->create([
            'role' => 'administrativo',
        ]);

        User::factory()->create([
            'name' => 'Paciente Encontrado',
            'role' => 'estudiante',
        ]);

        User::factory()->create([
            'name' => 'Otro Paciente',
            'role' => 'estudiante',
        ]);

        $response = $this->actingAs($administrativo)
            ->get(route('pacientes.index') . '?buscar=Encontrado');

        $response->assertOk();
        $response->assertSee('Paciente Encontrado');
        $response->assertDontSee('Otro Paciente');
    }


    public function test_medico_cannot_edit_patient_administrative_data(): void
    {
        $medico = User::factory()->create([
            'role' => 'medico',
        ]);

        $paciente = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $response = $this->actingAs($medico)
            ->get(route('pacientes.edit', $paciente->id));

        $response->assertForbidden();
    }

    public function test_medico_cannot_update_patient_administrative_data(): void
    {
        $medico = User::factory()->create([
            'role' => 'medico',
        ]);

        $paciente = User::factory()->create([
            'role' => 'estudiante',
            'telefono' => '900000000',
        ]);

        $response = $this->actingAs($medico)
            ->put(route('pacientes.update', $paciente->id), [
                'telefono' => '999999999',
            ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $paciente->id,
            'telefono' => '900000000',
        ]);
    }

    public function test_administrativo_can_edit_patient_administrative_data(): void
    {
        $administrativo = User::factory()->create([
            'role' => 'administrativo',
        ]);

        $paciente = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $response = $this->actingAs($administrativo)
            ->get(route('pacientes.edit', $paciente->id));

        $response->assertOk();
        $response->assertViewIs('pacientes.ficha');
    }

    public function test_administrativo_can_update_patient_administrative_data(): void
    {
        $administrativo = User::factory()->create([
            'role' => 'administrativo',
        ]);

        $paciente = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $response = $this->actingAs($administrativo)
            ->put(route('pacientes.update', $paciente->id), [
                'telefono' => '987654321',
            ]);

        $response->assertRedirect(route('pacientes.show', $paciente->id));

        $this->assertDatabaseHas('users', [
            'id' => $paciente->id,
            'telefono' => '987654321',
        ]);
    }

    public function test_admin_can_edit_patient_administrative_data(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $paciente = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('pacientes.edit', $paciente->id));

        $response->assertOk();
        $response->assertViewIs('pacientes.ficha');
    }

    public function test_admin_can_update_patient_administrative_data(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $paciente = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $response = $this->actingAs($admin)
            ->put(route('pacientes.update', $paciente->id), [
                'telefono' => '912345678',
            ]);

        $response->assertRedirect(route('pacientes.show', $paciente->id));

        $this->assertDatabaseHas('users', [
            'id' => $paciente->id,
            'telefono' => '912345678',
        ]);
    }
}
