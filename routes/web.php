<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CadastrarController;
use App\Http\Controllers\EpiController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\GerenciarusuarioController;
use App\Http\Controllers\EstoqueController;
use App\Http\Controllers\FornecedorController; 
use App\Http\Controllers\MovimentacaoController;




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
Route::post('/cadastrar/epi', [EpiController::class, 'cadastrarEpi'])->name('cadastrar-epi');
Route::post('/cadastrar/fornecedor', [FornecedorController::class, 'cadastrarFornecedor'])->name('cadastrarfornecedor')->middleware('auth');

//rota gerenciar 
Route::get('/usuarios', [UsuarioController::class, 'gerenciarfun'])->name('usuarios.index')->middleware('auth');
Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store')->middleware('auth');
Route::get('/gerenciarfun', [UsuarioController::class, 'gerenciarfun'])->name('gerenciarfun')->middleware('auth');
Route::get('/gerenciarepi', [EpiController::class, 'gerenciarepi'])->name('gerenciarepi')->middleware('auth');
Route::get('/gerenciarfornece', [FornecedorController::class, 'gerenciarfornece'])->name('gerenciarfornece')->middleware('auth');
Route::get('/gerenciarmovimentacao', [MovimentacaoController::class, 'gerenciarmovimentacao'])->name('gerenciarmovimentacao')->middleware('auth');

//Rota para atualizar
Route::put('/usuarios/{id}',[UsuarioController::class, 'atualizarfun'])->name('atualizarfun')->middleware('auth');
Route::put('/epis/{id}', [EpiController::class, 'atualizarepi'])->name('atualizarepi')->middleware('auth');
Route::put('/fornecedores/{id}', [FornecedorController::class, 'atualizarFornecedor'])->name('atualizarfor')->middleware('auth');

//Rota para editar
Route::patch('/usuarios/{id}/status', [UsuarioController::class, 'editarfun'])->name('editarfun')->middleware('auth');

//Rota para excluir
Route::delete('/epis/{id}', [EpiController::class, 'excluirepi'])->name('excluirepi')->middleware('auth');

//Rota para registramento
Route::post('/movimentacao/registrarentrega', [MovimentacaoController::class, 'registrarentrega'])->name('registrarentrega')->middleware('auth');
Route::post('/movimentacao/registrardevolucao', [MovimentacaoController::class, 'registrardevolucao'])->name('registrardevolucao')->middleware('auth');
Route::post('/movimentacao/registrarabastecimento/{id}', [MovimentacaoController::class, 'registrarabastecimento'])->name('registrarabastecimento')->middleware('auth');
Route::post('/movimentacao/analisartroca/{id}', [MovimentacaoController::class, 'analisartroca'])->name('analisartroca')->middleware('auth');


//rota EstoqueController
Route::get('/estoque', [EstoqueController::class, 'index'])->name('estoque.index')->middleware('auth');
Route::post('/estoque/movimentar', [EstoqueController::class, 'movimentar'])->name('estoque.movimentar')->middleware('auth');
Route::put('/estoque/{id}', [EstoqueController::class, 'update'])->name('estoque.update')->middleware('auth');
Route::delete('/estoque/{id}', [EstoqueController::class, 'destroy'])->name('estoque.destroy')->middleware('auth');

//rota pedido de abastecimento
Route::post('/estoque/pedido-abastecimento', [EstoqueController::class, 'solicitarAbastecimento'])->name('estoque.pedido')->middleware('auth');

//rota para voltar
Route::get('/admhome', function () {
    return view('adm.admhome');
})->middleware('auth')->name('admhome');

Route::get('/rgehome', function () {
    return view('rge.rgehome');
})->middleware('auth')->name('rgehome');

?>