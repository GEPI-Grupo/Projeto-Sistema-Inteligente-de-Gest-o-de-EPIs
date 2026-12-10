<?php 
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

class CadastrarController extends Controller
{
 function ShowCadastrar()
 {
    $usuarios = Usuario::all();
    return view('cadastrar.cadastrar', compact('usuarios'));
 } 

 public function docadastrar(Request $request)
 {
     
     $request->validate([
         'nome'            => 'required|string|max:100',
         'data_nascimento' => 'required|date',
         'senha'           => 'required|string|max:150',
         'email'           => 'required|email|max:150|unique:usuario,email',
         'cpf'             => 'required|string|max:14|unique:usuario,cpf',
         'tipo'            => 'required|string',
         'status'          => 'required|boolean',
     ]);

 
     $nome            = $request->input('nome');
     $data_nascimento = $request->input('data_nascimento');
     $senha           = Hash::make($request->input('senha')); 
     $email           = $request->input('email');
     $cpf             = $request->input('cpf');
     $tipo_usuario    = $request->input('tipo');
     $status          = (int) $request->input('status'); 

     DB::insert(
         "INSERT INTO usuario (nome_usuario, data_nascimento, senha, email, cpf, tipo_usuario, status) 
          VALUES (?, ?, ?, ?, ?, ?, ?)",
         [$nome, $data_nascimento, $senha, $email, $cpf, $tipo_usuario, $status]
     );

     return redirect()->back()->with('sucesso', 'Usuário cadastrado com sucesso!');
 }
}
?>