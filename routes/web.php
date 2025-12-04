<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AuthFirebaseController;

// 🔹 Ruta de prueba Firebase (puedes dejarla para debug)
Route::get('/test', function () {
    return app('firebase.database')
        ->getReference('Usuarios_ChildCare')
        ->getValue();
});

// 🔹 Páginas públicas
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/informacion', function () {
    return view('informacion');
})->name('informacion');

Route::get('/contacto', function () {
    return view('contacto');
})->name('contacto');

Route::get('/ayuda', function () {
    return view('ayuda');
})->name('ayuda');

Route::get('/juego', function () {
    return view('juego');
})->name('juego');

// 🔹 Login con Firebase (correo + contraseña de la app)
Route::get('/login', [AuthFirebaseController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthFirebaseController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthFirebaseController::class, 'logout'])->name('logout');

// Perfil del usuario logueado (usa el UID guardado en sesión)
Route::get('/mi-perfil', [AuthFirebaseController::class, 'miPerfil'])->name('mi.perfil');

// 🔹 Dashboard + reportes
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Página de reportes con gráficas
Route::get('/reportes', [DashboardController::class, 'reportes'])->name('reportes');

// Exportar CSV (ruta usada en el botón "Exportar CSV")
Route::get('/export/csv', [DashboardController::class, 'exportCsv'])->name('export.csv');

// 🔹 Perfiles individuales (vista + PDF)
Route::get('/perfil/{uid}', [PerfilController::class, 'show'])->name('perfil.show');
Route::get('/perfil/{uid}/pdf', [PerfilController::class, 'pdf'])->name('perfil.pdf');

// 🔹 Chat (si ya tienes el controlador hecho)
Route::get('/chat', [ChatController::class, 'index'])->name('chat');
Route::post('/chat', [ChatController::class, 'send'])->name('chat.send');
Route::get('/descargar-app', function () {
    return view('download-app');
})->name('app.download');

