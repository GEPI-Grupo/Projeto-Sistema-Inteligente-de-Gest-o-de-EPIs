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
     <section id="modalEntrega" class="modal-overlay" onclick="fecharSeClicarFora(event, 'modalEntrega')">
        <article class="modal-form-box">
            <header class="modal-form-header">
                <span>&#128666;</span>
                <hgroup>
                    <h2>Registrar Entrega de EPI</h2>
                    <p>Associe um EPI a um funcionário e registre a entrega</p>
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
                                    <option value="{{ $func->id_usuario }}">{{ $func->nome }}</option>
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
                            <input type="date" name="data_movimentacao" value="{{ date('Y-m-d') }}" required>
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
</body>
</html>