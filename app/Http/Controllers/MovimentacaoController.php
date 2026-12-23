<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Devolucao;
use App\Models\Entrega;
use App\Models\Epi;
use App\Models\Estoque;
use App\Models\Item_Devolucao;
use App\Models\MovimentacaoEstoque;
use App\Models\PedidoAbastecimento;
use App\Models\Pedido_Troca;
use App\Models\Usuario;

class MovimentacaoController extends Controller
{
    public function gerenciarmovimentacao(Request $request)
    {
        $movimentacoes = MovimentacaoEstoque::with('estoque', 'usuario')->get();
        return view('rge.gerenciarmovimentacao', compact('movimentacoes'));
    }
    
}    