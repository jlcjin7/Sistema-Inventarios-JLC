<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MantenimientoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\UbicacionController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\ModeloController;
use App\Http\Controllers\EstadoController;
use App\Http\Controllers\ReporteController;

// Rutas de Autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Landing Page
Route::view('/', 'pages.home')->name('home');
Route::post('/contacto', [\App\Http\Controllers\ContactoController::class, 'store'])->name('contacto.store');

// Panel Administrativo Protegido
Route::middleware(['admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Equipos
    Route::get('/equipos', [EquipoController::class, 'index'])->name('equipos.index');
    Route::get('/equipos/nuevo', [EquipoController::class, 'create'])->name('equipos.create');
    Route::post('/equipos', [EquipoController::class, 'store'])->name('equipos.store');
    Route::get('/equipos/{equipo}', [EquipoController::class, 'show'])->name('equipos.show');
    Route::get('/equipos/{equipo}/editar', [EquipoController::class, 'edit'])->name('equipos.edit');
    Route::put('/equipos/{equipo}', [EquipoController::class, 'update'])->name('equipos.update');
    Route::delete('/equipos/{equipo}', [EquipoController::class, 'destroy'])->name('equipos.destroy');
    
    // Mantenimientos
    Route::get('/mantenimientos/historial', [MantenimientoController::class, 'historial'])->name('mantenimientos.historial');
    Route::resource('mantenimientos', MantenimientoController::class);

    // Perfil y Seguridad
    Route::get('/perfil', [UserController::class, 'showProfileForm'])->name('profile.index');
    Route::put('/perfil', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::get('/perfil/password', [UserController::class, 'showPasswordForm'])->name('profile.password');
    Route::put('/perfil/password', [UserController::class, 'updatePassword'])->name('profile.password.update');

    // Notificaciones
    Route::get('/notificaciones', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notificaciones/read-all', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::post('/notificaciones/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');

    // Usuarios
    Route::resource('users', UserController::class);
    
    // Roles
    Route::resource('roles', RoleController::class);

    // Configuración
    Route::get('/configuracion', [ConfiguracionController::class, 'index'])->name('configuracion.index');
    Route::put('/configuracion', [ConfiguracionController::class, 'update'])->name('configuracion.update');

    // Catálogos
    Route::resource('categorias', CategoriaController::class);
    Route::resource('ubicaciones', UbicacionController::class);
    Route::resource('marcas', MarcaController::class);
    Route::resource('modelos', ModeloController::class);
    Route::resource('estados', EstadoController::class);

    // Mensajes de Contacto
    Route::resource('contactos', \App\Http\Controllers\ContactoController::class)->only(['index', 'show', 'destroy']);

    // Reportes
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/inventario/pdf', [ReporteController::class, 'inventarioPdf'])->name('reportes.inventario.pdf');
    Route::get('/reportes/inventario/excel', [ReporteController::class, 'inventarioExcel'])->name('reportes.inventario.excel');
    Route::get('/reportes/mantenimientos/pdf', [ReporteController::class, 'mantenimientosPdf'])->name('reportes.mantenimientos.pdf');
    Route::get('/reportes/mantenimientos/excel', [ReporteController::class, 'mantenimientosExcel'])->name('reportes.mantenimientos.excel');

    Route::get('/api/marcas/{marca}/modelos', [EquipoController::class, 'getModelosByMarca']);
});