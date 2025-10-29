<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grupo;
use App\Models\Materia;
use App\Models\Docente;
use Illuminate\Http\Request;

class GrupoController extends Controller
{
    public function index()
    {
        $grupos = Grupo::with(['materia', 'docente.usuario'])->paginate(10);
        return view('admin.grupos.index', compact('grupos'));
    }

    public function create()
    {
        $materias = Materia::all();
        $docentes = Docente::with('usuario')->get();
        return view('admin.grupos.form', compact('materias', 'docentes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero' => 'required|integer',
            'sigla_materia' => 'required|exists:materia,sigla',
            'cod_docente' => 'required|exists:docente,cod_docente',
            'cupo' => 'required|integer|min:1'
        ]);

        Grupo::create($request->all());

        return redirect()->route('admin.grupos.index')
            ->with('success', 'Grupo creado exitosamente.');
    }

    public function edit(Grupo $grupo)
    {
        $materias = Materia::all();
        $docentes = Docente::with('usuario')->get();
        return view('admin.grupos.form', compact('grupo', 'materias', 'docentes'));
    }

    public function update(Request $request, Grupo $grupo)
    {
        $request->validate([
            'numero' => 'required|integer',
            'sigla_materia' => 'required|exists:materia,sigla',
            'cod_docente' => 'required|exists:docente,cod_docente',
            'cupo' => 'required|integer|min:1'
        ]);

        $grupo->update($request->all());

        return redirect()->route('admin.grupos.index')
            ->with('success', 'Grupo actualizado exitosamente.');
    }

    public function destroy(Grupo $grupo)
    {
        try {
            $grupo->delete();
            return redirect()->route('admin.grupos.index')
                ->with('success', 'Grupo eliminado exitosamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'No se puede eliminar este grupo porque está siendo utilizado.');
        }
    }
}