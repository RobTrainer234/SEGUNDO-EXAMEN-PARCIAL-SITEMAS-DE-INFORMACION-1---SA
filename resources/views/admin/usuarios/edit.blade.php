@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Editar Usuario</h2>
        <a href="{{ route('admin.usuarios.index') }}" 
           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Volver
        </a>
    </div>

    <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <form action="{{ route('admin.usuarios.update', $usuario) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nombre -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="nombre">
                        Nombre
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('nombre') border-red-500 @enderror"
                           id="nombre"
                           type="text"
                           name="nombre"
                           value="{{ old('nombre', $usuario->nombre) }}"
                           required>
                    @error('nombre')
                        <p class="text-red-500 text-xs italic">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Apellido -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="apellido">
                        Apellido
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('apellido') border-red-500 @enderror"
                           id="apellido"
                           type="text"
                           name="apellido"
                           value="{{ old('apellido', $usuario->apellido) }}"
                           required>
                    @error('apellido')
                        <p class="text-red-500 text-xs italic">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Teléfono -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="telefono">
                        Teléfono
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('telefono') border-red-500 @enderror"
                           id="telefono"
                           type="text"
                           name="telefono"
                           value="{{ old('telefono', $usuario->telefono) }}">
                    @error('telefono')
                        <p class="text-red-500 text-xs italic">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Sexo -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="sexo">
                        Sexo
                    </label>
                    <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('sexo') border-red-500 @enderror"
                            id="sexo"
                            name="sexo"
                            required>
                        <option value="">Seleccione...</option>
                        <option value="M" {{ old('sexo', $usuario->sexo) == 'M' ? 'selected' : '' }}>Masculino</option>
                        <option value="F" {{ old('sexo', $usuario->sexo) == 'F' ? 'selected' : '' }}>Femenino</option>
                    </select>
                    @error('sexo')
                        <p class="text-red-500 text-xs italic">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Correo -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="correo">
                        Correo Electrónico
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('correo') border-red-500 @enderror"
                           id="correo"
                           type="email"
                           name="correo"
                           value="{{ old('correo', $usuario->correo) }}"
                           required>
                    @error('correo')
                        <p class="text-red-500 text-xs italic">{{ $message }}</p>
                    @enderror
                </div>

                <!-- CI -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="ci">
                        CI
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('ci') border-red-500 @enderror"
                           id="ci"
                           type="text"
                           name="ci"
                           value="{{ old('ci', $usuario->ci) }}"
                           required>
                    @error('ci')
                        <p class="text-red-500 text-xs italic">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Dirección -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="direccion">
                        Dirección
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('direccion') border-red-500 @enderror"
                           id="direccion"
                           type="text"
                           name="direccion"
                           value="{{ old('direccion', $usuario->direccion) }}">
                    @error('direccion')
                        <p class="text-red-500 text-xs italic">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nombre de Usuario -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="user_name">
                        Nombre de Usuario
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('user_name') border-red-500 @enderror"
                           id="user_name"
                           type="text"
                           name="user_name"
                           value="{{ old('user_name', $usuario->user_name) }}"
                           required>
                    @error('user_name')
                        <p class="text-red-500 text-xs italic">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contraseña -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="password">
                        Contraseña
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('password') border-red-500 @enderror"
                           id="password"
                           type="password"
                           name="password"
                           placeholder="Dejar en blanco para mantener la actual">
                    @error('password')
                        <p class="text-red-500 text-xs italic">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Roles -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Roles
                    </label>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($roles as $rol)
                            <div>
                                <label class="inline-flex items-center">
                                    <input type="checkbox"
                                           name="roles[]"
                                           value="{{ $rol->id_rol }}"
                                           class="form-checkbox h-5 w-5 text-blue-600"
                                           {{ in_array($rol->id_rol, old('roles', $usuario->roles->pluck('id_rol')->toArray())) ? 'checked' : '' }}>
                                    <span class="ml-2">{{ $rol->nombre }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @error('roles')
                        <p class="text-red-500 text-xs italic">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end mt-6">
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                        type="submit">
                    Actualizar Usuario
                </button>
            </div>
        </form>
    </div>
</div>
@endsection