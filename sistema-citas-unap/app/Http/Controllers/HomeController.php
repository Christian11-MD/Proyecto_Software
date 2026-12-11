<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cita;
use App\Models\User;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $data = [];

        if ($user->role === 'estudiante') {
            $data['citasPendientes'] = Cita::where('user_id', $user->id)->where('estado', 'pendiente')->count();
            $data['citasConfirmadas'] = Cita::where('user_id', $user->id)->where('estado', 'confirmada')->count();
            $data['citasAtendidas'] = Cita::where('user_id', $user->id)->where('estado', 'atendida')->count();
        } elseif ($user->role === 'medico') {
            $data['citasPendientes'] = Cita::where('medico_id', $user->id)->where('estado', 'pendiente')->count();
            $data['citasConfirmadas'] = Cita::where('medico_id', $user->id)->where('estado', 'confirmada')->count();
            $data['citasAtendidas'] = Cita::where('medico_id', $user->id)->where('estado', 'atendida')->count();
        } else {
            $data['citasPendientes'] = Cita::where('estado', 'pendiente')->count();
            $data['citasConfirmadas'] = Cita::where('estado', 'confirmada')->count();
            $data['citasAtendidas'] = Cita::where('estado', 'atendida')->count();
            $data['totalPacientes'] = User::where('role', 'estudiante')->count();
        }

        return view('home', compact('data'));
    }
}
