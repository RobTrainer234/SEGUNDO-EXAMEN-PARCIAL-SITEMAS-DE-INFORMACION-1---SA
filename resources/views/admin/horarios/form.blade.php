<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($horario) ? 'Editar Horario' : 'Asignar Nuevo Horario' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ isset($horario) ? route('admin.horarios.update', $horario) : route('admin.horarios.store') }}" 
                          method="POST" class="space-y-6">
                        @csrf
                        @if(isset($horario))
                            @method('PUT')
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Grupo -->
                            <div>
                                <label for="grupo_id" class="block text-sm font-medium text-gray-700">Grupo</label>
                                <select id="grupo_id" name="grupo_id" required 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="">Selecciona un grupo</option>
                                    @foreach($grupos ?? [] as $grupo)
                                        <option value="{{ $grupo->id }}" 
                                            {{ (old('grupo_id', $horario->grupo_id ?? '') == $grupo->id) ? 'selected' : '' }}>
                                            {{ $grupo->materia->nombre }} - Grupo {{ $grupo->numero }} - {{ $grupo->docente->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('grupo_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Aula -->
                            <div>
                                <label for="aula_id" class="block text-sm font-medium text-gray-700">Aula</label>
                                <select id="aula_id" name="aula_id" required 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="">Selecciona un aula</option>
                                    @foreach($aulas ?? [] as $aula)
                                        <option value="{{ $aula->id }}"
                                            {{ (old('aula_id', $horario->aula_id ?? '') == $aula->id) ? 'selected' : '' }}>
                                            {{ $aula->nombre }} {{ $aula->numero ? "- N° {$aula->numero}" : '' }}
                                            (Capacidad: {{ $aula->capacidad }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('aula_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Día -->
                            <div>
                                <label for="dia" class="block text-sm font-medium text-gray-700">Día</label>
                                <select id="dia" name="dia" required 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="">Selecciona un día</option>
                                    @php
                                        $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
                                    @endphp
                                    @foreach($dias as $diaOpcion)
                                        <option value="{{ $diaOpcion }}" 
                                            {{ (old('dia', $horario->dia ?? '') == $diaOpcion) ? 'selected' : '' }}>
                                            {{ $diaOpcion }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('dia')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Hora de inicio -->
                            <div>
                                <label for="hora_inicio" class="block text-sm font-medium text-gray-700">Hora de inicio</label>
                                <input type="time" id="hora_inicio" name="hora_inicio" required
                                    value="{{ old('hora_inicio', isset($horario) ? $horario->hora_inicio : '') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('hora_inicio')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Hora de fin -->
                            <div>
                                <label for="hora_fin" class="block text-sm font-medium text-gray-700">Hora de fin</label>
                                <input type="time" id="hora_fin" name="hora_fin" required
                                    value="{{ old('hora_fin', isset($horario) ? $horario->hora_fin : '') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('hora_fin')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Estado -->
                            <div>
                                <label for="activo" class="block text-sm font-medium text-gray-700">Estado</label>
                                <select id="activo" name="activo" required 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="1" {{ (old('activo', $horario->activo ?? '1') == '1') ? 'selected' : '' }}>
                                        Activo
                                    </option>
                                    <option value="0" {{ (old('activo', $horario->activo ?? '1') == '0') ? 'selected' : '' }}>
                                        Inactivo
                                    </option>
                                </select>
                                @error('activo')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex justify-end space-x-4">
                            <a href="{{ route('admin.horarios.index') }}" 
                                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Cancelar
                            </a>
                            <button type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                {{ isset($horario) ? 'Actualizar' : 'Guardar' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Validación del rango de horas
            const horaInicio = document.getElementById('hora_inicio');
            const horaFin = document.getElementById('hora_fin');

            function validarHoras() {
                if (horaInicio.value && horaFin.value) {
                    if (horaInicio.value >= horaFin.value) {
                        horaFin.setCustomValidity('La hora de fin debe ser posterior a la hora de inicio');
                    } else {
                        horaFin.setCustomValidity('');
                    }
                }
            }

            horaInicio.addEventListener('change', validarHoras);
            horaFin.addEventListener('change', validarHoras);
        });
    </script>
    @endpush
</x-app-layout>