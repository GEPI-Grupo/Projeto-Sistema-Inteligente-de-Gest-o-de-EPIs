<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar EPIs</title>
</head>

<body>
    <section class="historico">
        <div>
            <?php if (session('sucesso')) { ?>
            <p><?= htmlspecialchars(session('sucesso')) ?></p>
            <?php } ?>
            <form action="{{ route('gerenciarepi') }}" method="GET" class="barra-pesquisa">
                <input type="text" name="busca" placeholder="Buscar por nome ou CA  ..."
                    value="{{ request('busca') }}">
                <button type="submit">Pesquisar</button>

                @if (request('busca'))
                    <a href="{{ route('gerenciarepi') }}">Limpar</a>
                @endif
            </form>
            <?php if ($epis->count() > 0) { ?>




            <h2>Equipamentos cadastrados</h2>

            <?php foreach ($epis as $epi) { ?>
            <article class="epis">
                <div>
                    <h3><?= htmlspecialchars($epi->nome) ?></h3>
                    <p>CA: <?= htmlspecialchars($epi->ca ?? '—') ?></p>

                    <button type="button"
                        onclick="document.getElementById('modalEditar-<?= $epi->id_epi ?>').showModal()">
                        Editar
                    </button>

                    <button type="button"
                        onclick="document.getElementById('modalConsultar-<?= $epi->id_epi ?>').showModal()">
                        consultar
                    </button>

                    <form action="{{ route('excluirepi', $epi->id_epi) }}" method="POST"
                        onsubmit="return confirm('Tem certeza que deseja excluir o EPI <?= htmlspecialchars($epi->nome, ENT_QUOTES) ?>?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-excluir">Excluir</button>
                    </form>
                </div>
            </article>

            <dialog id="modalConsultar-<?= $epi->id_epi ?>" class="modalconsultar">
                <button type="button" onclick="document.getElementById('modalConsultar-<?= $epi->id_epi ?>').close()">
                    voltar
                </button>
                <h2>Consultar EPI</h2>

                <h4>Nome</h4>
                <p><?= htmlspecialchars($epi->nome) ?></p>

                <h4>CA</h4>
                <p><?= htmlspecialchars($epi->ca ?? '—') ?></p>

                <h4>Descrição</h4>
                <p><?= htmlspecialchars($epi->descricao) ?></p>

                <h4>Vida Útil</h4>
                <p><?= htmlspecialchars($epi->vida_util) ?></p>

                <h4>Data de Fabricação</h4>
                <p><?= htmlspecialchars($epi->data_fabricacao) ?></p>

                <h4>Quantidade Disponível</h4>
                <p><?= htmlspecialchars($epi->estoque?->quantidade_disponivel ?? 0) ?></p>
            </dialog>

            <dialog id="modalEditar-<?= $epi->id_epi ?>" class="modaleditar">

                <h2>Editar EPI</h2>

                <form action="{{ route('atualizarepi', $epi->id_epi) }}" method="POST"
                    onsubmit="return confirm('Tem certeza que deseja salvar as alterações no EPI <?= htmlspecialchars($epi->nome, ENT_QUOTES) ?>?');">
                    @csrf
                    @method('PUT')

                    <label for="nome_epi_<?= $epi->id_epi ?>">Nome do EPI</label>
                    <input type="text" id="nome_epi_<?= $epi->id_epi ?>" name="nome_epi" maxlength="100"
                        value="<?= htmlspecialchars($epi->nome) ?>" required>
                    <br><br>

                    <label for="ca_<?= $epi->id_epi ?>">CA</label>
                    <input type="text" id="ca_<?= $epi->id_epi ?>" name="ca" maxlength="20"
                        value="<?= htmlspecialchars($epi->ca ?? '') ?>">
                    <br><br>

                    <label for="descricao_<?= $epi->id_epi ?>">Descrição</label>
                    <input type="text" id="descricao_<?= $epi->id_epi ?>" name="descricao" maxlength="300"
                        value="<?= htmlspecialchars($epi->descricao) ?>" required>
                    <br><br>

                    <label for="vida_util_<?= $epi->id_epi ?>">Vida Útil</label>
                    <input type="text" id="vida_util_<?= $epi->id_epi ?>" name="vida_util" maxlength="100"
                        value="<?= htmlspecialchars($epi->vida_util) ?>" required>
                    <br><br>

                    <label for="data_fabricacao_<?= $epi->id_epi ?>">Data de Fabricação</label>
                    <input type="date" id="data_fabricacao_<?= $epi->id_epi ?>" name="data_fabricacao"
                        value="<?= htmlspecialchars($epi->data_fabricacao) ?>" required>
                    <br><br>

                    <label for="quantidade_disponivel_<?= $epi->id_epi ?>">Quantidade Disponível</label>
                    <input type="number" id="quantidade_disponivel_<?= $epi->id_epi ?>" name="quantidade_disponivel"
                        min="0"
                        value="<?= htmlspecialchars($epi->estoques?->first()?->quantidade_disponivel ?? 0) ?>" required>
                    <br><br>

                    <label for="quantidade_minima_<?= $epi->id_epi ?>">Quantidade Mínima</label>
                    <input type="number" id="quantidade_minima_<?= $epi->id_epi ?>" name="quantidade_minima"
                        min="0"
                        value="<?= htmlspecialchars($epi->estoques?->first()?->quantidade_minima ?? 1) ?>">
                    <br><br>

                    <label for="localizacao_<?= $epi->id_epi ?>">Localização</label>
                    <input type="text" id="localizacao_<?= $epi->id_epi ?>" name="localizacao" maxlength="100"
                        value="<?= htmlspecialchars($epi->estoques?->first()?->localizacao ?? '') ?>" required>
                    <br><br>

                    <button type="submit">Salvar Alterações</button>
                    <button type="button" onclick="document.getElementById('modalEditar-<?= $epi->id_epi ?>').close()">
                        Cancelar
                    </button>
                </form>
            </dialog>

            <?php } ?>

            <?php } else { ?>
            <p>Nenhum EPI cadastrado.</p>
            <?php } ?>
        </div>

        <div>
            <button type="button" onclick="document.getElementById('modalCadastroEpi').showModal()">
                Cadastrar Novo EPI
            </button>
        </div>

        <dialog id="modalCadastroEpi">
            <div class="cadastrarepi">
                <h3>Cadastrar Novo EPI</h3>

                <form action="{{ route('cadastrar-epi') }}" method="POST">
                    @csrf

                    <label for="nome_epi">Nome do EPI</label>
                    <input type="text" id="nome_epi" name="nome_epi" maxlength="100"
                        placeholder="Digite o nome do EPI" value="{{ old('nome_epi') }}" required>
                    <br><br>

                    <label for="ca">CA</label>
                    <input type="text" id="ca" name="ca" maxlength="20" placeholder="Digite o CA"
                        value="{{ old('ca') }}">
                    <br><br>

                    <label for="descricao">Descrição</label>
                    <input type="text" id="descricao" name="descricao" maxlength="300"
                        placeholder="Digite a descrição" value="{{ old('descricao') }}" required>
                    <br><br>

                    <label for="vida_util">Vida Útil</label>
                    <input type="text" id="vida_util" name="vida_util" maxlength="100"
                        placeholder="Ex: 12 meses" value="{{ old('vida_util') }}" required>
                    <br><br>

                    <label for="data_fabricacao">Data de Fabricação</label>
                    <input type="date" id="data_fabricacao" name="data_fabricacao"
                        value="{{ old('data_fabricacao') }}" required>
                    <br><br>

                    <label for="quantidade_disponivel">Quantidade Disponível</label>
                    <input type="number" id="quantidade_disponivel" name="quantidade_disponivel" min="0"
                        placeholder="Quantidade inicial" value="{{ old('quantidade_disponivel') }}" required>
                    <br><br>

                    <label for="quantidade_minima">Quantidade Mínima</label>
                    <input type="number" id="quantidade_minima" name="quantidade_minima" min="0"
                        placeholder="Quantidade mínima" value="{{ old('quantidade_minima') }}">
                    <br><br>

                    <label for="localizacao">Localização</label>
                    <input type="text" id="localizacao" name="localizacao" maxlength="100"
                        placeholder="Ex: Almoxarifado" value="{{ old('localizacao') }}">
                    <br><br>

                    <button type="submit">Cadastrar EPI</button>
                    <button type="button"
                        onclick="document.getElementById('modalCadastroEpi').close()">Cancelar</button>
                </form>
            </div>
        </dialog>

    </section>
</body>

</html>
