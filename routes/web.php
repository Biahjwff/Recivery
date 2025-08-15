<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ColetorController;
use App\Http\Controllers\PontoColetaController;
use App\Http\Controllers\ResiduoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Middleware\UserRoute;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/dashboard', function () {
    return view('pontoColeta/index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth', UserRoute::class)->group(function () {
    Route::resource('/coletor', ColetorController::class);
    Route::resource('/pontoColeta', PontoColetaController::class);
    Route::resource('/residuo', ResiduoController::class);
    Route::resource('/usuario', UsuarioController::class);
    Route::get('/pontosColetas', [PontoColetaController::class, 'PegarPontos'])->name('pontoColeta.PegarPontos');
    Route::get('/pontoColeta/fotoPonto/{id}', [PontoColetaController::class, 'foto'])->name("fotoPonto");
    Route::get('/coletor/fotoColetor/{id}', [ColetorController::class, 'foto'])->name("fotoColetor");
    Route::delete('/pontoColeta/{pontoColeta}', [PontoColetaController::class, 'destroy'])->name('pontoColeta.destroy');
    Route::delete('/coletor/{coletor}', [ColetorController::class, 'destroy'])->name('coletor.destroy');
});
    
require __DIR__.'/auth.php';
