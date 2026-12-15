<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;
use App\Models\Epi;
use App\Models\Fornecedor;
use App\Models\Estoque;

class FornecedorController extends Controller
{
    public function gerenciarfornece()
    {

        $fornecedores = Fornecedor::all();
        return view('fornecedores.gerenciarfornece', compact('fornecedores'));
    }

    function cadastrarFornecedor(Request $request)
    {
        $request->validate([
            'nome_fornecedor' => 'required|string|max:100',
            'cnpj'            => 'required|string|max:14|unique:fornecedor,cnpj',
            'telefone'        => 'nullable|string|max:15',
            'email'           => 'nullable|email|max:150',
        ]);

        $nome_fornecedor = $request->input('nome_fornecedor');
        $cnpj = $request->input('cnpj');
        $telefone = $request->input('telefone');
        $email = $request->input('email');

        DB::insert("INSERT INTO fornecedor (nome_fornecedor, cnpj, telefone, email) 
             VALUES (?, ?, ?, ?)",[$nome_fornecedor, $cnpj, $telefone, $email]
        );

        return redirect()->back()->with('sucesso', 'Fornecedor cadastrado com sucesso!');
    }
}
