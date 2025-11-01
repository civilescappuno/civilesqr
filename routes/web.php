<?php

use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index'])->name('index');

Route::get('certificado', [IndexController::class, 'certificado'])->name('certificados');
Route::get('certificado_asistente', [IndexController::class, 'certificado0'])->name('certificadosasistente');
Route::get('certificado_organizador', [IndexController::class, 'certificado1'])->name('certificadosorganizador');
Route::get('certificado_ponente', [IndexController::class, 'certificado2'])->name('certificadosponentes');
Route::get('cursos', [IndexController::class, 'cursoss'])->name('cursos');
Route::get('cipcursos', [IndexController::class, 'cursoss'])->name('cursoss');
Route::get('capitulo/cursos/{id}', [IndexController::class, 'capcursos'])->name('capcursos');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::get('pdfgenerate', [IndexController::class, 'pdfgenerate']);

Route::get('exportall/{id}', [IndexController::class, 'exportall'])->name('exportall');