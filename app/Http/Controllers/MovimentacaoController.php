<?php

namespace App\Http\Controllers;

use App\Models\Devolucao;
use App\Models\Entrega;
use App\Models\Epi;
use App\Models\Estoque;
use App\Models\Item_Devolucao;
use App\Models\MovimentacaoEstoque;
use App\Models\PedidoAbastecimento;
use App\Models\Pedido_Troca;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MovimentacaoController extends Controller
{
    public function gerenciarmovimentacao(Request $request)
    {
        $filtro = $request->query('tipo');

        $movimentacoes = MovimentacaoEstoque::with(['epi', 'usuario'])
            ->when(in_array($filtro, ['Abastecimento', 'Entrega', 'Devolução', 'Troca']), fn($q) => $q->where('tipo_movimentacao', $filtro))
            ->orderByDesc('data_movimentacao')
            ->orderByDesc('id_movimentacao')
            ->get();

        $epis = Epi::with('estoque')->orderBy('nome')->get();
        $usuarios = Usuario::orderBy('nome')->get();
        $pedidosAbastecimento = PedidoAbastecimento::with(['epi', 'fornecedor'])->where('status', 'pendente')->orderBy('data_limite')->get();
        $pedidosTroca = Pedido_Troca::with(['epi', 'usuario'])->where('status', 'pendente')->orderByDesc('data_solicitacao')->get();

        $pedidosTroca = Pedido_Troca::with(['epi', 'usuario'])->where('status', 'pendente')->orderByDesc('data_solicitacao')->get();

        $historicoTrocas = Pedido_Troca::with(['epi', 'usuario'])->where('status', 'aprovado')->orderByDesc('data_solicitacao')->get();

        return view('rge.gerenciarmovimentacao', compact('movimentacoes', 'epis', 'usuarios', 'filtro', 'pedidosAbastecimento', 'pedidosTroca', 'historicoTrocas'));
    }

    public function registrarentrega(Request $request)
    {
        $dados = $request->validate([
            'idEpi'         => 'required|integer|exists:epi,id_epi',
            'idUsuario'     => 'required|integer|exists:usuario,id_usuario',
            'quantidade'    => 'required|integer|min:1',
            'data_entrega'  => 'required|date',
            'local_entrega' => 'nullable|string|max:100',
            'observacao'    => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($dados) {
                $this->atualizarEstoqueEMovimentacao(
                    $dados['idEpi'],
                    $dados['idUsuario'],
                    'Entrega',
                    -$dados['quantidade'],
                    $dados['data_entrega'],
                    null,
                    $dados['local_entrega'] ?? null,
                    $dados['observacao'] ?? null
                );

                Entrega::create([
                    'idUsuario'    => $dados['idUsuario'],
                    'data_entrega' => $dados['data_entrega'],
                    'confirmacao'  => false,
                ]);
            });
        } catch (\RuntimeException $erro) {
            return back()->withErrors(['entrega' => $erro->getMessage()])->withInput();
        }

        return redirect()->route('gerenciarmovimentacao')->with('sucesso', 'Entrega registrada!');
    }

    public function registrardevolucao(Request $request)
    {
        $dados = $request->validate([
            'idEpi'          => 'required|integer|exists:epi,id_epi',
            'idUsuario'      => 'required|integer|exists:usuario,id_usuario',
            'quantidade'     => 'required|integer|min:1',
            'data_devolucao' => 'required|date',
            'condicao'       => 'required|string|max:50',
            'observacao'     => 'nullable|string|max:150',
        ]);

        $entregue = MovimentacaoEstoque::where('idUsuario', $dados['idUsuario'])
            ->where('idEpi', $dados['idEpi'])
            ->where('tipo_movimentacao', 'Entrega')
            ->sum('quantidade');

        $devolvido = MovimentacaoEstoque::where('idUsuario', $dados['idUsuario'])
            ->where('idEpi', $dados['idEpi'])
            ->where('tipo_movimentacao', 'Devolução')
            ->sum('quantidade');

        $emPosse = $entregue - $devolvido;

        if ($dados['quantidade'] > $emPosse) {
            return back()->withErrors(['quantidade' => "O funcionário possui apenas {$emPosse} unidade(s) em posse."])->withInput();
        }

        DB::transaction(function () use ($dados) {
            $devolucao = Devolucao::create([
                'idUsuario'      => $dados['idUsuario'],
                'data_devolucao' => $dados['data_devolucao'],
                'quantidade'     => $dados['quantidade'],
                'condicao'       => $dados['condicao'],
                'observacao'     => $dados['observacao'] ?? null,
            ]);

            Item_Devolucao::create([
                'idDevolucao' => $devolucao->id_devolucao,
                'idEpi'       => $dados['idEpi'],
                'quantidade'  => $dados['quantidade'],
                'condicao'    => $dados['condicao'],
            ]);

            $observacao = "Condição: {$dados['condicao']}" . (!empty($dados['observacao']) ? " - {$dados['observacao']}" : '');


            if ($dados['condicao'] === 'Reutilizável') {
                $this->atualizarEstoqueEMovimentacao(
                    $dados['idEpi'],
                    $dados['idUsuario'],
                    'Devolução',
                    $dados['quantidade'],
                    $dados['data_devolucao'],
                    null,
                    null,
                    $observacao
                );
            } else {

                MovimentacaoEstoque::create([
                    'idEpi'             => $dados['idEpi'],
                    'idUsuario'         => $dados['idUsuario'],
                    'tipo_movimentacao' => 'Devolução',
                    'quantidade'        => $dados['quantidade'],
                    'data_movimentacao' => $dados['data_devolucao'],
                    'observacao'        => $observacao,
                ]);
            }
        });

        return redirect()->route('gerenciarmovimentacao')->with('sucesso', 'Devolução registrada!');
    }

    public function registrarabastecimento(Request $request, $id)
    {
        $dados = $request->validate([
            'validade'   => 'nullable|date',
            'observacao' => 'nullable|string',
        ]);

        DB::transaction(function () use ($id, $dados) {
            $pedido = PedidoAbastecimento::where('id_pedido_abastecimento', $id)->firstOrFail();
            $pedido->update(['status' => 'concluido']);

            $this->atualizarEstoqueEMovimentacao(
                $pedido->idEpi,
                auth()->user()->id_usuario ?? null,
                'Abastecimento',
                $pedido->quantidade,
                now()->toDateString(),
                $dados['validade'] ?? null,
                $pedido->local_entrega ?? null,
                $dados['observacao'] ?? "Recebimento do pedido #{$pedido->id_pedido_abastecimento}"
            );
        });

        return redirect()->route('gerenciarmovimentacao')->with('sucesso', 'Abastecimento confirmado!');
    }

    public function analisartroca(Request $request, $id)
    {
        $dados = $request->validate([
            'acao' => 'required|in:aprovar,recusar',
        ]);

        try {
            DB::transaction(function () use ($id, $dados) {
                $pedido = Pedido_Troca::where('id_pedido_troca', $id)->firstOrFail();

                if ($dados['acao'] === 'recusar') {
                    $pedido->update(['status' => 'recusado']);
                    return;
                }

                $this->atualizarEstoqueEMovimentacao(
                    $pedido->idEpi,
                    $pedido->idUsuario,
                    'Troca',
                    -1,
                    now()->toDateString(),
                    null,
                    null,
                    "Troca aprovada - Motivo: {$pedido->motivo}"
                );

                $pedido->update(['status' => 'aprovado']);
            });
        } catch (\RuntimeException $erro) {
            return back()->withErrors(['troca' => $erro->getMessage()]);
        }

        $mensagem = $dados['acao'] === 'aprovar' ? 'Troca aprovada!' : 'Pedido de troca recusado.';

        return redirect()->route('gerenciarmovimentacao')->with('sucesso', $mensagem);
    }

    private function atualizarEstoqueEMovimentacao($idEpi, $idUsuario, $tipo, $variacao, $data, $validade = null, $local = null, $observacao = null)
    {
        $estoque = Estoque::firstOrCreate(
            ['idEpi' => $idEpi],
            ['quantidade_disponivel' => 0, 'quantidade_minima' => 1]
        );

        if ($variacao < 0 && $estoque->quantidade_disponivel < abs($variacao)) {
            throw new \RuntimeException("Estoque insuficiente! Disponível: {$estoque->quantidade_disponivel}.");
        }

        $estoque->quantidade_disponivel += $variacao;
        $estoque->save();

        MovimentacaoEstoque::create([
            'idEpi'             => $idEpi,
            'idUsuario'         => $idUsuario,
            'tipo_movimentacao' => $tipo,
            'quantidade'        => abs($variacao),
            'data_movimentacao' => $data,
            'validade'          => $validade,
            'local_entrega'     => $local,
            'observacao'        => $observacao,
        ]);
    }
}
