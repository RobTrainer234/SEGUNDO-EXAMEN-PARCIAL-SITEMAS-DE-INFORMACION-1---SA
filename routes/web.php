<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Admin\RolController;
use App\Http\Controllers\Admin\DocenteController;
use App\Http\Controllers\Admin\MateriaController;
use App\Http\Controllers\Admin\GrupoController;
use App\Http\Controllers\Admin\AulaController;
use App\Http\Controllers\Admin\HorarioController;
use App\Http\Controllers\Docente\HorarioController as DocenteHorarioController;
use App\Http\Controllers\Docente\AsistenciaController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas de administración
Route::middleware(['auth', 'role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    // Gestión de usuarios
    Route::resource('usuarios', UsuarioController::class);
    
    // Gestión de roles
    Route::resource('roles', RolController::class);
    
    // Gestión de docentes
    Route::resource('docentes', DocenteController::class);
    
    // Gestión de materias
    Route::resource('materias', MateriaController::class);
    
    // Gestión de grupos
    Route::resource('grupos', GrupoController::class);
    
    // Gestión de aulas
    Route::resource('aulas', AulaController::class);
    
    // Gestión de horarios
    Route::resource('horarios', HorarioController::class);
    Route::post('horarios/verificar-cruce', [HorarioController::class, 'verificarCruce'])
        ->name('horarios.verificar-cruce');
});

// Rutas de docente
Route::middleware(['auth', 'role:Docente'])->prefix('docente')->name('docente.')->group(function () {
    // Gestión de horarios del docente
    Route::get('horarios', [DocenteHorarioController::class, 'index'])->name('horarios.index');
    Route::get('horarios/{horario}', [DocenteHorarioController::class, 'show'])->name('horarios.show');
    
    // Gestión de asistencias
    Route::resource('asistencias', AsistenciaController::class);
});

require __DIR__.'/auth.php';
