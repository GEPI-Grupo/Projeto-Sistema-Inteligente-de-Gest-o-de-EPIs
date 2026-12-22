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
    public function gerenciarepi(Request $request)
    {
       $busca = $request->input('busca');

       $epis = Epi::with('estoques')
        ->when($busca, function ($query, $busca) {
            $query->where('nome', 'like', "%{$busca}%")
                  ->orWhere('ca', 'like', "%{$busca}%");
        })
        ->orderBy('id_epi', 'desc')
        ->get();

        return view('rge.gerenciarepi', compact('epis', 'busca'));
    }


    public function cadastrarEpi(Request $request)
    {
        $request->validate([
            'nome_epi'              => 'required|string|max:100',
            'ca'                    => 'nullable|string|max:20',
            'descricao'             => 'required|string|max:300',
            'vida_util'             => 'required|string|max:100',
            'data_fabricacao'       => 'required|date',
            'quantidade_disponivel' => 'required|integer|min:0',
            'quantidade_minima'     => 'nullable|integer|min:0',
            'localizacao'           => 'nullable|string|max:100',
        ]);

        $nome = $request->input('nome_epi');
        $ca = $request->input('ca');
        $descricao = $request->input('descricao');
        $vida_util = $request->input('vida_util');
        $data_fabricacao  = $request->input('data_fabricacao');
        $quantidade_disponivel = $request->input('quantidade_disponivel');
        $quantidade_minima = $request->input('quantidade_minima', 1);
        $localizacao = $request->input('localizacao');

        DB::insert(
            "INSERT INTO epi (nome, ca, descricao, vida_util, data_fabricacao) 
             VALUES (?, ?, ?, ?, ?)",
            [$nome, $ca, $descricao, $vida_util, $data_fabricacao]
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
        $epi = Epi::where('id_epi', $id)->firstOrFail();

        $dados = $request->validate([
            'nome_epi'              => ['required', 'string', 'max:100'],
            'ca'                    => ['nullable', 'string', 'max:20'],
            'descricao'             => ['required', 'string', 'max:300'],
            'vida_util'             => ['required', 'string', 'max:100'],
            'data_fabricacao'       => ['required', 'date'],
            'quantidade_disponivel' => ['required', 'integer', 'min:0'],
            'quantidade_minima'     => ['nullable', 'integer', 'min:0'],
            'localizacao'           => ['required', 'string', 'max:100'],
        ]);

        $epi->update([
            'nome'            => $dados['nome_epi'],
            'ca'              => $dados['ca'],
            'descricao'       => $dados['descricao'],
            'vida_util'       => $dados['vida_util'],
            'data_fabricacao' => $dados['data_fabricacao'],
        ]);

        Estoque::updateOrCreate(
            ['idEpi' => $epi->id_epi],
            [
                'quantidade_disponivel' => $dados['quantidade_disponivel'],
                'quantidade_minima'     => $dados['quantidade_minima'] ?? 1,
                'localizacao'           => $dados['localizacao'] ?? null,
            ]
        );

        return redirect()->route('gerenciarepi', ['id' => $epi->id_epi])->with('sucesso', 'EPI atualizado com sucesso!');
    }

    function excluirepi($id)
    {
        $epi = Epi::where('id_epi', $id)->firstOrFail();
        
        DB::transaction(function () use ($epi) {
            Estoque::where('idEpi', $epi->id_epi)->delete();
            $epi->delete();
        });

        return redirect()->route('gerenciarepi')->with('sucesso', 'EPI excluído com sucesso!');
    }
}
