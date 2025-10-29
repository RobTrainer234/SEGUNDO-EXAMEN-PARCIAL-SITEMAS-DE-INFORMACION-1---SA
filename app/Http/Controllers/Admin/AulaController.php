<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Infraestructura;
use App\Models\Tipo;
use Illuminate\Http\Request;

class AulaController extends Controller
{
    /**
     * CASO DE USO 3: Gestión de Aulas - Listar Aulas
     * Esta función permite ver todas las aulas registradas en el sistema,
     * mostrando su información básica como número, capacidad y tipo.
     */
    public function index()
    {
        $aulas = Infraestructura::with('tipo')->paginate(10);
        return view('admin.aulas.index', compact('aulas'));
    }

    public function create()
    {
        $tipos = Tipo::all();
        return view('admin.aulas.form', compact('tipos'));
    }

    /**
     * CASO DE USO 4: Gestión de Aulas - Crear Aula
     * Esta función permite registrar una nueva aula en el sistema,
     * especificando sus características como nombre, número, capacidad y tipo.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'numero' => 'required|string|max:10|unique:infraestructura',
            'piso' => 'required|integer',
            'capacidad' => 'required|integer|min:1',
            'id_tipo' => 'required|exists:tipo,id_tipo'
        ]);

        Infraestructura::create($request->all());

        return redirect()->route('admin.aulas.index')
            ->with('success', 'Aula creada exitosamente.');
    }

    public function edit(Infraestructura $aula)
    {
        $tipos = Tipo::all();
        return view('admin.aulas.form', compact('aula', 'tipos'));
    }

    public function update(Request $request, Infraestructura $aula)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'numero' => 'required|string|max:10|unique:infraestructura,numero,'.$aula->id_infraestructura.',id_infraestructura',
            'piso' => 'required|integer',
            'capacidad' => 'required|integer|min:1',
            'id_tipo' => 'required|exists:tipo,id_tipo'
        ]);

        $aula->update($request->all());

        return redirect()->route('admin.aulas.index')
            ->with('success', 'Aula actualizada exitosamente.');
    }

    public function destroy(Infraestructura $aula)
    {
        try {
            $aula->delete();
            return redirect()->route('admin.aulas.index')
                ->with('success', 'Aula eliminada exitosamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'No se puede eliminar esta aula porque está siendo utilizada.');
        }
    }
}