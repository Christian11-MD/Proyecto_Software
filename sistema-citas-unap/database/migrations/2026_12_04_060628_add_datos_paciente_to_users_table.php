<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'dni')) {
                $table->string('dni', 8)->nullable()->unique()->after('email');
            }
            if (!Schema::hasColumn('users', 'codigo_universitario')) {
                $table->string('codigo_universitario', 15)->nullable()->unique()->after('dni');
            }
            if (!Schema::hasColumn('users', 'telefono')) {
                $table->string('telefono', 15)->nullable()->after('codigo_universitario');
            }
            if (!Schema::hasColumn('users', 'fecha_nacimiento')) {
                $table->date('fecha_nacimiento')->nullable()->after('telefono');
            }
            if (!Schema::hasColumn('users', 'escuela_profesional')) {
                $table->string('escuela_profesional', 120)->nullable()->after('fecha_nacimiento');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columnas = array_filter([
                'dni',
                'codigo_universitario',
                'telefono',
                'fecha_nacimiento',
                'escuela_profesional',
            ], fn ($col) => Schema::hasColumn('users', $col));

            if (!empty($columnas)) {
                $table->dropColumn($columnas);
            }
        });
    }
};
