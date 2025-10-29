<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalle del Horario') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4">
                        <a href="{{ route('docente.horarios.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Volver a la lista
                        </a>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <h3 class="text-lg font-medium mb-2">Información del Horario</h3>
                            <div class="bg-gray-50 p-4 rounded">
                                <p><strong>Día:</strong> {{ $horario->dia }}</p>
                                <p><strong>Hora:</strong> 
                                    {{ \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($horario->hora_fin)->format('H:i') }}
                                </p>
                                <p><strong>Aula:</strong> {{ $horario->aula->nombre_aula }}</p>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-medium mb-2">Información de la Materia</h3>
                            <div class="bg-gray-50 p-4 rounded">
                                <p><strong>Materia:</strong> {{ $horario->asignacion->materia->nombre_materia }}</p>
                                <p><strong>Grupo:</strong> {{ $horario->asignacion->grupo->nombre_grupo }}</p>
                                <p><strong>Semestre:</strong> {{ $horario->asignacion->materia->semestre }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>