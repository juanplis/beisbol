<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\LeagueController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BulkUploadController;
use App\Http\Controllers\StatisticsController;


use App\Http\Controllers\StatController; // Asegúrate de crear este controlador
use PhpOffice\PhpSpreadsheet\Reader\Xls\RC4;

// Ruta principal
Route::get('/categories', function () {
    return view('categories.index');
});


// Rutas de partidos

Route::get('games', [GameController::class, 'index'])->name('games.index');
Route::get('games/create', [GameController::class, 'create'])->name('games.create');
Route::post('games', [GameController::class, 'store'])->name('games.store');
Route::get('games/{id}', [GameController::class, 'show'])->name('games.show');
Route::get('games/{id}/edit', [GameController::class, 'edit'])->name('games.edit');
Route::put('games/{id}', [GameController::class, 'update'])->name('games.update');
Route::delete('games/{id}', [GameController::class, 'destroy'])->name('games.destroy');

// Rutas de categorías
Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('categories/index', [CategoryController::class, 'index'])->name('usuario');
Route::get('categories/create', [CategoryController::class, 'create'])->name('categories.create');
Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
Route::get('categories/{id}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
Route::put('categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');


// Rutas de juegos
Route::apiResource('games', GameController::class);

Route::get('games', [GameController::class, 'index'])->name('games.index');
Route::get('games/index', [GameController::class, 'index'])->name('usuario');
Route::get('games/create', [GameController::class, 'create'])->name('games.create');
Route::post('games', [GameController::class, 'store'])->name('games.store');
Route::get('games/{id}', [GameController::class, 'show'])->name('games.show');
Route::get('games/{id}/edit', [GameController::class, 'edit'])->name('games.edit');
Route::put('games/{id}', [GameController::class, 'update'])->name('games.update');
Route::delete('games/{id}', [GameController::class, 'destroy'])->name('games.destroy');





// Rutas de ligas
Route::get('leagues', [LeagueController::class, 'index'])->name('leagues.index');
Route::get('leagues/create', [LeagueController::class, 'create'])->name('leagues.create');
Route::post('leagues/store', [LeagueController::class, 'store'])->name('leagues.store');
Route::get('leagues/{id}', [LeagueController::class, 'show'])->name('leagues.show');
Route::get('leagues/{id}/edit', [LeagueController::class, 'edit'])->name('leagues.edit');
Route::put('leagues/{id}', [LeagueController::class, 'update'])->name('leagues.update');
Route::delete('leagues/{id}', [LeagueController::class, 'destroy'])->name('leagues.destroy');



// Rutas de jugadores

Route::get('players', [PlayerController::class, 'index'])->name('players.index');
Route::get('players/create', [PlayerController::class, 'create'])->name('players.create');
Route::post('players/store', [PlayerController::class, 'store'])->name('players.store');
Route::get('players/{id}', [PlayerController::class, 'show'])->name('players.show');
Route::get('players/{id}/edit', [PlayerController::class, 'edit'])->name('players.edit');
Route::put('players/{id}', [PlayerController::class, 'update'])->name('players.update');
Route::delete('players/{id}', [PlayerController::class, 'destroy'])->name('players.destroy');

// Rutas de equipos
Route::get('teams', [TeamController::class, 'index'])->name('teams.index');



// Listado de equipos
Route::get('teams', [TeamController::class, 'index'])->name('teams.index');
Route::get('teams/create', [TeamController::class, 'create'])->name('teams.create');
Route::post('teams', [TeamController::class, 'store'])->name('teams.store');
Route::get('teams/{id}', [TeamController::class, 'show'])->name('teams.show');
Route::get('teams/{id}/edit', [TeamController::class, 'edit'])->name('teams.edit');
Route::put('teams/{id}', [TeamController::class, 'update'])->name('teams.update');
Route::delete('teams/{id}', [TeamController::class, 'destroy'])->name('teams.destroy');




// Rutas de usuarios

Route::get('user', [UserController::class, 'index'])->name('users.index');
Route::get('user/create', [UserController::class, 'create'])->name('users.create');
Route::post('user/store', [UserController::class, 'store'])->name('users.store');
Route::get('user/{id}', [UserController::class, 'show'])->name('users.show');
Route::get('user/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
Route::put('user/{id}', [UserController::class, 'update'])->name('users.update');
Route::delete('user/{id}', [UserController::class, 'destroy'])->name('users.destroy');



//Route::get('/bulk/index', [BulkUploadController::class, 'index'])->name('bulk_upload.index');
Route::get('/bulk/index', [BulkUploadController::class, 'showUploadForm'])->name('showUploadForm');
// Esta ruta es para PROCESAR el Excel (POST)
Route::post('bulk-upload', [BulkUploadController::class, 'upload'])->name('bulk-upload');



// 2. Ruta para SUBIR el archivo (POST) - Esta es la que ya tienes
Route::post('bulk-upload', [BulkUploadController::class, 'upload'])->name('bulk-upload');

Route::get('/estadisticas', [StatisticsController::class, 'index'])->name('stats.index');
