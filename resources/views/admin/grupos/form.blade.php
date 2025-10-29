<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($grupo) ? 'Editar Grupo' : 'Crear Grupo' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ isset($grupo) ? route('admin.grupos.update', $grupo) : route('admin.grupos.store') }}" class="space-y-6">
                        @csrf
                        @if(isset($grupo))
                            @method('PUT')
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Materia -->
                            <div>
                                <label for="materia_id" class="block text-sm font-medium text-gray-700">Materia</label>
                                <select name="materia_id" id="materia_id" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="">Seleccionar materia</option>
                                    @foreach($materias ?? [] as $materia)
                                        <option value="{{ $materia->id }}" {{ old('materia_id', $grupo->materia_id ?? '') == $materia->id ? 'selected' : '' }}>
                                            {{ $materia->nombre }} ({{ $materia->codigo }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('materia_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Docente -->
                            <div>
                                <label for="docente_id" class="block text-sm font-medium text-gray-700">Docente</label>
                                <select name="docente_id" id="docente_id" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="">Seleccionar docente</option>
                                    @foreach($docentes ?? [] as $docente)
                                        <option value="{{ $docente->id }}" {{ old('docente_id', $grupo->docente_id ?? '') == $docente->id ? 'selected' : '' }}>
                                            {{ $docente->nombre }} {{ $docente->apellidos }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('docente_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Número de Grupo -->
                            <div>
                                <label for="numero" class="block text-sm font-medium text-gray-700">Número de Grupo</label>
                                <input type="number" name="numero" id="numero" min="1" value="{{ old('numero', $grupo->numero ?? '') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('numero')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Cupo Máximo -->
                            <div>
                                <label for="cupo_maximo" class="block text-sm font-medium text-gray-700">Cupo Máximo</label>
                                <input type="number" name="cupo_maximo" id="cupo_maximo" min="1" value="{{ old('cupo_maximo', $grupo->cupo_maximo ?? '') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('cupo_maximo')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Semestre -->
                            <div>
                                <label for="semestre" class="block text-sm font-medium text-gray-700">Semestre</label>
                                <select name="semestre" id="semestre" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="">Seleccionar semestre</option>
                                    <option value="1-2023" {{ old('semestre', $grupo->semestre ?? '') == '1-2023' ? 'selected' : '' }}>1-2023</option>
                                    <option value="2-2023" {{ old('semestre', $grupo->semestre ?? '') == '2-2023' ? 'selected' : '' }}>2-2023</option>
                                    <option value="1-2024" {{ old('semestre', $grupo->semestre ?? '') == '1-2024' ? 'selected' : '' }}>1-2024</option>
                                    <option value="2-2024" {{ old('semestre', $grupo->semestre ?? '') == '2-2024' ? 'selected' : '' }}>2-2024</option>
                                </select>
                                @error('semestre')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Turno -->
                            <div>
                                <label for="turno" class="block text-sm font-medium text-gray-700">Turno</label>
                                <select name="turno" id="turno" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="">Seleccionar turno</option>
                                    <option value="mañana" {{ old('turno', $grupo->turno ?? '') == 'mañana' ? 'selected' : '' }}>Mañana</option>
                                    <option value="tarde" {{ old('turno', $grupo->turno ?? '') == 'tarde' ? 'selected' : '' }}>Tarde</option>
                                    <option value="noche" {{ old('turno', $grupo->turno ?? '') == 'noche' ? 'selected' : '' }}>Noche</option>
                                </select>
                                @error('turno')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Estado -->
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-700">Estado</label>
                            <div class="mt-2">
                                <div class="flex items-center">
                                    <input type="radio" name="activo" id="activo_1" value="1" 
                                        class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300"
                                        {{ !isset($grupo) || old('activo', $grupo->activo ?? true) ? 'checked' : '' }}>
                                    <label for="activo_1" class="ml-3 block text-sm font-medium text-gray-700">
                                        Activo
                                    </label>
                                </div>
                                <div class="flex items-center mt-2">
                                    <input type="radio" name="activo" id="activo_0" value="0" 
                                        class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300"
                                        {{ isset($grupo) && !old('activo', $grupo->activo) ? 'checked' : '' }}>
                                    <label for="activo_0" class="ml-3 block text-sm font-medium text-gray-700">
                                        Inactivo
                                    </label>
                                </div>
                            </div>
                            @error('activo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Observaciones -->
                        <div>
                            <label for="observaciones" class="block text-sm font-medium text-gray-700">Observaciones</label>
                            <textarea name="observaciones" id="observaciones" rows="3" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('observaciones', $grupo->observaciones ?? '') }}</textarea>
                            @error('observaciones')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Botones -->
                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('admin.grupos.index') }}" 
                                class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 active:bg-gray-500 focus:outline-none focus:border-gray-500 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Cancelar
                            </a>
                            <button type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                {{ isset($grupo) ? 'Actualizar' : 'Guardar' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>