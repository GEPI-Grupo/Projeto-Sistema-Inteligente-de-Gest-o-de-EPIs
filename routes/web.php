<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CadastrarController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\GerenciarusuarioController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    // return redirect('/login');
    return Auth::check() ? redirect('/rgehome') : redirect('/login');
});
//rota para o login adm
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// rota para cadastrar.php
Route::get('/cadastrar', [CadastrarController::class, 'ShowCadastrar'])->name('cadastro');
Route::post('/cadastrar/usuario', [CadastrarController::class, 'docadastrar'])->name('cadastrar-usuario');
Route::post('/cadastrar/epi', [CadastrarController::class, 'cadastrarEpi'])->name('cadastrar-epi');
Route::post('/cadastrar/fornecedor', [CadastrarController::class, 'cadastrarFornecedor'])->name('cadastrar-fornecedor');

//rota gerenciar usuarios
Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index')->middleware('auth');
Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store')->middleware('auth');
Route::get('/gerenciarfun', [UsuarioController::class, 'gerenciarfun'])->name('gerenciarfun')->middleware('auth');
Route::get('/gerenciarepi', [UsuarioController::class, 'gerenciarepi'])->name('gerenciarepi')->middleware('auth');
Route::get('/gerenciarfornece', [UsuarioController::class, 'gerenciarfornece'])->name('gerenciarfornece')->middleware('auth');



// Route::get('/admhome', function () {
//     return view('adm.admhome');
// })->middleware('auth')->name('admhome');

Route::get('/rgehome', function () {
    return view('rge.rgehome');
})->middleware('auth')->name('rgehome');

?>