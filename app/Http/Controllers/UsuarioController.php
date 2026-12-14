<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use HashContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Epi;
use App\Models\Fornecedor;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::orderByDesc('id_usuario')->get();

        return view('usuarios.index', compact('usuarios'));
    }

    public function gerenciarfun()
    {

        // $dados = $request->validate([
        //     'nome'            => ['required', 'string', 'max:100'],
        //     'data_nascimento' => ['required', 'date'],
        //     'email'           => ['required', 'email', 'max:150', 'unique:usuario,email,' . $id . ',id_usuario'],
        //     'cpf'             => ['required', 'string', 'size:11', 'unique:usuario,cpf,' . $id . ',id_usuario'],
        //     'senha'           => ['nullable', 'string', 'min:6', 'max:150'],
        //     'tipo_usuario'    => ['required', 'in:adm,funcionario,rge'],
        //     'cargo'           => ['nullable', 'string', 'max:100'],
        //     'setor'           => ['nullable', 'string', 'max:100'],
        //     'status'          => ['required', 'boolean'],
        // ]);

        $usuarios = Usuario::orderByDesc('id_usuario')->get();
        return view('rge.gerenciarfun', compact('usuarios'));
    }

    public function gerenciarepi()
    {

        $epis = EPI::with('estoque')->orderByDesc('id_epi')->get();
        return view('rge.gerenciarepi', compact('epis'));
    }

    public function gerenciarfornece()
    {

        $fornecedores = Fornecedor::all();
        return view('rge.gerenciarfornece', compact('fornecedores'));
    }


    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'data_nascimento' => ['required', 'date'],
            'email' => ['required', 'email', 'unique:usuario,email'],
            'cpf' => ['required', 'string', 'size:11', 'unique:usuario,cpf'],
            'senha' => ['required', 'min:6'],
            'tipo_usuario' => ['required', 'in:adm,funcionario,rge'],
            'cargo'           => ['nullable', 'string', 'max:100'],
            'setor'           => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'boolean'],
        ], [
            'email.unique' => 'Este e-mail já está cadastrado.',
            'cpf.unique' => 'Este CPF já está cadastrado.',
            'cpf.size' => 'O CPF deve conter exatamente 11 numeros (sem pontos ou traços).',
            'senha.min' => 'A senha deve ter no mínimo 6 caracteres.',
        ]);

        //vai deixar a senha criptografada no banco!!!!
        $dados['senha'] = Hash::make($dados['senha']);

        Usuario::create($dados);

        return redirect()->route('usuarios.index')->with('sucesso', 'Usuário cadastrado com sucesso!');
    }
}
