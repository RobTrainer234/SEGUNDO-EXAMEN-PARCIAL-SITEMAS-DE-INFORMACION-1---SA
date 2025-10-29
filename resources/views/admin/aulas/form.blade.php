<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($aula) ? 'Editar Aula' : 'Agregar Aula' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ isset($aula) ? route('admin.aulas.update', $aula) : route('admin.aulas.store') }}" class="space-y-6">
                        @csrf
                        @if(isset($aula))
                            @method('PUT')
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nombre -->
                            <div>
                                <label for="nombre" class="block text-sm font-medium text-gray-700">Nombre</label>
                                <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $aula->nombre ?? '') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('nombre')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Número -->
                            <div>
                                <label for="numero" class="block text-sm font-medium text-gray-700">Número</label>
                                <input type="text" name="numero" id="numero" value="{{ old('numero', $aula->numero ?? '') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('numero')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Tipo -->
                            <div>
                                <label for="tipo" class="block text-sm font-medium text-gray-700">Tipo</label>
                                <select name="tipo" id="tipo" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="">Seleccionar tipo</option>
                                    <option value="aula" {{ old('tipo', $aula->tipo ?? '') == 'aula' ? 'selected' : '' }}>Aula</option>
                                    <option value="laboratorio" {{ old('tipo', $aula->tipo ?? '') == 'laboratorio' ? 'selected' : '' }}>Laboratorio</option>
                                    <option value="auditorio" {{ old('tipo', $aula->tipo ?? '') == 'auditorio' ? 'selected' : '' }}>Auditorio</option>
                                </select>
                                @error('tipo')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Capacidad -->
                            <div>
                                <label for="capacidad" class="block text-sm font-medium text-gray-700">Capacidad</label>
                                <input type="number" name="capacidad" id="capacidad" min="1" value="{{ old('capacidad', $aula->capacidad ?? '') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('capacidad')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Edificio -->
                            <div>
                                <label for="edificio" class="block text-sm font-medium text-gray-700">Edificio</label>
                                <input type="text" name="edificio" id="edificio" value="{{ old('edificio', $aula->edificio ?? '') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('edificio')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Piso -->
                            <div>
                                <label for="piso" class="block text-sm font-medium text-gray-700">Piso</label>
                                <input type="number" name="piso" id="piso" min="0" value="{{ old('piso', $aula->piso ?? '') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('piso')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Características -->
                        <div>
                            <label for="caracteristicas" class="block text-sm font-medium text-gray-700">Características</label>
                            <textarea name="caracteristicas" id="caracteristicas" rows="3" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('caracteristicas', $aula->caracteristicas ?? '') }}</textarea>
                            @error('caracteristicas')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Estado -->
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-700">Estado</label>
                            <div class="mt-2">
                                <div class="flex items-center">
                                    <input type="radio" name="activo" id="activo_1" value="1" 
                                        class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300"
                                        {{ !isset($aula) || old('activo', $aula->activo ?? true) ? 'checked' : '' }}>
                                    <label for="activo_1" class="ml-3 block text-sm font-medium text-gray-700">
                                        Disponible
                                    </label>
                                </div>
                                <div class="flex items-center mt-2">
                                    <input type="radio" name="activo" id="activo_0" value="0" 
                                        class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300"
                                        {{ isset($aula) && !old('activo', $aula->activo) ? 'checked' : '' }}>
                                    <label for="activo_0" class="ml-3 block text-sm font-medium text-gray-700">
                                        No Disponible
                                    </label>
                                </div>
                            </div>
                            @error('activo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Botones -->
                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('admin.aulas.index') }}" 
                                class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 active:bg-gray-500 focus:outline-none focus:border-gray-500 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Cancelar
                            </a>
                            <button type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                {{ isset($aula) ? 'Actualizar' : 'Guardar' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>