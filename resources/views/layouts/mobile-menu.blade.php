@role('Admin')
    <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-300 hover:text-white">Dashboard</a>
    <a href="{{ route('admin.usuarios.index') }}" class="block px-4 py-2 text-gray-300 hover:text-white">Usuarios</a>
    <a href="{{ route('admin.roles.index') }}" class="block px-4 py-2 text-gray-300 hover:text-white">Roles</a>
    <a href="{{ route('admin.docentes.index') }}" class="block px-4 py-2 text-gray-300 hover:text-white">Docentes</a>
    <a href="{{ route('admin.materias.index') }}" class="block px-4 py-2 text-gray-300 hover:text-white">Materias</a>
    <a href="{{ route('admin.grupos.index') }}" class="block px-4 py-2 text-gray-300 hover:text-white">Grupos</a>
    <a href="{{ route('admin.aulas.index') }}" class="block px-4 py-2 text-gray-300 hover:text-white">Aulas</a>
    <a href="{{ route('admin.horarios.index') }}" class="block px-4 py-2 text-gray-300 hover:text-white">Horarios</a>
@endrole

@role('Docente')
    <a href="{{ route('docente.horarios.index') }}" class="block px-4 py-2 text-gray-300 hover:text-white">Mis Horarios</a>
    <a href="{{ route('docente.asistencias.index') }}" class="block px-4 py-2 text-gray-300 hover:text-white">Mi Asistencia</a>
@endrole

<div class="border-t border-gray-700 mt-4 pt-4">
    <div class="px-4 py-2">
        <p class="text-sm text-white">{{ Auth::user()->nombre }}</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-gray-400 hover:text-white">
                Cerrar Sesión
            </button>
        </form>
    </div>
</div>