<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'especialidad',
        'fecha',
        'hora',
        'motivo',
        'prioridad',
        'diagnostico',
        'observaciones',
        'estado',
        'atendida_en',
    ];

    protected $casts = [
        'atendida_en' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
