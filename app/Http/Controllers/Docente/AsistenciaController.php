<?php

namespace App\Http\Controllers\Docente;

use App\Http\Controllers\Controller;
use App\Models\Asistencia;
use App\Models\DocenteGrupoMateria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AsistenciaController extends Controller
{
    /**
     * CASO DE USO 7: Gestión de Asistencias - Listar Asistencias
     * Esta función permite a los docentes ver el registro de asistencias
     * de sus materias y grupos asignados, con filtros por fecha y grupo.
     */
    public function index(Request $request)
    {
        $asignaciones = DocenteGrupoMateria::with(['grupo', 'materia'])
            ->where('cod_docente', Auth::user()->user_name)
            ->get();

        $asistencias = Asistencia::with(['asignacion.grupo', 'asignacion.materia'])
            ->whereHas('asignacion', function($query) {
                $query->where('cod_docente', Auth::user()->user_name);
            });

        if ($request->filled('fecha')) {
            $asistencias->whereDate('fecha', $request->fecha);
        }

        if ($request->filled('grupo')) {
            $asistencias->whereHas('asignacion', function($query) use ($request) {
                $query->where('id_grupo', $request->grupo);
            });
        }

        $asistencias = $asistencias->orderBy('fecha', 'desc')->paginate(10);

        return view('docente.asistencias.index', compact('asistencias', 'asignaciones'));
    }

    public function create()
    {
        $asignaciones = DocenteGrupoMateria::with(['grupo', 'materia'])
            ->where('cod_docente', Auth::user()->user_name)
            ->get();
            
        return view('docente.asistencias.create', compact('asignaciones'));
    }

    /**
     * CASO DE USO 8: Gestión de Asistencias - Registrar Asistencia
     * Esta función permite a los docentes registrar la asistencia de los estudiantes
     * en sus materias asignadas, especificando la fecha y el estado (Presente/Ausente/Justificado).
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_asignacion' => 'required|exists:docente_grupo_materia,id_asignacion',
            'fecha' => 'required|date',
            'estado' => 'required|in:Presente,Ausente,Justificado',
            'observaciones' => 'nullable|string|max:255'
        ]);

        // Verificar que la asignación pertenezca al docente
        $asignacion = DocenteGrupoMateria::where('id_asignacion', $request->id_asignacion)
            ->where('cod_docente', Auth::user()->user_name)
            ->firstOrFail();

        Asistencia::create($request->all());

        return redirect()->route('docente.asistencias.index')
            ->with('success', 'Asistencia registrada exitosamente.');
    }

    public function edit(Asistencia $asistencia)
    {
        // Verificar que la asistencia pertenezca a una asignación del docente
        if ($asistencia->asignacion->cod_docente !== Auth::user()->user_name) {
            abort(403, 'No tienes permiso para editar esta asistencia.');
        }

        $asignaciones = DocenteGrupoMateria::with(['grupo', 'materia'])
            ->where('cod_docente', Auth::user()->user_name)
            ->get();

        return view('docente.asistencias.edit', compact('asistencia', 'asignaciones'));
    }

    /**
     * CASO DE USO 9: Gestión de Asistencias - Modificar Asistencia
     * Esta función permite a los docentes modificar un registro de asistencia existente,
     * pudiendo actualizar el estado y las observaciones.
     */
    public function update(Request $request, Asistencia $asistencia)
    {
        // Verificar que la asistencia pertenezca a una asignación del docente
        if ($asistencia->asignacion->cod_docente !== Auth::user()->user_name) {
            abort(403, 'No tienes permiso para editar esta asistencia.');
        }

        $request->validate([
            'id_asignacion' => 'required|exists:docente_grupo_materia,id_asignacion',
            'fecha' => 'required|date',
            'estado' => 'required|in:Presente,Ausente,Justificado',
            'observaciones' => 'nullable|string|max:255'
        ]);

        $asistencia->update($request->all());

        return redirect()->route('docente.asistencias.index')
            ->with('success', 'Asistencia actualizada exitosamente.');
    }

    public function destroy(Asistencia $asistencia)
    {
        // Verificar que la asistencia pertenezca a una asignación del docente
        if ($asistencia->asignacion->cod_docente !== Auth::user()->user_name) {
            abort(403, 'No tienes permiso para eliminar esta asistencia.');
        }

        $asistencia->delete();

        return redirect()->route('docente.asistencias.index')
            ->with('success', 'Asistencia eliminada exitosamente.');
    }
}