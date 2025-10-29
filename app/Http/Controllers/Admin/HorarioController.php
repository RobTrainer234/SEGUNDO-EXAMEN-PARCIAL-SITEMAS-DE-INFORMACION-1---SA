<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Horario;
use App\Models\DocenteGrupoMateria;
use App\Models\Infraestructura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HorarioController extends Controller
{
    /**
     * CASO DE USO 5: Gestión de Horarios - Listar Horarios
     * Esta función permite ver todos los horarios programados,
     * con filtros por grupo, docente y día de la semana.
     */
    public function index(Request $request)
    {
        $query = Horario::with(['asignacion.docente.usuario', 'asignacion.grupo', 'asignacion.materia', 'aula']);

        if ($request->filled('grupo')) {
            $query->whereHas('asignacion', function($q) use ($request) {
                $q->where('id_grupo', $request->grupo);
            });
        }

        if ($request->filled('docente')) {
            $query->whereHas('asignacion', function($q) use ($request) {
                $q->where('cod_docente', $request->docente);
            });
        }

        if ($request->filled('dia')) {
            $query->where('dia', $request->dia);
        }

        $horarios = $query->paginate(10);
        
        return view('admin.horarios.index', compact('horarios'));
    }

    public function create()
    {
        $asignaciones = DocenteGrupoMateria::with(['docente.usuario', 'grupo', 'materia'])->get();
        $aulas = Infraestructura::all();
        return view('admin.horarios.form', compact('asignaciones', 'aulas'));
    }

    /**
     * CASO DE USO 6: Gestión de Horarios - Crear Horario
     * Esta función permite crear un nuevo horario, verificando que no existan cruces
     * de horarios para el aula, docente o grupo asignado.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_asignacion' => 'required|exists:docente_grupo_materia,id_asignacion',
            'id_infraestructura' => 'required|exists:infraestructura,id_infraestructura',
            'dia' => 'required|in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio'
        ]);

        // Verificar cruces de horarios
        if ($this->verificarCruce($request)) {
            return back()->with('error', 'Existe un cruce de horarios.');
        }

        Horario::create($request->all());

        return redirect()->route('admin.horarios.index')
            ->with('success', 'Horario creado exitosamente.');
    }

    public function edit(Horario $horario)
    {
        $asignaciones = DocenteGrupoMateria::with(['docente.usuario', 'grupo', 'materia'])->get();
        $aulas = Infraestructura::all();
        return view('admin.horarios.form', compact('horario', 'asignaciones', 'aulas'));
    }

    public function update(Request $request, Horario $horario)
    {
        $request->validate([
            'id_asignacion' => 'required|exists:docente_grupo_materia,id_asignacion',
            'id_infraestructura' => 'required|exists:infraestructura,id_infraestructura',
            'dia' => 'required|in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio'
        ]);

        // Verificar cruces de horarios excluyendo el horario actual
        if ($this->verificarCruce($request, $horario->id_horario)) {
            return back()->with('error', 'Existe un cruce de horarios.');
        }

        $horario->update($request->all());

        return redirect()->route('admin.horarios.index')
            ->with('success', 'Horario actualizado exitosamente.');
    }

    public function destroy(Horario $horario)
    {
        $horario->delete();
        return redirect()->route('admin.horarios.index')
            ->with('success', 'Horario eliminado exitosamente.');
    }

    public function verificarCruce(Request $request, $horario_id = null)
    {
        $query = Horario::where('dia', $request->dia)
            ->where(function($q) use ($request) {
                $q->whereBetween('hora_inicio', [$request->hora_inicio, $request->hora_fin])
                    ->orWhereBetween('hora_fin', [$request->hora_inicio, $request->hora_fin])
                    ->orWhere(function($q) use ($request) {
                        $q->where('hora_inicio', '<=', $request->hora_inicio)
                            ->where('hora_fin', '>=', $request->hora_fin);
                    });
            });

        // Excluir el horario actual en caso de edición
        if ($horario_id) {
            $query->where('id_horario', '!=', $horario_id);
        }

        // Verificar cruce de aula
        $cruceAula = clone $query;
        if ($cruceAula->where('id_infraestructura', $request->id_infraestructura)->exists()) {
            return true;
        }

        // Verificar cruce de docente
        $cruceDocente = clone $query;
        if ($cruceDocente->whereHas('asignacion', function($q) use ($request) {
            $q->where('cod_docente', function($sq) use ($request) {
                $sq->select('cod_docente')
                    ->from('docente_grupo_materia')
                    ->where('id_asignacion', $request->id_asignacion);
            });
        })->exists()) {
            return true;
        }

        // Verificar cruce de grupo
        $cruceGrupo = clone $query;
        if ($cruceGrupo->whereHas('asignacion', function($q) use ($request) {
            $q->where('id_grupo', function($sq) use ($request) {
                $sq->select('id_grupo')
                    ->from('docente_grupo_materia')
                    ->where('id_asignacion', $request->id_asignacion);
            });
        })->exists()) {
            return true;
        }

        return false;
    }
}