<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <section class="historico">
        <?php if (session('success')) { ?>
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        <?php } ?>
        <div class="buttonmov">
            <button type="submit" onclick="document.getElementById('fazerentrega').showModal()">Fazer Entrega</button>
            <button type="submit" onclick="document.getElementById('registrardevolucao').showModal()">Registrar
                Devolução</button>
            <button type="submit" onclick="document.getElementById('registrarabastecimento').showModal()">Registrar
                Abastecimento</button>
            <button type="submit" onclick="document.getElementById('analisartroca').showModal()">Analisar
                Troca</button>
        </div>
        <?php if (count($movimentacoes) > 0) { ?>
        <h2>Histórico de Movimentações efeituadas</h2>
        <table>
            <thead>
                <tr>
                    <th>Funcionário</th>
                    <th>Data</th>
                    <th>Tipo de Movimentação</th>
                    <th>Quantidade</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($movimentacoes as $movimentacao) { ?>
                <tr>
                    <td>{{ $movimentacao->funcionario->nome }}</td>
                    <td>{{ $movimentacao->data }}</td>
                    <td>{{ $movimentacao->tipo_movimentacao }}</td>
                    <td>{{ $movimentacao->quantidade }}</td>
                    <td>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <?php } else { ?>
        <div class="alert alert-info">
            Nenhuma movimentação encontrada.
        </div>
        <?php } ?>
    </section>
    <dialog class="fazerentrega" id="fazerentrega">
        <h3>Fazer Entrega</h3>
        <form action="{{ route('registrarentrega') }}" method="POST">
            @csrf
            <label for="funcionario">Funcionário:</label>
            <select name="funcionario_id" id="funcionario" required>
                <option value="">Selecione um funcionário</option>
                @foreach ($usuarios as $usuario)
                    <option value="{{ $usuario->id }}">{{ $usuario->nome }}</option>
                @endforeach
            </select>
            <label for="epi">EPI:</label>
           
            <select name="epi_id" id="epi" required>
                <option value="">Selecione um EPI</option>
                @foreach ($epis as $epi)
                    <option value="{{ $epi->id }}">{{ $epi->nome }}</option>
                @endforeach
            </select>
            <label for="quantidade">Quantidade:</label>
            <input type="number" name="quantidade" id="quantidade" min="1" required>
            <button type="submit">Registrar Entrega</button>
        </form>
    </dialog>
    <dialog class="registrardevolucao" id="registrardevolucao">
        <h3>Registrar Devolução</h3>
        <form action="{{ route('registrardevolucao') }}" method="POST">
            @csrf
            <label for="funcionario">Funcionário:</label>
            <select name="funcionario_id" id="funcionario" required>
                <option value="">Selecione um funcionário</option>
                @foreach ($usuarios as $usuario)
                    <option value="{{ $usuario->id }}">{{ $usuario->nome }}</option>
                @endforeach
            </select>
            <label for="epi">EPI:</label>
            <select name="epi_id" id="epi" required>
                <option value="">Selecione um EPI</option>
                @foreach ($epis as $epi)
                    <option value="{{ $epi->id }}">{{ $epi->nome }}</option>
                @endforeach
            </select>
            <label for="quantidade">Quantidade:</label>
            <input type="number" name="quantidade" id="quantidade" min="1" required>
            <button type="submit">Registrar Devolução</button>
        </form>
    </dialog>

    <dialog class="registrarabastecimento" id="registrarabastecimento">
        <header class="dialog-header">
            <h3>Pedidos de Abastecimento Pendentes</h3>
            <button type="button" onclick="this.closest('dialog').close()">X</button>
        </header>

        <?php if ($pedidosAbastecimento->count() > 0) { ?>
        <?php foreach ($pedidosAbastecimento as $pedido) { ?>
        <article class="pedido-card">
            <div class="pedido-info">
                <strong>Pedido #{{ $pedido->id_pedido_abastecimento }} — {{ $pedido->epi->nome ?? '—' }}</strong>
                <span>Fornecedor: {{ $pedido->fornecedor->nome ?? '—' }}</span>
                <span>Qtd: {{ $pedido->quantidade }} un. | Limite:
                    {{ \Carbon\Carbon::parse($pedido->data_limite)->format('d/m/Y') }}</span>
                <span>Local: {{ $pedido->local_entrega ?? '—' }}</span>
            </div>

            <form action="{{ route('registrarabastecimento', $pedido->id_pedido_abastecimento) }}" method="POST"
                class="pedido-form">
                @csrf
                <input type="date" name="validade" title="Validade (opcional)">
                <input type="text" name="observacao" placeholder="Obs (opcional)">
                <button type="submit">Confirmar Recebimento</button>
            </form>
        </article>
        <?php } ?>
        <?php } else { ?>
        <p>Nenhum pedido de abastecimento pendente.</p>
        <?php } ?>
    </dialog>
</body>

</html>
