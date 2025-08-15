<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlumnosCursoController;
use App\Http\Controllers\LoginAlumnoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Middleware\AuthAdminMiddleware;
use App\Http\Controllers\RegionalController;

Route::get('/', function () {
    return view('login');
});

Route::post('/login', [LoginAlumnoController::class, 'login'])->name('login.ci');

Route::get('/mis-cursos/{ci}', [LoginAlumnoController::class, 'verCursos'])->name('mis.cursos');

Route::get('/alumnocurso', [AlumnosCursoController::class, 'index']);

// Login admin (formulario)
Route::get('/admin/login', function () {
    return view('admin-login');
})->name('admin.login');

// Login admin (envío del form)
Route::post('/admin/login', [AdminLoginController::class, 'login'])
    ->name('admin.login.post');

// Logout admin
Route::get('/admin/logout', [AdminLoginController::class, 'logout'])
    ->name('admin.logout');

// Dashboard principal
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware(AuthAdminMiddleware::class)
    ->name('admin.dashboard');

Route::middleware(AuthAdminMiddleware::class)->group(function () {

    // Rutas para Admins
    Route::get('/admin/admins', [DashboardController::class, 'admins'])->name('admin.admins');
    Route::get('/admin/admins/create', [DashboardController::class, 'createAdmin'])->name('admin.create');
    Route::post('/admin/admins', [DashboardController::class, 'storeAdmin'])->name('admin.store');
    Route::get('/admin/admins/{ci}/edit', [DashboardController::class, 'editAdmin'])->name('admin.edit');
    Route::put('/admin/admins/{ci}', [DashboardController::class, 'updateAdmin'])->name('admin.update');
    Route::delete('/admin/admins/{ci}', [DashboardController::class, 'deleteAdmin'])->name('admin.delete');

    // Rutas para Alumnos
    Route::get('/admin/alumnos', [DashboardController::class, 'alumnos'])->name('admin.alumnos');
    Route::get('/admin/alumnos/create', [DashboardController::class, 'createAlumno'])->name('admin.alumnos.create');
    Route::post('/admin/alumnos', [DashboardController::class, 'storeAlumno'])->name('admin.alumnos.store');
    Route::get('/admin/alumnos/{ci}/edit', [DashboardController::class, 'editAlumno'])->name('admin.alumnos.edit');
    Route::put('/admin/alumnos/{ci}', [DashboardController::class, 'updateAlumno'])->name('admin.alumnos.update');
    Route::delete('/admin/alumnos/{ci}', [DashboardController::class, 'deleteAlumno'])->name('admin.alumnos.delete');

    // Rutas para Cursos
    Route::get('/admin/cursos', [DashboardController::class, 'cursos'])->name('admin.cursos');
    Route::get('/admin/cursos/create', [DashboardController::class, 'createCurso'])->name('admin.cursos.create');
    Route::post('/admin/cursos', [DashboardController::class, 'storeCurso'])->name('admin.cursos.store');
    Route::get('/admin/cursos/{ci}/edit', [DashboardController::class, 'editCurso'])->name('admin.cursos.edit');
    Route::put('/admin/cursos/{ci}', [DashboardController::class, 'updateCurso'])->name('admin.cursos.update');
    Route::delete('/admin/cursos/{ci}', [DashboardController::class, 'deleteCurso'])->name('admin.cursos.delete');
    Route::post('/admin/cursos/import', [DashboardController::class, 'importExcel'])
        ->name('admin.cursos.import');
    Route::get('/admin/cursos/dataAlumnosCurso', [DashboardController::class, 'dataAlumnosCurso'])
        ->name('admin.cursos.data');

    
    
    // ✅ Notificaciones (AHORA DENTRO DEL MIDDLEWARE)
    Route::get('/admin/notificaciones/3meses', function () {
        return view('admin.notificaciones-3meses');
    })->name('admin.notificaciones.3meses');

    Route::get('/admin/notificaciones/6meses', function () {
        return view('admin.notificaciones-6meses');
    })->name('admin.notificaciones.6meses');

    Route::get('/admin/notificaciones/vencidos', function () {
        return view('admin.notificaciones-vencidos');
    })->name('admin.notificaciones.vencidos');

    // 📌 DATA para DataTables (por área):
    // Rutas principales de regionales (agregar ANTES de las rutas /data)
Route::get('/admin/regional/lapaz', [RegionalController::class, 'lapaz'])->name('admin.regional.lapaz');
Route::get('/admin/regional/santacruz', [RegionalController::class, 'santacruz'])->name('admin.regional.santacruz'); 
Route::get('/admin/regional/cochabamba', [RegionalController::class, 'cochabamba'])->name('admin.regional.cochabamba');
Route::get('/admin/regional/beni', [RegionalController::class, 'beni'])->name('admin.regional.beni');
    Route::get('/admin/regional/lapaz/{area}/data', [RegionalController::class, 'lapazData'])->name('admin.regional.lapaz.data');
    Route::get('/admin/regional/santacruz/{area}/data', [RegionalController::class, 'santacruzData'])->name('admin.regional.santacruz.data');
    Route::get('/admin/regional/cochabamba/{area}/data', [RegionalController::class, 'cochabambaData'])->name('admin.regional.cochabamba.data');
    Route::get('/admin/regional/beni/{area}/data', [RegionalController::class, 'beniData'])->name('admin.regional.beni.data');
    // 📌 Reasignación de Área:
    Route::post('/admin/regional/reasignar', [RegionalController::class, 'reasignarAlumno'])->name('admin.regional.reasignar');

    // 📌 Depuración visual:
    Route::post('/admin/regional/depurar', [RegionalController::class, 'depurarAlumno'])->name('admin.regional.depurar');
    // Añadir esta ruta en routes/web.php
Route::post('/admin/regional/lapaz/import', [RegionalController::class, 'importExcel'])->name('admin.regional.lapaz.import');
});

// Registro de alumnos
Route::get('/registro-alumno', [App\Http\Controllers\RegistroAlumnoController::class, 'showRegistroForm'])->name('registro.alumno');
Route::post('/registro-alumno', [App\Http\Controllers\RegistroAlumnoController::class, 'registrar'])->name('registro.alumno.post');
//IMPORT EXCEL
Route::post('/admin/regional/import', [RegionalController::class, 'importExcel'])->name('admin.regional.import');
Route::get('/admin/regional/lapaz/{area}/data', [RegionalController::class, 'lapazData'])->name('admin.regional.lapaz.data');