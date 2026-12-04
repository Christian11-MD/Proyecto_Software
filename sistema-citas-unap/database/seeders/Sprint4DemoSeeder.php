<?php

namespace Database\Seeders;

use App\Models\Cita;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class Sprint4DemoSeeder extends Seeder
{
    public function run(): void
    {
        $paciente1 = User::updateOrCreate(
            ['email' => 'juan.perez@est.unap.edu.pe'],
            [
                'name' => 'Juan Carlos Pérez Quispe',
                'password' => Hash::make('Estudiante123'),
                'role' => 'estudiante',
                'dni' => '71234567',
                'codigo_universitario' => '228101',
                'telefono' => '951234567',
                'fecha_nacimiento' => '2003-05-14',
                'escuela_profesional' => 'Ingeniería de Sistemas',
            ]
        );

        $paciente2 = User::updateOrCreate(
            ['email' => 'maria.condori@est.unap.edu.pe'],
            [
                'name' => 'María Elena Condori Mamani',
                'password' => Hash::make('Estudiante123'),
                'role' => 'estudiante',
                'dni' => '72345678',
                'codigo_universitario' => '228205',
                'telefono' => '952345678',
                'fecha_nacimiento' => '2004-08-22',
                'escuela_profesional' => 'Turismo',
            ]
        );

        Cita::firstOrCreate(
            [
                'user_id' => $paciente1->id,
                'fecha' => now()->subDays(10)->toDateString(),
                'hora' => '09:00',
            ],
            [
                'especialidad' => 'Medicina General',
                'motivo' => 'Dolor de garganta y malestar general',
                'estado' => 'atendida',
                'diagnostico' => 'Faringitis aguda leve',
                'observaciones' => 'Reposo relativo, hidratación abundante y control en 5 días si persiste fiebre.',
                'atendida_en' => now()->subDays(10)->setTime(9, 25),
            ]
        );

        Cita::firstOrCreate(
            [
                'user_id' => $paciente1->id,
                'fecha' => now()->subDays(3)->toDateString(),
                'hora' => '10:30',
            ],
            [
                'especialidad' => 'Odontología',
                'motivo' => 'Evaluación preventiva y limpieza dental',
                'estado' => 'atendida',
                'diagnostico' => 'Gingivitis leve localizada',
                'observaciones' => 'Profilaxis realizada. Se recomienda técnica de cepillado suave.',
                'atendida_en' => now()->subDays(3)->setTime(11, 0),
            ]
        );

        Cita::firstOrCreate(
            [
                'user_id' => $paciente2->id,
                'fecha' => now()->addDays(2)->toDateString(),
                'hora' => '08:30',
            ],
            [
                'especialidad' => 'Psicología',
                'motivo' => 'Orientación vocacional y manejo de estrés académico',
                'estado' => 'confirmada',
            ]
        );
    }
}
