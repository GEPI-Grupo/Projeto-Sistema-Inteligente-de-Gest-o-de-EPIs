<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Gerenciar Movimentações</title>
</head>

<body>
    <section class="historico">
        <?php if (session('sucesso') || session('success')) { ?>
        <div class="alert alert-success">
            {{ session('sucesso') ?? session('success') }}
        </div>
        <?php } ?>

        <?php if ($errors->any()) { ?>
        <div class="alert alert-danger">
            <?php foreach ($errors->all() as $erro) { ?>
            <p>{{ $erro }}</p>
            <?php } ?>
        </div>
        <?php } ?>


        <div class="buttonmov">
            <button type="button" onclick="document.getElementById('fazerentrega').showModal()">Fazer Entrega</button>
            <button type="button" onclick="document.getElementById('registrardevolucao').showModal()">Registrar
                Devolução</button>
            <button type="button" onclick="document.getElementById('registrarabastecimento').showModal()">Registrar
                Abastecimento</button>
            <button type="button" onclick="document.getElementById('analisartroca').showModal()">Analisar
                Troca</button>
        </div>

        <?php if (count($movimentacoes) > 0) { ?>
        <h2>Histórico de Movimentações Efetuadas</h2>
        <table>
            <thead>
                <tr>
                    <th>Funcionário</th>
                    <th>EPI</th>
                    <th>Data</th>
                    <th>Tipo de Movimentação</th>
                    <th>Quantidade</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($movimentacoes as $movimentacao) { ?>
                <tr>
                    <td>{{ $movimentacao->usuario->nome ?? '—' }}</td>
                    <td>{{ $movimentacao->epi->nome ?? '—' }}</td>
                    <td>{{ $movimentacao->data_movimentacao }}</td>
                    <td>{{ $movimentacao->tipo_movimentacao }}</td>
                    <td>{{ $movimentacao->quantidade }}</td>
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
        <header class="dialog-header">
            <h3>Fazer Entrega</h3>
            <button type="button" onclick="this.closest('dialog').close()">X</button>
        </header>
        <form action="{{ route('registrarentrega') }}" method="POST">
            @csrf
            <input type="hidden" name="tipo_movimentacao" value="Entrega">
            <input type="hidden" name="data_entrega" value="{{ date('Y-m-d') }}">

            <label for="entrega_usuario">Funcionário:</label>
            <select name="idUsuario" id="entrega_usuario" required>
                <option value="">Selecione um funcionário</option>
                <?php foreach ($usuarios as $usuario) { ?>
                <option value="{{ $usuario->id_usuario }}">{{ $usuario->nome }}</option>
                <?php } ?>
            </select>

            <label for="entrega_epi">EPI:</label>
            <select name="idEpi" id="entrega_epi" required>
                <option value="">Selecione um EPI</option>
                <?php foreach ($epis as $epi) { ?>
                <?php $saldo = $epi->estoque->quantidade_disponivel ?? 0; ?>
                <?php if ($saldo > 0) { ?>
                <option value="{{ $epi->id_epi }}">
                    {{ $epi->nome }} (Disponível: {{ $saldo }})
                </option>
                <?php } ?>
                <?php } ?>
            </select>

            <label for="entrega_quantidade">Quantidade:</label>
            <input type="number" name="quantidade" id="entrega_quantidade" min="1" required>

            <button type="submit">Registrar Entrega</button>
            <button type="button" onclick="this.closest('dialog').close()">Cancelar</button>
        </form>
    </dialog>

    <dialog class="registrardevolucao" id="registrardevolucao">
        <header class="dialog-header">
            <h3>Registrar Devolução</h3>
            <button type="button" onclick="this.closest('dialog').close()">X</button>
        </header>
        <form action="{{ route('registrardevolucao') }}" method="POST">
            @csrf
            <input type="hidden" name="tipo_movimentacao" value="Devolução">
            <input type="hidden" name="data_devolucao" value="{{ date('Y-m-d') }}">

            <label for="devolucao_usuario">Funcionário:</label>
            <select name="idUsuario" id="devolucao_usuario" required>
                <option value="">Selecione um funcionário</option>
                <?php foreach ($usuarios as $usuario) { ?>
                <option value="{{ $usuario->id_usuario }}">{{ $usuario->nome }}</option>
                <?php } ?>
            </select>

            <label for="devolucao_epi">EPI:</label>
            <select name="idEpi" id="devolucao_epi" required>
                <option value="">Selecione um EPI</option>
                <?php foreach ($epis as $epi) { ?>
                <option value="{{ $epi->id_epi }}">{{ $epi->nome }}</option>
                <?php } ?>
            </select>

            <label for="devolucao_quantidade">Quantidade:</label>
            <input type="number" name="quantidade" id="devolucao_quantidade" min="1" required>

            <label for="devolucao_condicao">Condição:</label>
            <select name="condicao" id="devolucao_condicao" required>
                <option value="">Selecione a condição do EPI</option>
                <option value="Reutilizável">Reutilizável (Readicionado no estoque)</option>
                <option value="Danificado">Danificado (não adicionar ao estoque)</option>
            </select>

            <button type="submit">Registrar Devolução</button>
            <button type="button" onclick="this.closest('dialog').close()">Cancelar</button>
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
                <button type="button" onclick="this.closest('dialog').close()">Cancelar</button>
            </form>
        </article>
        <?php } ?>
        <?php } else { ?>
        <p>Nenhum pedido de abastecimento pendente.</p>
        <?php } ?>
    </dialog>
</body>

</html>
