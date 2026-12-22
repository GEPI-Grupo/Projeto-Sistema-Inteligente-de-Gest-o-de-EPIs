<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;
use App\Models\Epi;
use App\Models\Fornecedor;
use App\Models\Estoque;
use App\Models\Fornece;

class FornecedorController extends Controller
{
    public function gerenciarfornece(Request $request)
    {

        $busca = $request->input('busca');

        $fornecedores = Fornecedor::when($busca, function ($query, $busca) {
            $query->where('nome_fornecedor', 'like', "%{$busca}%")
                ->orWhere('cnpj', 'like', "%{$busca}%")
                ->orWhere('email', 'like', "%{$busca}%");
        })
            ->orderBy('id_fornecedor', 'desc')
            ->get();

        return view('fornecedores.gerenciarfornece', compact('fornecedores', 'busca'));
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

    function atualizarFornecedor(Request $request, $id)
    {
        $request->validate([
            'nome_fornecedor' => 'required|string|max:100',
            'cnpj'            => 'required|string|max:14|unique:fornecedor,cnpj,' . $id . ',id_fornecedor',
            'telefone'        => 'nullable|string|max:15',
            'email'           => 'nullable|email|max:150',
        ]);

        $nome_fornecedor = $request->input('nome_fornecedor');
        $cnpj = $request->input('cnpj');
        $telefone = $request->input('telefone');
        $email = $request->input('email');

        DB::update("UPDATE fornecedor 
                    SET nome_fornecedor = ?, cnpj = ?, telefone = ?, email = ? 
                    WHERE id_fornecedor = ?", [$nome_fornecedor, $cnpj, $telefone, $email, $id]);

        return redirect()->back()->with('sucesso', 'Fornecedor atualizado com sucesso!');
    }

}
