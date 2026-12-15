<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Estoque - Sistema de Gestão de EPIs</title>
</head>

<body>

    <header class="topbar">
        <section>
            <h1>Sistema de Gestão de EPIs</h1>
            <p>Controle de Estoque</p>
            <a href="{{ route('admhome') }}">&larr; Voltar ao Painel</a>
        </section>
        <section class="topbar-right">
            <p class="pills">
                <span class="pill-green">Administrador</span>
                <span class="pill-green">Ativo</span>
            </p>
            <strong>&#128100; {{ Auth::user()->name ?? 'Administrador' }}</strong>
        </section>
    </header>

    <main class="content">

        @if (session('sucesso'))
        <p class="alert-sucesso">{{ session('sucesso') }}</p>
        @endif

        @if ($errors->any())
        <section class="alert-erro">
            <ul>
                @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </section>
        @endif


        <section class="kpi-grid">
            <article class="kpi-card">
                <span class="kpi-icon">&#128230;</span>
                <p class="kpi-info">
                    <span>EPIs em estoque</span>
                    <strong>{{ $totalEmEstoque }}</strong>
                </p>
            </article>

            <article class="kpi-card">
                <span class="kpi-icon">&#9888;&#65039;</span>
                <p class="kpi-info">
                    <span>EPIs Abaixo</span>
                    <strong>{{ $totalAbaixo }}</strong>
                </p>
            </article>

            <article class="kpi-card">
                <span class="kpi-icon">&#10060;</span>
                <p class="kpi-info">
                    <span>EPIs Esgotado</span>
                    <strong>{{ $totalEsgotado }}</strong>
                </p>
            </article>
        </section>


        <form action="{{ route('estoque.index') }}" method="GET" class="filter-row">
            <input type="text" name="busca" value="{{ request('busca') }}" placeholder="Pesquisar pelo nome ou ID...">
            <select name="situacao" onchange="this.form.submit()">
                <option value="Todos" {{ request('situacao') == 'Todos' ? 'selected' : '' }}>Situação: Todos</option>
                <option value="Disponivel" {{ request('situacao') == 'Disponivel' ? 'selected' : '' }}>Disponível</option>
                <option value="Abaixo" {{ request('situacao') == 'Abaixo' ? 'selected' : '' }}>Abaixo</option>
                <option value="Esgotado" {{ request('situacao') == 'Esgotado' ? 'selected' : '' }}>Esgotado</option>
            </select>
        </form>


        <section class="action-row">
            <button type="button" class="btn-verde-grande" onclick="abrirModal('modalSeletor')">
                &#128230; + Registrar movimentação no Estoque
            </button>
            <button type="button" class="btn-verde-grande" onclick="abrirModal('modalAbastecimento')">
                &#128230; Fazer pedido de abastecimento
            </button>
        </section>


        <section class="panel-card">
            <header class="panel-header">
                <hgroup>
                    <h2>Posição atual do estoque</h2>
                    <p>Quantidade disponível sincronizada automaticamente com entradas, entregas e devoluções reutilizáveis.</p>
                </hgroup>
                <span class="badge-itens">{{ $estoques->count() }} Itens</span>
            </header>

            <table>
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Equipamento</th>
                        <th>Qtd. Disponível</th>
                        <th>Situação</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($estoques as $item)
                    <tr>
                        <td>#{{ $item->id_estoque }}</td>
                        <td>{{ $item->epi->nome ?? 'EPI #' . $item->idEpi }}</td>
                        <td>{{ $item->quantidade_disponivel }}</td>
                        <td>{{ $item->situacao }}</td>
                        <td>
                            <button type="button" class="btn-editar"
                                onclick="abrirModalEditar({{ $item->id_estoque }}, {{ $item->quantidade_disponivel }}, {{ $item->quantidade_minima }}, '{{ $item->localizacao }}')">
                                Editar
                            </button>
                            <form action="{{ route('estoque.destroy', $item->id_estoque) }}" method="POST" onsubmit="return confirm('Remover este item do estoque?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-excluir">Excluir</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">Nenhum equipamento registrado no estoque ainda.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </section>


        <section class="panel-card">

            <header class="panel-header">
                <h2>Histórico de movimentação em estoque</h2>
            </header>
            
            <table>

                <thead>
                    <tr>

                        <th>Data</th>
                        <th>Tipo de movimentação</th>
                        <th>Equipamento</th>
                        <th>Quantidade</th>
                    </tr>
                </thead>
                <tbody>

                    @forelse ($historico as $mov)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($mov->data_movimentacao)->format('d/m/Y') }}</td>
                        <td>{{ $mov->tipo_movimentacao }}</td>
                        <td>{{ $mov->epi->nome ?? 'EPI #' . $mov->idEpi }}</td>
                        <td>{{ $mov->quantidade }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">Nenhuma movimentação registrada ainda.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>

    <section id="modalSeletor" class="modal-overlay" onclick="fecharSeClicarFora(event, 'modalSeletor')">
        <article class="modal-seletor-box">
            <h3>Selecionar o tipo de movimentação</h3>
            <nav class="seletor-btns">
                <button type="button" class="btn-opcao-mov" onclick="trocarModal('modalSeletor', 'modalDevolucao')">&#10003; Devolução</button>
                <button type="button" class="btn-opcao-mov" onclick="trocarModal('modalSeletor', 'modalEntrega')">&#10003; Entrega</button>
                <button type="button" class="btn-opcao-mov" onclick="trocarModal('modalSeletor', 'modalAbastecimento')">&#10003; Abastecimento</button>
                <button type="button" class="btn-cancelar-modal" onclick="fecharModal('modalSeletor')">Fechar</button>
            </nav>
        </article>
        </section>

        <section id="modalEntrega" class="modal-overlay" onclick="fecharSeClicarFora(event, 'modalEntrega')">
            <article class="modal-form-box">
                <header class="modal-form-header">
                    <span>&#128666;</span>
                    <hgroup>
                        <h2>Registrar Entrega de EPI</h2>
                        <
                            p>Associe um EPI a um funcionário e registre a entrega</p>
                    </hgroup>
                </header>

                <form action="{{ route('estoque.movimentar') }}" method="POST" class="modal-two-cols">
                    @csrf
                    <input type="hidden" name="tipo_movimentacao" value="Entrega">


                    <fieldset class="cream-panel">
                        <section class="form-grid-2">
                            <p class="field-box">
                                <label>Funcionário</label>
                                <select name="idUsuario" required onchange="atualizarResumo('entrega', this)">
                                    <option value="">Selecione...</option>
                                    @foreach ($funcionarios as $func)
                                    <option value="{{ $func->id_usuario }}">{{ $func->nome }}</option>
                                    @endforeach
                                </select>
                            </p>

                            <p class="field-box">
                                <label>EPIs</label>
                                <select name="idEpi" required onchange="atualizarResumoEpi('entrega', this)">
                                    <option value="">Selecione o EPI...</option>
                                    @foreach ($epis as $epi)
                                    <option value="{{ $epi->id_epi }}">{{ $epi->nome }}</option>
                                    @endforeach
                                </select>
                            </p>
                        </section>

                        <section class="form-grid-2">
                            <p class="field-box">
                                <label>Data de Entrega</label>
                                <input type="date" name="data_movimentacao" value="{{ date('Y-m-d') }}" required>
                            </p>
                            <p class="field-box">
                                <label>Quantidade</label>
                                <input type="number" name="quantidade" value="1" min="1" required oninput="document.getElementById('resumo-entrega-qtd').innerText = 'Quantidade: ' + this.value">
                            </p>
                        </section>

                        <section class="form-grid-2">
                            <p class="field-box">
                                <label>Validade</label>
                                <input type="date" name="validade" onchange="document.getElementById('resumo-entrega-val').innerText = 'Validade: ' + this.value">
                            </p>
                            <p class="field-box">
                                <label>Local de Entrega</label>
                                <input type="text" name="local_entrega" placeholder="Ex: Produção / Almoxarifado">
                            </p>
                        </section>

                        <p class="field-box">
                            <label>Observações (Opcional)</label>
                            <textarea name="observacao" rows="3" placeholder="Digite algo..."></textarea>
                        </p>

                        <footer class="modal-footer-btns">
                            <button type="submit" class="btn-confirmar-modal">&#10003; REGISTRAR E CONFIRMAR A ENTREGA</button>
                            <button type="button" class="btn-cancelar-modal" onclick="fecharModal('modalEntrega')">&larr; CANCELAR</button>
                        </footer>
                    </fieldset>

                    <aside class="cream-panel">
                        <strong>Resumo da Entrega</strong>
                        <p class="resumo-card-verde" id="resumo-entrega-epi">&#129686; Selecione um EPI</p>
                        <p class="resumo-pill" id="resumo-entrega-user">&#128100; Funcionário não selecionado</p>
                        <p class="resumo-pill" id="resumo-entrega-qtd">&#128230; Quantidade: 1</p>
                        <p class="resumo-pill" id="resumo-entrega-val">&#128197; Validade: --/--/----</p>
                    </aside>
                </form>
            </article>
        </section>
        <!--  -->
        <section id="modalDevolucao" class="modal-overlay" onclick="fecharSeClicarFora(event, 'modalDevolucao')">
            <article class="modal-form-box">
                <header class="modal-form-header">
                    <span>&#8634;</span>
                    <hgroup>
                        <h2>Registrar Devolução de EPI</h2>
                        <p>Registre a devolução reutilizável para retornar ao estoque</p>
                    </hgroup>
                </header>

                <form action="{{ route('estoque.movimentar') }}" method="POST" class="modal-two-cols">
                    @csrf
                    <input type="hidden" name="tipo_movimentacao" value="Devolução">

                    <fieldset class="cream-panel">
                        <section class="form-grid-2">
                            <p class="field-box">
                                <label>Funcionário</label>
                                <select name="idUsuario" required onchange="atualizarResumo('dev', this)">
                                    <option value="">Selecione...</option>
                                    @foreach ($funcionarios as $func)
                                    <option value="{{ $func->id_usuario }}">{{ $func->nome }}</option>
                                    @endforeach
                                </select>
                            </p>
                            <p class="field-box">
                                <label>EPIs</label>
                                <select name="idEpi" required onchange="atualizarResumoEpi('dev', this)">
                                    <option value="">Selecione o EPI...</option>
                                    @foreach ($epis as $epi)
                                    <option value="{{ $epi->id_epi }}">{{ $epi->nome }}</option>
                                    @endforeach
                                </select>
                            </p>
                        </section>

                        <section class="form-grid-2">
                            <p class="field-box">
                                <label>Data de Devolução</label>
                                <input type="date" name="data_movimentacao" value="{{ date('Y-m-d') }}" required>
                            </p>
                            <p class="field-box">
                                <label>Quantidade</label>
                                <input type="number" name="quantidade" value="1" min="1" required oninput="document.getElementById('resumo-dev-qtd').innerText = 'Quantidade: ' + this.value">
                            </p>
                        </section>

                        <p class="field-box">
                            <label>Observações (Opcional)</label>
                            <textarea name="observacao" rows="4" placeholder="Condição do equipamento devolvido..."></textarea>
                        </p>

                        <footer class="modal-footer-btns">
                            <button type="submit" class="btn-confirmar-modal">&#10003; REGISTRAR E CONFIRMAR DEVOLUÇÃO</button>
                            <button type="button" class="btn-cancelar-modal" onclick="fecharModal('modalDevolucao')">&larr; CANCELAR</button>
                        </footer>
                    </fieldset>

                    <aside class="cream-panel">
                        <strong>Resumo da Devolução</strong>
                        <p class="resumo-card-verde" id="resumo-dev-epi">&#129686; Selecione um EPI</p>
                        <p class="resumo-pill" id="resumo-dev-user">&#128100; Funcionário não selecionado</p>
                        <p class="resumo-pill" id="resumo-dev-qtd">&#128230; Quantidade: 1</p>
                    </aside>
                </form>
            </article>
        </section>

        <section id="modalAbastecimento" class="modal-overlay" onclick="fecharSeClicarFora(event, 'modalAbastecimento')">
            <article class="modal-form-box">
                <header class="modal-form-header">
                    <span>&#128230;</span>
                    <hgroup>
                        <h2>Registrar Abastecimento de EPI</h2>
                        <p>Adicione novas unidades ao saldo do almoxarifado</p>
                    </hgroup>
                </header>

                <form action="{{ route('estoque.movimentar') }}" method="POST" class="modal-two-cols">
                    @csrf
                    <input type="hidden" name="tipo_movimentacao" value="Abastecimento">

                    <fieldset class="cream-panel">
                        <section class="form-grid-2">
                            <p class="field-box">
                                <label>Responsável</label>
                                <select name="idUsuario" onchange="atualizarResumo('abast', this)">
                                    <option value="">Selecione...</option>
                                    @foreach ($funcionarios as $func)
                                    <. option value="{{ $func->id_usuario }}">{{ $func->nome }}</option>
                                        @endforeach
                                </select>
                            </p>
                            <p class="field-box">
                                <label>EPIs</label>
                                <select name="idEpi" required onchange="atualizarResumoEpi('abast', this)">
                                    <option value="">Selecione o EPI...</option>
                                    @foreach ($epis as $epi)
                                    <option value="{{ $epi->id_epi }}">{{ $epi->nome }}</option>
                                    @endforeach
                                </select>
                            </p>
                        </section>



                        <section class="form-grid-2">
                            <p class="field-box">
                                <label>Data de Abastecimento</label>
                                < input type="date" name="data_movimentacao" value="{{ date('Y-m-d') }}" required>
                            </p>
                            <p class="field-box">
                                <label>Quantidade</label>
                                <input type="number" name="quantidade" value="1" min="1" required oninput="document.getElementById('resumo-abast-qtd').innerText = 'Quantidade: ' + this.value">
                            </p>
                        </section>

                        <section class="form-grid-2">
                            <p class="field-box">
                                <label>Validade do Lote</label>
                                <input type="date" name="validade" onchange="document.getElementById('resumo-abast-val').innerText = 'Validade: ' + this.value">
                            </p>
                            <p class="field-box">
                                <label>Local de Armazenamento</label>
                                <input type="text" name="local_entrega" placeholder="Ex: Prateleira A1">
                            </p>
                        </section>

                        <p class="field-box">
                            <label>Observações (Opcional)</label>
                            <textarea name="observacao" rows="3" placeholder="Número da nota fiscal ou lote..."></textarea>
                        </p>



                        <footer class="modal-footer-btns">
                            <button type="submit" class="btn-confirmar-modal">&#10003; REGISTRAR ABASTECIMENTO</button>
                            <button type="button" class="btn-cancelar-modal" onclick="fecharModal('modalAbastecimento')">&larr; CANCELAR</button>
                        </footer>
                    </fieldset>

                    <aside class="cream-panel">
                        <strong>Resumo do Abastecimento</strong>
                        <p class="resumo-card-verde" id="resumo-abast-epi">&#129686; Selecione um EPI</p>
                        <p class="resumo-pill" id="resumo-abast-user">&#128100; Responsável</p>
                        <p class="resumo-pill" id="resumo-abast-qtd">&#128230; Quantidade: 1</p>
                        <p class="resumo-pill" id="resumo-abast-val">&#128197; Validade: --/--/----</p>
                    </aside>
                </form>
            </article>
        </section>

        <section id="modalEditar" class="modal-overlay" onclick="fecharSeClicarFora(event, 'modalEditar')">
            <article class="modal-seletor-box">
                <h3>Editar Posição de Estoque</h3>
                <form id="formEditarEstoque" method="POST" class="seletor-btns">
                    @csrf
                    @method('PUT')

                    <p class="field-box">
                        <label>Quantidade Disponível</label>
                        <input type="number" id="edit_qtd" name="quantidade_disponivel" min="0" required>
                    </p>

                    <p class="field-box">
                        <label>Estoque Mínimo (Alerta)</label>
                        <input type="number" id="edit_min" name="quantidade_minima" min="0" required>
                    </p>

                    <p class="field-box">
                        <label>Localização</label>
                        <input type="text" id="edit_loc" name="localizacao" required>
                    </p>

                    <button type="submit" class="btn-opcao-mov">Salvar Alterações</button>
                    <button type="button" class="btn-cancelar-modal" onclick="fecharModal('modalEditar')">Cancelar</button>
                </form>
            </article>
        </section>

        <!-- java -->
        <script>
            function abrirModal(id) {
                document.getElementById(id).style.display = 'flex';
            }

            function fecharModal(id) {
                document.getElementById(id).style.display = 'none';
            }

            function trocarModal(atual, proximo) {
                fecharModal(atual);
                abrirModal(proximo);
            }

            function fecharSeClicarFora(event, id) {
                if (event.target.id === id) {
                    fecharModal(id);
                }
            }

            function atualizarResumo(prefixo, selectElement) {
                const texto = selectElement.options[selectElement.selectedIndex].text;
                document.getElementById('resumo-' + prefixo + '-user').innerText = '👤 ' + texto;
            }

            function atualizarResumoEpi(prefixo, selectElement) {
                const texto = selectElement.options[selectElement.selectedIndex].text;
                document.getElementById('resumo-' + prefixo + '-epi').innerText = '🪖 ' + texto;
            }

            function abrirModalEditar(id, qtd, min, loc) {
                document.getElementById('formEditarEstoque').action = '/estoque/' + id;
                document.getElementById('edit_qtd').value = qtd;
                document.getElementById('edit_min').value = min;
                document.getElementById('edit_loc').value = loc;
                abrirModal('modalEditar');
            }
        </script>

</body>

</html>