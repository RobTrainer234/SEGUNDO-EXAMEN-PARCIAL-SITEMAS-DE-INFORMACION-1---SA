<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materia;
use Illuminate\Http\Request;

class MateriaController extends Controller
{
    public function index()
    {
        $materias = Materia::paginate(10);
        return view('admin.materias.index', compact('materias'));
    }

    public function create()
    {
        return view('admin.materias.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'sigla' => 'required|string|max:10|unique:materia',
            'nombre' => 'required|string|max:100',
            'nivel' => 'required|integer',
            'creditos' => 'required|integer'
        ]);

        Materia::create($request->all());

        return redirect()->route('admin.materias.index')
            ->with('success', 'Materia creada exitosamente.');
    }

    public function edit(Materia $materia)
    {
        return view('admin.materias.form', compact('materia'));
    }

    public function update(Request $request, Materia $materia)
    {
        $request->validate([
            'sigla' => 'required|string|max:10|unique:materia,sigla,'.$materia->sigla.',sigla',
            'nombre' => 'required|string|max:100',
            'nivel' => 'required|integer',
            'creditos' => 'required|integer'
        ]);

        $materia->update($request->all());

        return redirect()->route('admin.materias.index')
            ->with('success', 'Materia actualizada exitosamente.');
    }

    public function destroy(Materia $materia)
    {
        try {
            $materia->delete();
            return redirect()->route('admin.materias.index')
                ->with('success', 'Materia eliminada exitosamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'No se puede eliminar esta materia porque está siendo utilizada.');
        }
    }
}