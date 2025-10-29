<?php

namespace App\Http\Controllers\Docente;

use App\Http\Controllers\Controller;
use App\Models\Horario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HorarioController extends Controller
{
    public function index(Request $request)
    {
        $horarios = Horario::with(['asignacion.docente.usuario', 'asignacion.grupo', 'asignacion.materia', 'aula'])
            ->whereHas('asignacion', function($query) {
                $query->where('cod_docente', Auth::user()->user_name);
            });

        if ($request->filled('dia')) {
            $horarios->where('dia', $request->dia);
        }

        $horarios = $horarios->orderBy('dia')
            ->orderBy('hora_inicio')
            ->paginate(10);

        return view('docente.horarios.index', compact('horarios'));
    }

    public function show(Horario $horario)
    {
        // Verificar que el horario pertenezca al docente
        if ($horario->asignacion->cod_docente !== Auth::user()->user_name) {
            abort(403, 'No está autorizado para ver este horario.');
        }

        return view('docente.horarios.show', compact('horario'));
    }
}