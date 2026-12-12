<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;
use App\Models\Epi;
use App\Models\Fornecedor;
use App\Models\Estoque;

class CadastrarController extends Controller
{
    function ShowCadastrar()
    {
        $usuarios = Usuario::all();
        $epis = Epi::with('estoques')->get();
        $estoques = Estoque::all();
        // $fornecedores = Fornecedor::all();
        // return view('cadastrar.cadastrar', compact('usuarios', 'epis', 'estoques', 'fornecedores'));
        
        return view('cadastrar.cadastrar', compact('usuarios', 'epis', 'estoques'));
    }
    }

    public function docadastrar(Request $request)
    {

        $request->validate([
            'nome'            => 'required|string|max:100',
            'data_nascimento' => 'required|date',
            'senha'           => 'required|string|max:150',
            'email'           => 'required|email|max:150|unique:usuario,email',
            'cpf'             => 'required|string|max:11|unique:usuario,cpf',
            'tipo'            => 'required|in:adm,funcionario,rge',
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
            "INSERT INTO usuario (nome, data_nascimento, senha, email, cpf, tipo_usuario, status) 
          VALUES (?, ?, ?, ?, ?, ?, ?)",
            [$nome, $data_nascimento, $senha, $email, $cpf, $tipo_usuario, $status]
        );

        return redirect()->back()->with('sucesso', 'Usuário cadastrado com sucesso!');
    }

    public function cadastrarEpi(Request $request)
    {
        $request->validate([
            'nome_epi'              => 'required|string|max:100',
            'descricao'             => 'required|string|max:300',
            'vida_util'             => 'required|string|max:100',
            'data_fabricacao'       => 'required|date',
            'quantidade_disponivel' => 'required|integer|min:0',
            'quantidade_minima'     => 'nullable|integer|min:0',
            'localizacao'           => 'nullable|string|max:100',
        ]);

        $nome = $request->input('nome_epi');
        $descricao = $request->input('descricao');
        $vida_util = $request->input('vida_util');
        $data_fabricacao  = $request->input('data_fabricacao');
        $quantidade_disponivel = $request->input('quantidade_disponivel');
        $quantidade_minima = $request->input('quantidade_minima', 1);
        $localizacao = $request->input('localizacao');

        DB::insert(
            "INSERT INTO epi (nome, descricao, vida_util, data_fabricacao) 
             VALUES (?, ?, ?, ?)",
            [$nome, $descricao, $vida_util, $data_fabricacao]
        );

        $idEpi = DB::getPdo()->lastInsertId();

        DB::insert(
            "INSERT INTO estoque (idEpi, quantidade_disponivel, quantidade_minima, localizacao) 
             VALUES (?, ?, ?, ?)",
            [$idEpi, $quantidade_disponivel, $quantidade_minima, $localizacao]
        );

        return redirect()->back()->with('sucesso', 'EPI cadastrado com sucesso!');
    }
}
