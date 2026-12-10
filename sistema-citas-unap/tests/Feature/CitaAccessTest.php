<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Cita;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CitaAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_appointments(): void
    {
        $response = $this->get(route('citas.index'));

        $response->assertRedirect('/login');
    }

    public function test_student_can_only_see_own_appointments(): void
    {
        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $otherStudent = User::factory()->create([
            'role' => 'estudiante',
        ]);

        Cita::create([
            'user_id' => $student->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-15',
            'hora' => '09:00:00',
            'motivo' => 'Dolor de cabeza',
            'estado' => 'pendiente',
        ]);

        Cita::create([
            'user_id' => $otherStudent->id,
            'especialidad' => 'Odontología',
            'fecha' => '2026-12-16',
            'hora' => '10:00:00',
            'motivo' => 'Dolor dental',
            'estado' => 'pendiente',
        ]);

        $response = $this->actingAs($student)
            ->get(route('citas.index'));

        $response->assertOk();
        $response->assertViewIs('citas.index');
        $response->assertSee('Dolor de cabeza');
        $response->assertDontSee('Dolor dental');
    }

    public function test_medico_can_see_appointments_from_all_students(): void
    {
        $medico = User::factory()->create([
            'role' => 'medico',
        ]);

        $student1 = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $student2 = User::factory()->create([
            'role' => 'estudiante',
        ]);

        Cita::create([
            'user_id' => $student1->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-15',
            'hora' => '09:00:00',
            'motivo' => 'Dolor de cabeza',
            'estado' => 'pendiente',
        ]);

        Cita::create([
            'user_id' => $student2->id,
            'especialidad' => 'Odontología',
            'fecha' => '2026-12-16',
            'hora' => '10:00:00',
            'motivo' => 'Dolor dental',
            'estado' => 'pendiente',
        ]);

        $response = $this->actingAs($medico)
            ->get(route('citas.index'));

        $response->assertOk();
        $response->assertSee('Dolor de cabeza');
        $response->assertSee('Dolor dental');
    }


    public function test_student_can_register_an_appointment(): void
    {
        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $response = $this->actingAs($student)
            ->post(route('citas.store'), [
                'especialidad' => 'Medicina General',
                'fecha' => '2026-12-15',
                'hora' => '09:00',
                'motivo' => 'Dolor de cabeza frecuente',
            ]);

        $response->assertRedirect(route('citas.index'));

        $this->assertDatabaseHas('citas', [
            'user_id' => $student->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-15',
            'hora' => '09:00:00',
            'motivo' => 'Dolor de cabeza frecuente',
            'estado' => 'pendiente',
        ]);
    }

    public function test_student_cannot_register_appointment_with_past_date(): void
    {
        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $response = $this->actingAs($student)
            ->post(route('citas.store'), [
                'especialidad' => 'Medicina General',
                'fecha' => '2020-01-01',
                'hora' => '09:00',
                'motivo' => 'Dolor de cabeza frecuente',
            ]);

        $response->assertSessionHasErrors('fecha');

        $this->assertDatabaseMissing('citas', [
            'user_id' => $student->id,
            'fecha' => '2020-01-01',
        ]);
    }

    public function test_student_cannot_register_appointment_with_invalid_data(): void
    {
        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $response = $this->actingAs($student)
            ->post(route('citas.store'), [
                'especialidad' => 'Cardiología',
                'fecha' => '2026-12-15',
                'hora' => '25:90',
                'motivo' => 'abc',
            ]);

        $response->assertSessionHasErrors([
            'especialidad',
            'hora',
            'motivo',
        ]);

        $this->assertDatabaseCount('citas', 0);
    }

    public function test_student_cannot_book_an_occupied_schedule(): void
    {
        $student1 = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $student2 = User::factory()->create([
            'role' => 'estudiante',
        ]);

        Cita::create([
            'user_id' => $student1->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-15',
            'hora' => '09:00:00',
            'motivo' => 'Dolor de cabeza',
            'estado' => 'pendiente',
        ]);

        $response = $this->actingAs($student2)
            ->post(route('citas.store'), [
                'especialidad' => 'Medicina General',
                'fecha' => '2026-12-15',
                'hora' => '09:00',
                'motivo' => 'Dolor de estómago',
            ]);

        $response->assertSessionHasErrors('hora');

        $this->assertDatabaseCount('citas', 1);
    }


    public function test_student_can_cancel_own_pending_appointment(): void
    {
        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $cita = Cita::create([
            'user_id' => $student->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-15',
            'hora' => '09:00:00',
            'motivo' => 'Dolor de cabeza frecuente',
            'estado' => 'pendiente',
        ]);

        $response = $this->actingAs($student)
            ->patch(route('citas.estado', $cita), [
                'estado' => 'cancelada',
            ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('citas', [
            'id' => $cita->id,
            'estado' => 'cancelada',
        ]);
    }

    public function test_student_cannot_cancel_another_students_appointment(): void
    {
        $student1 = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $student2 = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $cita = Cita::create([
            'user_id' => $student1->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-15',
            'hora' => '09:00:00',
            'motivo' => 'Dolor de cabeza',
            'estado' => 'pendiente',
        ]);

        $response = $this->actingAs($student2)
            ->patch(route('citas.estado', $cita), [
                'estado' => 'cancelada',
            ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('citas', [
            'id' => $cita->id,
            'estado' => 'pendiente',
        ]);
    }

    public function test_student_cannot_confirm_or_mark_appointment_as_attended(): void
    {
        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $cita = Cita::create([
            'user_id' => $student->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-15',
            'hora' => '09:00:00',
            'motivo' => 'Dolor de cabeza',
            'estado' => 'pendiente',
        ]);

        foreach (['confirmada', 'atendida'] as $estado) {
            $response = $this->actingAs($student)
                ->patch(route('citas.estado', $cita), [
                    'estado' => $estado,
                ]);

            $response->assertForbidden();

            $this->assertDatabaseHas('citas', [
                'id' => $cita->id,
                'estado' => 'pendiente',
            ]);
        }
    }

    public function test_medico_can_change_appointment_status(): void
    {
        $medico = User::factory()->create([
            'role' => 'medico',
        ]);

        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $cita = Cita::create([
            'user_id' => $student->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-15',
            'hora' => '09:00:00',
            'motivo' => 'Dolor de cabeza',
            'estado' => 'pendiente',
        ]);

        $response = $this->actingAs($medico)
            ->patch(route('citas.estado', $cita), [
                'estado' => 'confirmada',
            ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('citas', [
            'id' => $cita->id,
            'estado' => 'confirmada',
        ]);
    }

    public function test_student_cannot_register_medical_diagnosis(): void
    {
        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $cita = Cita::create([
            'user_id' => $student->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-15',
            'hora' => '09:00:00',
            'motivo' => 'Dolor de cabeza',
            'estado' => 'pendiente',
        ]);

        $response = $this->actingAs($student)
            ->patch(route('citas.atender', $cita), [
                'diagnostico' => 'Migraña leve',
                'observaciones' => 'Reposo y seguimiento',
            ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('citas', [
            'id' => $cita->id,
            'estado' => 'pendiente',
            'diagnostico' => null,
        ]);
    }

    public function test_medico_can_register_diagnosis_and_observations(): void
    {
        $medico = User::factory()->create([
            'role' => 'medico',
        ]);

        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $cita = Cita::create([
            'user_id' => $student->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-15',
            'hora' => '09:00:00',
            'motivo' => 'Dolor de cabeza',
            'estado' => 'confirmada',
        ]);

        $response = $this->actingAs($medico)
            ->patch(route('citas.atender', $cita), [
                'diagnostico' => 'Migraña leve',
                'observaciones' => 'Reposo y seguimiento médico',
            ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('citas', [
            'id' => $cita->id,
            'diagnostico' => 'Migraña leve',
            'observaciones' => 'Reposo y seguimiento médico',
            'estado' => 'atendida',
        ]);

        $this->assertNotNull($cita->fresh()->atendida_en);
    }

    public function test_cancelled_appointment_cannot_be_attended(): void
    {
        $medico = User::factory()->create([
            'role' => 'medico',
        ]);

        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $cita = Cita::create([
            'user_id' => $student->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-15',
            'hora' => '09:00:00',
            'motivo' => 'Dolor de cabeza',
            'estado' => 'cancelada',
        ]);

        $response = $this->actingAs($medico)
            ->patch(route('citas.atender', $cita), [
                'diagnostico' => 'Migraña leve',
                'observaciones' => 'Reposo médico',
            ]);

        $response->assertSessionHasErrors('diagnostico');

        $this->assertDatabaseHas('citas', [
            'id' => $cita->id,
            'estado' => 'cancelada',
            'diagnostico' => null,
        ]);
    }


    public function test_student_cannot_modify_an_attended_appointment(): void
    {
        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $cita = Cita::create([
            'user_id' => $student->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-15',
            'hora' => '09:00:00',
            'motivo' => 'Dolor de cabeza',
            'estado' => 'atendida',
        ]);

        $response = $this->actingAs($student)
            ->patch(route('citas.estado', $cita), [
                'estado' => 'cancelada',
            ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('citas', [
            'id' => $cita->id,
            'estado' => 'atendida',
        ]);
    }

    public function test_student_cannot_cancel_a_confirmed_appointment(): void
    {
        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $cita = Cita::create([
            'user_id' => $student->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-15',
            'hora' => '09:00:00',
            'motivo' => 'Dolor de cabeza',
            'estado' => 'confirmada',
        ]);

        $response = $this->actingAs($student)
            ->patch(route('citas.estado', $cita), [
                'estado' => 'cancelada',
            ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('citas', [
            'id' => $cita->id,
            'estado' => 'confirmada',
        ]);
    }

    public function test_medico_cannot_modify_cancelled_appointment(): void
    {
        $medico = User::factory()->create([
            'role' => 'medico',
        ]);

        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $cita = Cita::create([
            'user_id' => $student->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-15',
            'hora' => '09:00:00',
            'motivo' => 'Dolor de cabeza',
            'estado' => 'cancelada',
        ]);

        $response = $this->actingAs($medico)
            ->patch(route('citas.estado', $cita), [
                'estado' => 'confirmada',
            ]);

        $response->assertSessionHasErrors('estado');

        $this->assertDatabaseHas('citas', [
            'id' => $cita->id,
            'estado' => 'cancelada',
        ]);
    }


    public function test_user_without_explicit_role_defaults_to_student_and_can_only_cancel_own_pending_appointment()
    {
        $usuario = User::factory()->create();

        // Recargar el usuario desde la base de datos.
        $usuario->refresh();

        $this->assertEquals('estudiante', $usuario->role);

        $otroUsuario = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $citaPropia = Cita::create([
            'user_id' => $usuario->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-20',
            'hora' => '09:00:00',
            'motivo' => 'Consulta propia',
            'estado' => 'pendiente',
        ]);

        $citaAjena = Cita::create([
            'user_id' => $otroUsuario->id,
            'especialidad' => 'Odontología',
            'fecha' => '2026-12-20',
            'hora' => '10:00:00',
            'motivo' => 'Consulta de otro estudiante',
            'estado' => 'pendiente',
        ]);

        $this->actingAs($usuario)
            ->get(route('citas.index'))
            ->assertOk()
            ->assertSee('Consulta propia')
            ->assertDontSee('Consulta de otro estudiante');

        $this->actingAs($usuario)
            ->patch(route('citas.estado', $citaPropia), [
                'estado' => 'cancelada',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('citas', [
            'id' => $citaPropia->id,
            'estado' => 'cancelada',
        ]);

        $this->assertDatabaseHas('citas', [
            'id' => $citaAjena->id,
            'estado' => 'pendiente',
        ]);
    }

    public function test_student_can_register_appointment_with_urgent_priority(): void
    {
        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $response = $this->actingAs($student)
            ->post(route('citas.store'), [
                'especialidad' => 'Medicina General',
                'fecha' => '2026-12-15',
                'hora' => '09:00',
                'motivo' => 'Dolor intenso de cabeza',
                'prioridad' => 'urgente',
            ]);

        $response->assertRedirect(route('citas.index'));

        $this->assertDatabaseHas('citas', [
            'user_id' => $student->id,
            'prioridad' => 'urgente',
            'estado' => 'pendiente',
        ]);
    }

    public function test_student_cannot_register_appointment_with_invalid_priority(): void
    {
        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $response = $this->actingAs($student)
            ->post(route('citas.store'), [
                'especialidad' => 'Medicina General',
                'fecha' => '2026-12-15',
                'hora' => '09:00',
                'motivo' => 'Dolor de cabeza frecuente',
                'prioridad' => 'critica',
            ]);

        $response->assertSessionHasErrors('prioridad');

        $this->assertDatabaseCount('citas', 0);
    }

    public function test_admin_cannot_register_medical_diagnosis(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $cita = Cita::create([
            'user_id' => $student->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-15',
            'hora' => '09:00:00',
            'motivo' => 'Dolor de cabeza',
            'estado' => 'confirmada',
        ]);

        $response = $this->actingAs($admin)
            ->patch(route('citas.atender', $cita), [
                'diagnostico' => 'Migraña leve',
                'observaciones' => 'Reposo y seguimiento',
            ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('citas', [
            'id' => $cita->id,
            'diagnostico' => null,
            'observaciones' => null,
            'estado' => 'confirmada',
        ]);
    }

    public function test_administrativo_can_see_appointment_reason_and_priority_without_clinical_data(): void
    {
        $administrativo = User::factory()->create([
            'role' => 'administrativo',
        ]);

        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        Cita::create([
            'user_id' => $student->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-15',
            'hora' => '09:00:00',
            'motivo' => 'Dolor intenso de cabeza',
            'prioridad' => 'urgente',
            'diagnostico' => 'Migraña diagnosticada',
            'observaciones' => 'Tratamiento médico reservado',
            'estado' => 'atendida',
        ]);

        $response = $this->actingAs($administrativo)
            ->get(route('citas.index'));

        $response->assertOk();
        $response->assertSee('Dolor intenso de cabeza');
        $response->assertSee('urgente');
        $response->assertDontSee('Migraña diagnosticada');
        $response->assertDontSee('Tratamiento médico reservado');
    }

    public function test_administrativo_cannot_cancel_urgent_appointment(): void
    {
        $administrativo = User::factory()->create([
            'role' => 'administrativo',
        ]);

        $student = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $cita = Cita::create([
            'user_id' => $student->id,
            'especialidad' => 'Medicina General',
            'fecha' => '2026-12-15',
            'hora' => '09:00:00',
            'motivo' => 'Dolor intenso de cabeza',
            'prioridad' => 'urgente',
            'estado' => 'pendiente',
        ]);

        $response = $this->actingAs($administrativo)
            ->patch(route('citas.estado', $cita), [
                'estado' => 'cancelada',
            ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('citas', [
            'id' => $cita->id,
            'estado' => 'pendiente',
        ]);
    }

    public function test_admin_cannot_access_appointments(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('citas.index'));

        $response->assertForbidden();
    }
}
