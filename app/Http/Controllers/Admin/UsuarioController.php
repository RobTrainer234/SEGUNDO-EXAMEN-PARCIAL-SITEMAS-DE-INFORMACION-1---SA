<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    /**
     * Constructor
     */
    public function __construct()
    {
        // Los middlewares están definidos en las rutas, no es necesario aquí
    }

    /**
     * CASO DE USO 1: Gestión de Usuarios - Listar Usuarios
     * Esta función permite ver la lista completa de usuarios registrados en el sistema,
     * mostrando sus datos principales y roles asignados.
     */
    public function index()
    {
        $usuarios = Usuario::with('roles')->paginate(10);
        return view('admin.usuarios.index', compact('usuarios'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.usuarios.create', compact('roles'));
    }

    /**
     * CASO DE USO 2: Gestión de Usuarios - Crear Usuario
     * Esta función permite crear un nuevo usuario en el sistema,
     * asignándole sus datos personales, credenciales y roles correspondientes.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:60',
            'apellido' => 'required|string|max:60',
            'telefono' => 'nullable|string|max:20',
            'sexo' => 'required|in:M,F',
            'correo' => 'required|email|unique:usuario,correo',
            'ci' => 'required|string|max:20|unique:usuario,ci',
            'direccion' => 'nullable|string|max:100',
            'user_name' => 'required|string|max:50|unique:usuario,user_name',
            'password' => 'required|string|min:6',
            'roles' => 'required|array|exists:roles,id_rol'
        ]);

        $usuario = Usuario::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'telefono' => $request->telefono,
            'sexo' => $request->sexo,
            'correo' => $request->correo,
            'ci' => $request->ci,
            'direccion' => $request->direccion,
            'user_name' => $request->user_name,
            'password' => Hash::make($request->password),
            'activo' => true
        ]);

        $usuario->roles()->attach($request->roles);

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario creado exitosamente');
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit(Usuario $usuario)
    {
        $roles = Role::all();
        $usuario->load('roles');
        return view('admin.usuarios.edit', compact('usuario', 'roles'));
    }

    /**
     * Actualizar usuario
     */
    public function update(Request $request, Usuario $usuario)
    {
        $request->validate([
            'nombre' => 'required|string|max:60',
            'apellido' => 'required|string|max:60',
            'telefono' => 'nullable|string|max:20',
            'sexo' => 'required|in:M,F',
            'correo' => ['required', 'email', Rule::unique('usuario')->ignore($usuario->id)],
            'ci' => ['required', 'string', 'max:20', Rule::unique('usuario')->ignore($usuario->id)],
            'direccion' => 'nullable|string|max:100',
            'user_name' => ['required', 'string', 'max:50', Rule::unique('usuario')->ignore($usuario->id)],
            'password' => 'nullable|string|min:6',
            'roles' => 'required|array|exists:roles,id_rol'
        ]);

        $usuario->update([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'telefono' => $request->telefono,
            'sexo' => $request->sexo,
            'correo' => $request->correo,
            'ci' => $request->ci,
            'direccion' => $request->direccion,
            'user_name' => $request->user_name
        ]);

        if ($request->filled('password')) {
            $usuario->update(['password' => Hash::make($request->password)]);
        }

        $usuario->roles()->sync($request->roles);

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario actualizado exitosamente');
    }

    /**
     * Alternar estado activo/inactivo
     */
    public function toggleActive(Usuario $usuario)
    {
        $usuario->update(['activo' => !$usuario->activo]);
        $estado = $usuario->activo ? 'activado' : 'desactivado';
        
        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', "Usuario {$estado} exitosamente");
    }
}