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

        // return view('usuarios.index', compact('usuarios'));
        return redirect()->back()->with('sucesso', 'Usuário cadastrado com sucesso!');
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

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'data_nascimento' => ['required', 'date'],
            'email' => ['required', 'email', 'unique:usuario,email'],
            'cpf' => ['required', 'string', 'size:11', 'unique:usuario,cpf'],
            'senha' => ['required', 'min:6', 'max:150'],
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

    public function atualizarfun(Request $request, $id)
    {

        $usuario = Usuario::where('id_usuario', $id)->firstOrFail();

        $dados = $request->validate([
            'nome'            => ['required', 'string', 'max:255'],
            'data_nascimento' => ['required', 'date'],
            'email'           => ['required', 'email', 'unique:usuario,email,' . $usuario->id_usuario . ',id_usuario'],
            'cpf'             => ['required', 'string', 'max:14', 'unique:usuario,cpf,' . $usuario->id_usuario . ',id_usuario'],
            'setor'           => ['required', 'string', 'max:100'],
            'cargo'           => ['required', 'string', 'max:100'],
            'tipo_usuario'    => ['required', 'string'],
            'status'          => ['required', 'boolean'],
        ]);


        if ($request->filled('senha')) {
            $dados['senha'] = Hash::make($request->senha);
        }
        $usuario->update($dados);

        return redirect()->route('gerenciarfun')->with('sucesso', 'Funcionário atualizado com sucesso!');
    }

    public function editarfun($id)
    {
        $usuario = Usuario::where('id_usuario', $id)->firstOrFail();
        $usuario->status = !$usuario->status;
        $usuario->save();

        return redirect()->route('gerenciarfun')->with('sucesso', 'Status do funcionário alterado!');
    }
}
