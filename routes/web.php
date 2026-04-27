<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::resource('bloques',App\Http\Controllers\BloqueHorarioController::class) ->parameters(['bloques' => 'bloqueHorario']);
Route::resource('citas',App\Http\Controllers\CitaController::class);
Route::resource('consultas',App\Http\Controllers\ConsultaController::class);
Route::resource('consultorios',App\Http\Controllers\ConsultorioController::class);
Route::resource('derechohabientes',App\Http\Controllers\DerechohabienteController::class);
Route::resource('dias',App\Http\Controllers\DiaController::class);
Route::resource('direcciones',App\Http\Controllers\DireccionController::class)->parameters(['direcciones' => 'direccion']);
Route::resource('disponibilidades',App\Http\Controllers\DisponibilidadMedicoController::class)->parameters(['disponibilidades' => 'disponibilidadMedico']);
Route::resource('especialidades',App\Http\Controllers\EspecialidadController::class)->parameters(['especialidades' => 'especialidad']);
Route::resource('medicos',App\Http\Controllers\MedicoController::class);
Route::resource('tipos',App\Http\Controllers\TipoController::class);
Route::resource('turnos',App\Http\Controllers\TurnoController::class);
Route::resource('unidades', App\Http\Controllers\UnidadController::class)->parameters(['unidades' => 'unidad']);
Route::resource('municipios',App\Http\Controllers\MunicipioController::class);
Route::resource('unidadespecialidades',App\Http\Controllers\UnidadEspecialidadController::class)->parameters(['unidadespecialidades' => 'unidadEspecialidad']);
Route::resource('medicoespecialidades',App\Http\Controllers\MedicoEspecialidadController::class)->parameters(['medicoespecialidades' => 'medicoEspecialidad']);
