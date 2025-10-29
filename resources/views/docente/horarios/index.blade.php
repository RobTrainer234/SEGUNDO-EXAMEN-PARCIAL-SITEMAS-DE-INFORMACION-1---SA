<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mis Horarios') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4">
                        <form method="GET" action="{{ route('docente.horarios.index') }}" class="flex gap-4 items-end">
                            <div>
                                <x-input-label for="dia" :value="__('Filtrar por día')" />
                                <select name="dia" id="dia" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="">Todos los días</option>
                                    <option value="Lunes" {{ request('dia') == 'Lunes' ? 'selected' : '' }}>Lunes</option>
                                    <option value="Martes" {{ request('dia') == 'Martes' ? 'selected' : '' }}>Martes</option>
                                    <option value="Miércoles" {{ request('dia') == 'Miércoles' ? 'selected' : '' }}>Miércoles</option>
                                    <option value="Jueves" {{ request('dia') == 'Jueves' ? 'selected' : '' }}>Jueves</option>
                                    <option value="Viernes" {{ request('dia') == 'Viernes' ? 'selected' : '' }}>Viernes</option>
                                    <option value="Sábado" {{ request('dia') == 'Sábado' ? 'selected' : '' }}>Sábado</option>
                                </select>
                            </div>
                            <div>
                                <x-primary-button type="submit">
                                    {{ __('Filtrar') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Día
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Hora
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Materia
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Grupo
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aula
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Acciones
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($horarios as $horario)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ $horario->dia }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') }} - 
                                            {{ \Carbon\Carbon::parse($horario->hora_fin)->format('H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ $horario->asignacion->materia->nombre_materia }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ $horario->asignacion->grupo->nombre_grupo }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ $horario->aula->nombre_aula }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a href="{{ route('docente.horarios.show', $horario) }}" 
                                               class="text-indigo-600 hover:text-indigo-900">
                                                Ver detalles
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $horarios->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>