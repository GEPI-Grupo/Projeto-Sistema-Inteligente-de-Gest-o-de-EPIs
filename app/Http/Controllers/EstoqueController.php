<?php

namespace App\Http\Controllers;

use App\Models\Epi;
use App\Models\Estoque;
use App\Models\MovimentacaoEstoque;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EstoqueController extends Controller
{
    public function index(Request $request){
        // carrega os itens que estao no estoque com nome epi
        $todosEstoques = Estoque::with('epi')->get();
        
        $totalEmEstoque = $todosEstoques->sum('quantidade_disponivel');
        $totalAbaixo = $todosEstoques->filter(fn($item) => $item->$situacao === 'Abaixo')->count();
        $totalEsgotado = $todosEstoques->filter(fn($item) => $item->$situacao === 'Esgotado')->count();
   
        $estoque = $todosEstoques;

        if($request->filled('busca')){
            $busca = mb_strtolower($request->busca);
            $estoques = $estoques->filter(function ($item) use ($busca){
                $nome = mb_strtolower($item->epi->nome ?? '');
                $id = (string) $item->id_estoque;
                return str_contains($nome, $busca) || $id === $busca || "#{$id}" === $busca;
            });

        if ($request->filled('situacao') && $request->situacao !== 'Todos'){
                $estoque = $estoque->filter(fn($item) => $item->situacao === $request->situacao);
            }
        
        $epi = Epi::orderBy('nome')->get();
        $funcionarios = Usuario::orderBy('nome')->get();
        $historico = MovimentacaoEstoque::with('epi')->orderByDesc('id_movimentacao')->limit(15)-get();

        return view('estoque.index', compact(
            'estoques',
            'totalEmEstoque',
            'totalAbaixo',
            'totalEsgotado',
            'epis',
            'funcionarios',
            'historico'
        ));
        }
    
    public function movimentar(Request $request){
        $dados = $request-validate([
            'tipo_movimentacao' => ['required', 'in:Abastecimento,Entrega,Devolução'],
            'idEpi' => ['required', 'exists:epi,id_epi'],
            'idUsuario' => ['nullable', 'exists:usuario,id_usuario'],
            'quantidade' => ['required', 'integer', 'min:1'],
            'data_movimentacao' => ['required', 'date'],
            'validade' => ['nullable', 'date'],
            'local_entrega' => ['nullable', 'string', 'max:100'],
            'validade' => ['nullable', 'string', 'max:500'],
        ]);

        $estoque = Estoque::firstOcreate(
            ['idEpi' => $dados['idEpi']],
            ['quantidade_disponivel' => 0, 'quantidade_minima' => 10, 'localizacao' => 'Almoxarifado']
        );

    }
    }

}
