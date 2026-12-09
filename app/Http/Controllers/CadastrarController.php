<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CadastrarController extends Controller
{
 function ShowCadastrar()
 {
    return view('cadastrar.cadastrar');
 } 

 function doCadastrar()
 {
    $nome = "";
    $data_nascimento = "";
    $senha = "";
    $email = "";
    $cpf = "";
    $tipo_usuario = "";
    $status = True;


    $sql = "INSERT INTO usuario (nome_usuario, data_nascimento, senha, email, cpf, tipo_usuario, status) VALUES ('$nome','$data_nascimento','$senha','$email','$cpf','$tipo_usuario','$status')"
; }
}
?>