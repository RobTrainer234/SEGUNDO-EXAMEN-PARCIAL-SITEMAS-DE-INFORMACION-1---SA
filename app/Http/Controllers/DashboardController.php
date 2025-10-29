<?php

namespace App\Http\Controllers;

use App\Models\Docente;
use App\Models\Materia;
use App\Models\Grupo;
use App\Models\Infraestructura;
use App\Models\Horario;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [];
        
        if (Auth::user()->roles()->where('nombre', 'Admin')->exists()) {
            $data = [
                'totalDocentes' => Docente::count(),
                'totalMaterias' => Materia::count(),
                'totalGrupos' => Grupo::count(),
                'totalAulas' => Infraestructura::count(),
            ];
        }

        if (Auth::user()->roles()->where('nombre', 'Docente')->exists()) {
            $data['horariosHoy'] = Horario::with(['asignacion.materia', 'asignacion.grupo', 'aula'])
                ->whereHas('asignacion', function($query) {
                    $query->where('cod_docente', Auth::user()->user_name);
                })
                ->where('dia', Carbon::now()->locale('es')->isoFormat('dddd'))
                ->orderBy('hora_inicio')
                ->get();
        }

        return view('dashboard', $data);
    }
}