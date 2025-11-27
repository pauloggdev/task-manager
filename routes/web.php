<?php

use App\Livewire\Usuarios;
use App\Livewire\HomeController;
use App\Livewire\LoginController;
use App\Livewire\Tarefas\TarefaController;
use App\Livewire\Usuarios\UsuarioController;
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

// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/', Dashboard::class);
// Route::get('/usuarios', Usuarios::class);

Route::middleware('AuthCheck')->group(function () {
    Route::get('/', LoginController::class)->name('login');
});
Route::get('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', HomeController::class)->name('dashboard');
    Route::get('/tarefas', TarefaController::class)->name('tarefas');
    Route::get('/usuarios', UsuarioController::class)->name('usuarios');

});
