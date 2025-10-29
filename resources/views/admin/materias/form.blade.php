<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($materia) ? 'Editar Materia' : 'Agregar Materia' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ isset($materia) ? route('admin.materias.update', $materia) : route('admin.materias.store') }}" class="space-y-6">
                        @csrf
                        @if(isset($materia))
                            @method('PUT')
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Código -->
                            <div>
                                <label for="codigo" class="block text-sm font-medium text-gray-700">Código</label>
                                <input type="text" name="codigo" id="codigo" value="{{ old('codigo', $materia->codigo ?? '') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('codigo')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Nombre -->
                            <div>
                                <label for="nombre" class="block text-sm font-medium text-gray-700">Nombre</label>
                                <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $materia->nombre ?? '') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('nombre')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Semestre -->
                            <div>
                                <label for="semestre" class="block text-sm font-medium text-gray-700">Semestre</label>
                                <select name="semestre" id="semestre" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="">Seleccionar semestre</option>
                                    @for($i = 1; $i <= 10; $i++)
                                        <option value="{{ $i }}" {{ old('semestre', $materia->semestre ?? '') == $i ? 'selected' : '' }}>
                                            Semestre {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                                @error('semestre')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Créditos -->
                            <div>
                                <label for="creditos" class="block text-sm font-medium text-gray-700">Créditos</label>
                                <input type="number" name="creditos" id="creditos" min="1" max="10" value="{{ old('creditos', $materia->creditos ?? '') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('creditos')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Tipo -->
                            <div>
                                <label for="tipo" class="block text-sm font-medium text-gray-700">Tipo</label>
                                <select name="tipo" id="tipo" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="">Seleccionar tipo</option>
                                    <option value="obligatoria" {{ old('tipo', $materia->tipo ?? '') == 'obligatoria' ? 'selected' : '' }}>Obligatoria</option>
                                    <option value="electiva" {{ old('tipo', $materia->tipo ?? '') == 'electiva' ? 'selected' : '' }}>Electiva</option>
                                </select>
                                @error('tipo')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Área -->
                            <div>
                                <label for="area" class="block text-sm font-medium text-gray-700">Área</label>
                                <input type="text" name="area" id="area" value="{{ old('area', $materia->area ?? '') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('area')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Descripción -->
                        <div>
                            <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción</label>
                            <textarea name="descripcion" id="descripcion" rows="3" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('descripcion', $materia->descripcion ?? '') }}</textarea>
                            @error('descripcion')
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
                                        {{ !isset($materia) || old('activo', $materia->activo ?? true) ? 'checked' : '' }}>
                                    <label for="activo_1" class="ml-3 block text-sm font-medium text-gray-700">
                                        Activa
                                    </label>
                                </div>
                                <div class="flex items-center mt-2">
                                    <input type="radio" name="activo" id="activo_0" value="0" 
                                        class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300"
                                        {{ isset($materia) && !old('activo', $materia->activo) ? 'checked' : '' }}>
                                    <label for="activo_0" class="ml-3 block text-sm font-medium text-gray-700">
                                        Inactiva
                                    </label>
                                </div>
                            </div>
                            @error('activo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Prerrequisitos -->
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-700">Prerrequisitos</label>
                            <div class="mt-2 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($materias ?? [] as $prerequisito)
                                    @if(!isset($materia) || $prerequisito->id !== $materia->id)
                                        <div class="flex items-start">
                                            <div class="flex items-center h-5">
                                                <input type="checkbox" name="prerrequisitos[]" value="{{ $prerequisito->id }}" 
                                                    id="prerrequisito_{{ $prerequisito->id }}"
                                                    class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded"
                                                    {{ (isset($materia) && $materia->prerrequisitos->contains($prerequisito->id)) ? 'checked' : '' }}>
                                            </div>
                                            <div class="ml-3 text-sm">
                                                <label for="prerrequisito_{{ $prerequisito->id }}" class="font-medium text-gray-700">
                                                    {{ $prerequisito->nombre }}
                                                </label>
                                                <p class="text-gray-500">{{ $prerequisito->codigo }}</p>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            @error('prerrequisitos')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Botones -->
                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('admin.materias.index') }}" 
                                class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 active:bg-gray-500 focus:outline-none focus:border-gray-500 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Cancelar
                            </a>
                            <button type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                {{ isset($materia) ? 'Actualizar' : 'Guardar' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>