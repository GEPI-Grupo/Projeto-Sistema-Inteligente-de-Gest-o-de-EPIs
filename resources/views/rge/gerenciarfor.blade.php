<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Gerenciar Fornecedor</title>
</head>

<body>
    <section class="historico">
        <div>
            <?php if (session('sucesso')) { ?>
            <p><?= htmlspecialchars(session('sucesso')) ?></p>
            <?php } ?>
            <form action="{{ route('gerenciarfornece') }}" method="GET" class="barra-pesquisa">
                <input type="text" name="busca" placeholder="Buscar por nome ou CNPJ ..."
                    value="{{ request('busca') }}">
                <button type="submit">Pesquisar</button>

                @if (request('busca'))
                    <a href="{{ route('gerenciarfor') }}">Limpar</a>
                @endif
            </form>
        </div>
        <div>
            <h2>Fornecedores Cadastrados</h2>

            <?php if ($fornecedores->count() > 0) { ?>

            <?php foreach ($fornecedores as $fornecedor) { ?>
            <article class="fornecedores">
                <h3><?= htmlspecialchars($fornecedor->nome_fornecedor) ?></h3>
                <p> <strong>Perfil</strong> Fornecedor</p>
                <button type="button"
                    onclick="document.getElementById('modalConsultar-<?= $fornecedor->id_fornecedor ?>').showModal()">
                    Consultar
                </button>
                <button type="button"
                    onclick="document.getElementById('modalAtualizar-<?= $fornecedor->id_fornecedor ?>').showModal()">
                    Atualizar
                </button>
                <button type="submit">Excluir</button>
            </article>

            <dialog id="modalConsultar-<?= $fornecedor->id_fornecedor ?>" class="modalconsultar">
                <button type="button"
                    onclick="document.getElementById('modalConsultar-<?= $fornecedor->id_fornecedor ?>').close()">
                    voltar
                </button>
                <h3><?= htmlspecialchars($fornecedor->nome_fornecedor) ?></h3>
                <p><strong>CNPJ:</strong> <?= htmlspecialchars($fornecedor->cnpj) ?></p>
                <p><strong>E-mail:</strong> <?= htmlspecialchars($fornecedor->email) ?></p>
                <p><strong>Telefone:</strong> <?= htmlspecialchars($fornecedor->telefone) ?></p>
            </dialog>

            <dialog id="modalAtualizar-<?= $fornecedor->id_fornecedor ?>" class="modalatualizar">
                <h3>Atualizar Fornecedor</h3>
                <form action="{{ route('atualizarfor', $fornecedor->id_fornecedor) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <label for="nome_fornecedor">Nome do Fornecedor:</label>
                    <input type="text" name="nome_fornecedor"
                        value="<?= htmlspecialchars($fornecedor->nome_fornecedor) ?>" required>

                    <label for="cnpj">CNPJ:</label>
                    <input type="text" name="cnpj" value="<?= htmlspecialchars($fornecedor->cnpj) ?>" required>

                    <label for="email">E-mail:</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($fornecedor->email) ?>" required>

                    <label for="telefone">Telefone:</label>
                    <input type="text" name="telefone" value="<?= htmlspecialchars($fornecedor->telefone) ?>"
                        required>

                    <button type="submit">Atualizar</button>
                    <button type="button"
                        onclick="document.getElementById('modalAtualizar-<?= $fornecedor->id_fornecedor ?>').close()">Cancelar</button>
                </form>
            </dialog>

            <?php } ?>
            <?php } else { ?>
            <p>Nenhum fornecedor cadastrado</p>
            <?php } ?>
        </div>

        <button type="button" onclick="document.getElementById('modalCadastrar').showModal()">
            Cadastrar Fornecedor
        </button>

        <dialog id="modalCadastrar" class="modalcadastrar">
            <h3>Cadastrar Fornecedor</h3>
            <form action="{{ route('cadastrarfornecedor') }}" method="POST">
                @csrf
                <label for="nome_fornecedor">Nome do Fornecedor:</label>
                <input type="text" name="nome_fornecedor" required>

                <label for="cnpj">CNPJ:</label>
                <input type="text" name="cnpj" required>

                <label for="email">E-mail:</label>
                <input type="email" name="email" required>

                <label for="telefone">Telefone:</label>
                <input type="text" name="telefone" required>

                <button type="submit">Cadastrar</button>
                <button type="button" onclick="document.getElementById('modalCadastrar').close()">Cancelar</button>
            </form>
        </dialog>
    </section>
</body>

</html>
