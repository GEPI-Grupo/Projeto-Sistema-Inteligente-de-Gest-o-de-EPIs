<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;
use App\Models\Epi;
use App\Models\Fornecedor;
use App\Models\Estoque;

class EpiController extends Controller
{
    public function gerenciarepi()
    {

        $epis = EPI::with('estoque')->orderByDesc('id_epi')->get();
        return view('rge.gerenciarepi', compact('epis'));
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

    public function atualizarepi(Request $request, $id)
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

        DB::update(
            "UPDATE epi SET nome = ?, descricao = ?, vida_util = ?, data_fabricacao = ? WHERE id_epi = ?",
            [
                $request->input('nome_epi'),
                $request->input('descricao'),
                $request->input('vida_util'),
                $request->input('data_fabricacao'),
                $id
            ]
        );

        DB::update(
            "UPDATE estoque SET quantidade_disponivel = ?, quantidade_minima = ?, localizacao = ? WHERE idEpi = ?",
            [
                $request->input('quantidade_disponivel'),
                $request->input('quantidade_minima') ?? 1,
                $request->input('localizacao'),
                $id
            ]
        );

        return redirect()->route('gerenciarepi')->with('sucesso', 'EPI atualizado com sucesso!');
    }

}
