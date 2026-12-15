<?php

namespace App\Http\Controllers;


 use App\Models\Fornecedor;
 use App\Models\PedidoAbastecimento;
use App\Models\Epi;
use App\Models\Estoque;
use App\Models\MovimentacaoEstoque;
use App\Models\PedidoAbastecimento;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EstoqueController extends Controller
{
    public function index(Request $request)
    {
        // Carrega os itens que estão no estoque com nome do EPI
        $todosEstoques = Estoque::with('epi')->get();

        $totalEmEstoque = $todosEstoques->sum('quantidade_disponivel');
        $totalAbaixo    = $todosEstoques->filter(fn($item) => $item->situacao === 'Abaixo')->count();
        $totalEsgotado  = $todosEstoques->filter(fn($item) => $item->situacao === 'Esgotado')->count();

        $estoques = $todosEstoques;

        if ($request->filled('busca')) {
            $busca = mb_strtolower($request->busca);
            $estoques = $estoques->filter(function ($item) use ($busca) {
                $nome = mb_strtolower($item->epi->nome ?? '');
                $id   = (string) $item->id_estoque;
                return str_contains($nome, $busca) || $id === $busca || "#{$id}" === $busca;
            });
        }

        if ($request->filled('situacao') && $request->situacao !== 'Todos') {
            $estoques = $estoques->filter(fn($item) => $item->situacao === $request->situacao);
        }

        $epis         = Epi::orderBy('nome')->get();
        $funcionarios = Usuario::orderBy('nome')->get();
        $historico    = MovimentacaoEstoque::with('epi')->orderByDesc('id_movimentacao')->limit(15)->get();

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

    public function movimentar(Request $request)
    {
        $dados = $request->validate([
            'tipo_movimentacao' => ['required', 'in:Abastecimento,Entrega,Devolução'],
            'idEpi'             => ['required', 'exists:epi,id_epi'],
            'idUsuario'         => ['nullable', 'exists:usuario,id_usuario'],
            'quantidade'        => ['required', 'integer', 'min:1'],
            'data_movimentacao' => ['required', 'date'],
            'validade'          => ['nullable', 'date'],
            'local_entrega'     => ['nullable', 'string', 'max:100'],
            'observacao'        => ['nullable', 'string', 'max:500'],
        ]);

        $estoque = Estoque::firstOrCreate(
            ['idEpi' => $dados['idEpi']],
            ['quantidade_disponivel' => 0, 'quantidade_minima' => 10, 'localizacao' => 'Almoxarifado']
        );

        if ($dados['tipo_movimentacao'] === 'Entrega' && $estoque->quantidade_disponivel < $dados['quantidade']) {
            return back()->withErrors([
                'quantidade' => "Saldo insuficiente! Disponível em estoque: {$estoque->quantidade_disponivel} unidade(s)."
            ]);
        }

        DB::transaction(function () use ($dados, $estoque) {
            if ($dados['tipo_movimentacao'] === 'Entrega') {
                $estoque->quantidade_disponivel -= $dados['quantidade'];
            } else {
                $estoque->quantidade_disponivel += $dados['quantidade'];
            }
            $estoque->save();

            MovimentacaoEstoque::create($dados);

            if ($dados['tipo_movimentacao'] === 'Entrega' && !empty($dados['idUsuario'])) {
                $idEntrega = DB::table('entrega')->insertGetId([
                    'idUsuario'    => $dados['idUsuario'],
                    'data_entrega' => $dados['data_movimentacao'],
                    'confirmacao'  => true,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);

                DB::table('compoe')->insert([
                    'idEntrega' => $idEntrega,
                    'idEpi'     => $dados['idEpi'],
                ]);
            }

            if ($dados['tipo_movimentacao'] === 'Devolução' && !empty($dados['idUsuario'])) {
                $idDevolucao = DB::table('devolucao')->insertGetId([
                    'idUsuario'      => $dados['idUsuario'],
                    'data_devolucao' => $dados['data_movimentacao'],
                    'quantidade'     => $dados['quantidade'],
                    'condicao'       => 'Devolvido no estoque',
                    'observacao'     => $dados['observacao'] ?? null,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);

                DB::table('item_devolucao')->insert([
                    'idDevolucao' => $idDevolucao,
                    'idEpi'       => $dados['idEpi'],
                    'quantidade'  => $dados['quantidade'],
                    'condicao'    => 'Reutilizável',
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }
        });

        return redirect()->route('estoque.index')->with('sucesso', "{$dados['tipo_movimentacao']} registrada com sucesso!");
    }

    public function solicitarAbastecimento(Request $request){
        $dados = $request->validate([
            'idFornecedor' => ['required', 'exists:fornecedor,id_fornecedor'],
            'idEpi' => ['required', 'exists:epi,id_epi'],
            'quantidade' => ['required', 'integer', 'min:1'],
            'data_limite' => ['required', 'date'],
            'local_entrega' => ['required', 'string', 'max:100']
        ]);
        $dados['status'] = 'Pendente';

        PedidoAbastecimento::create($dados);
        return redirect()->route('estoque.index')->with('sucesso', 'Pedido de abastecimento enviado ao fornecedor com sucesso');
    }

    public function update(Request $request, $id)
    {
        $dados = $request->validate([
            'quantidade_disponivel' => ['required', 'integer', 'min:0'],
            'quantidade_minima'     => ['required', 'integer', 'min:0'],
            'localizacao'           => ['required', 'string', 'max:100'],
        ]);

        $estoque = Estoque::findOrFail($id);
        $estoque->update($dados);

        return redirect()->route('estoque.index')->with('sucesso', 'Posição de estoque atualizada!');
    }

    public function destroy($id)
    {
        Estoque::findOrFail($id)->delete();
        return redirect()->route('estoque.index')->with('sucesso', 'Item removido do controle de estoque.');
    }
}
