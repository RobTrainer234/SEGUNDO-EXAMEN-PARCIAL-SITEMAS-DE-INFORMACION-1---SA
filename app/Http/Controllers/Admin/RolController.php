<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RolController extends Controller
{
    public function index()
    {
        $roles = Rol::paginate(10);
        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        return view('admin.roles.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|unique:roles,nombre'
        ]);

        Rol::create($request->all());

        return redirect()->route('admin.roles.index')
            ->with('success', 'Rol creado exitosamente.');
    }

    public function edit(Rol $role)
    {
        return view('admin.roles.form', compact('role'));
    }

    public function update(Request $request, Rol $role)
    {
        $request->validate([
            'nombre' => 'required|unique:roles,nombre,' . $role->id
        ]);

        $role->update($request->all());

        return redirect()->route('admin.roles.index')
            ->with('success', 'Rol actualizado exitosamente.');
    }

    public function destroy(Rol $role)
    {
        $role->delete();
        return redirect()->route('admin.roles.index')
            ->with('success', 'Rol eliminado exitosamente.');
    }
}