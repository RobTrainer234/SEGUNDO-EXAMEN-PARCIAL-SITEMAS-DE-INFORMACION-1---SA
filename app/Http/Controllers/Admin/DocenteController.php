<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Docente;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DocenteController extends Controller
{
    public function index()
    {
        $docentes = Docente::with('usuario')->paginate(10);
        return view('admin.docentes.index', compact('docentes'));
    }

    public function create()
    {
        return view('admin.docentes.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:60',
            'apellido' => 'required|string|max:60',
            'ci' => 'required|string|max:20|unique:usuario',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'required|email|max:100|unique:usuario',
            'direccion' => 'nullable|string|max:100',
            'sexo' => 'required|in:M,F',
            'especialidad' => 'required|string|max:100',
            'fecha_contrato' => 'required|date',
            'user_name' => 'required|string|max:50|unique:usuario',
            'password' => 'required|string|min:6',
        ]);

        DB::beginTransaction();
        try {
            $usuario = User::create([
                'nombre' => $request->nombre,
                'apellido' => $request->apellido,
                'ci' => $request->ci,
                'telefono' => $request->telefono,
                'correo' => $request->correo,
                'direccion' => $request->direccion,
                'sexo' => $request->sexo,
                'user_name' => $request->user_name,
                'password' => Hash::make($request->password),
                'activo' => true
            ]);

            Docente::create([
                'id_usuario' => $usuario->id,
                'especialidad' => $request->especialidad,
                'fecha_contrato' => $request->fecha_contrato
            ]);

            DB::commit();
            return redirect()->route('admin.docentes.index')
                ->with('success', 'Docente creado exitosamente.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Error al crear el docente.');
        }
    }

    public function edit(Docente $docente)
    {
        $docente->load('usuario');
        return view('admin.docentes.form', compact('docente'));
    }

    public function update(Request $request, Docente $docente)
    {
        $request->validate([
            'nombre' => 'required|string|max:60',
            'apellido' => 'required|string|max:60',
            'ci' => 'required|string|max:20|unique:usuario,ci,'.$docente->id_usuario,
            'telefono' => 'nullable|string|max:20',
            'correo' => 'required|email|max:100|unique:usuario,correo,'.$docente->id_usuario,
            'direccion' => 'nullable|string|max:100',
            'sexo' => 'required|in:M,F',
            'especialidad' => 'required|string|max:100',
            'fecha_contrato' => 'required|date',
            'user_name' => 'required|string|max:50|unique:usuario,user_name,'.$docente->id_usuario,
            'password' => 'nullable|string|min:6',
        ]);

        DB::beginTransaction();
        try {
            $usuario = $docente->usuario;
            $usuario->update([
                'nombre' => $request->nombre,
                'apellido' => $request->apellido,
                'ci' => $request->ci,
                'telefono' => $request->telefono,
                'correo' => $request->correo,
                'direccion' => $request->direccion,
                'sexo' => $request->sexo,
                'user_name' => $request->user_name,
            ]);

            if ($request->filled('password')) {
                $usuario->password = Hash::make($request->password);
                $usuario->save();
            }

            $docente->update([
                'especialidad' => $request->especialidad,
                'fecha_contrato' => $request->fecha_contrato
            ]);

            DB::commit();
            return redirect()->route('admin.docentes.index')
                ->with('success', 'Docente actualizado exitosamente.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Error al actualizar el docente.');
        }
    }

    public function destroy(Docente $docente)
    {
        try {
            $docente->usuario->update(['activo' => false]);
            return redirect()->route('admin.docentes.index')
                ->with('success', 'Docente desactivado exitosamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al desactivar el docente.');
        }
    }
}