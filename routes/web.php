<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CadastrarController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/cadastrar');
});
Route::get('/', [CadastrarController::class, 'ShowCadastrar'])->name('home');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/cadastrar', [CadastrarController::class, 'ShowCadastrar'])->name('cadastro');
Route::post('/cadastrar', [CadastrarController::class, 'docadastrar'])->name('cadastrar');

Route::get('/dashboard', function () {
    return view('adm.dashboard');
})->middleware('auth')->name('dashboard');

?>