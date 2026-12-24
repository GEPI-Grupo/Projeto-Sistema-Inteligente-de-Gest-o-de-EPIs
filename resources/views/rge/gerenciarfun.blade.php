<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Gerenciamento de funcionarios</title>
</head>

<body>
    <section class="historico">
        <div>
            <?php if (session('sucesso')) { ?>
            <p><?= htmlspecialchars(session('sucesso')) ?></p>
            <?php } ?>

            <form action="{{ route('gerenciarfun') }}" method="GET" class="barra-pesquisa">
                <input type="text" name="busca" placeholder="Buscar por nome, CPF ou e-mail..."
                    value="{{ request('busca') }}">
                <button type="submit">Pesquisar</button>

                @if (request('busca'))
                    <a href="{{ route('gerenciarfun') }}">Limpar</a>
                @endif
            </form>

            <?php if ($usuarios->count() > 0) { ?>
            <table border="2">
                <thead>
                    <h1>Historico</h1>
                    <tr>
                        <th>Nome</th>
                        <th>Data Nascimento</th>
                        <th>E-mail</th>
                        <th>CPF</th>
                        <th>Setor</th>
                        <th>Cargo</th>
                        <th>Perfil</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario) { ?>
                    <?php if ($usuario->tipo_usuario == 'funcionario') { ?>
                    <tr>
                        <td><?= $usuario->nome ?></td>
                        <td><?= $usuario->data_nascimento ?></td>
                        <td><?= $usuario->email ?></td>
                        <td><?= $usuario->cpf ?></td>
                        <td><?= $usuario->setor ?></td>
                        <td><?= $usuario->cargo ?></td>
                        <td><?= $usuario->tipo_usuario ?></td>
                        <td>
                            <?php if ($usuario->status == 1) { ?>
                            Ativo
                            <?php } else { ?>
                            Inativo
                            <?php } ?>
                        </td>
                        <td>
                            <button type="button" onclick="abrirModalEditar(this)"
                                data-url="<?= route('atualizarfun', $usuario->id_usuario) ?>"
                                data-nome="<?= $usuario->nome ?>" data-nascimento="<?= $usuario->data_nascimento ?>"
                                data-email="<?= $usuario->email ?>" data-cpf="<?= $usuario->cpf ?>"
                                data-setor="<?= $usuario->setor ?>" data-cargo="<?= $usuario->cargo ?>"
                                data-tipo="<?= $usuario->tipo_usuario ?>" data-status="<?= $usuario->status ?>">
                                Editar funcionario
                            </button>
                            |
                            <form action="<?= route('editarfun', $usuario->id_usuario) ?>" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit">
                                    <?php if ($usuario->status == 1) { ?>
                                    Desativar
                                    <?php } else { ?>
                                    Ativar
                                    <?php } ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php } ?>
                    <?php } ?>
                </tbody>
            </table>
            <?php } else { ?>
            <p>Nenhum usuário cadastrado.</p>
            <?php } ?>
            <button type="button" onclick="document.getElementById('modalcadastrarfun').showModal()">
                Cadastrar novo funcionário
            </button>
        </div>

        <dialog id="modalcadastrarfun">
            <div>
                <h2>Cadastrar Novo Funcionário</h2>
                <button type="button" onclick="document.getElementById('modalcadastrarfun').close()">X</button>
            </div>
            <form action="{{ route('usuarios.store') }}" method="POST">
                @csrf
                <div>
                    <label for="nome">Nome Completo:</label>
                    <br>
                    <input type="text" id="nome" name="nome" value="<?= old('nome') ?>" required>
                </div>
                <div>
                    <label for="data_nascimento">Data de Nascimento:</label>
                    <br>
                    <input type="date" id="data_nascimento" name="data_nascimento"
                        value="<?= old('data_nascimento') ?>" required>
                </div>
                <div>
                    <label for="email">E-mail:</label>
                    <br>
                    <input type="email" id="email" name="email" value="<?= old('email') ?>" required>
                </div>
                <div>
                    <label for="cpf">CPF:</label>
                    <br>
                    <input type="text" id="cpf" name="cpf" maxlength="14" value="<?= old('cpf') ?>"
                        required>
                </div>
                <div>
                    <label for="setor">Setor:</label>
                    <br>
                    <input type="text" id="setor" name="setor" value="<?= old('setor') ?>" required>
                </div>
                <div>
                    <label for="cargo">Cargo:</label>
                    <br>
                    <input type="text" id="cargo" name="cargo" value="<?= old('cargo') ?>" required>
                </div>
                <input type="hidden" name="tipo_usuario" value="funcionario">
                <div>
                    <label for="password">Senha de Acesso:</label>
                    <br>
                    <input type="password" id="senha" name="senha" required>
                </div>
                <div>
                    <label for="status">Status:</label><br>
                    <select id="status" name="status" required>
                        <option value="1" selected>Ativo</option>
                        <option value="0">Inativo</option>
                    </select>
                </div>
                <br>
                <div>
                    <button type="button"
                        onclick="document.getElementById('modalcadastrarfun').close()">Cancelar</button>
                    <button type="submit">Salvar Funcionário</button>
                </div>
            </form>
        </dialog>

        <dialog id="modaleditarfun">
            <div>
                <h2>Editar Funcionário</h2>
                <button type="button" onclick="document.getElementById('modaleditarfun').close()">X</button>
            </div>
            <form id="formEditarFuncionario" action="" method="POST">
                @csrf @method('PUT')
                <div>
                    <label for="edit_nome">Nome Completo:</label>
                    <br>
                    <input type="text" id="edit_nome" name="nome" required>
                </div>

                <div> <label for="edit_data_nascimento">Data de Nascimento:</label>
                    <br>
                    <input type="date" id="edit_data_nascimento" name="data_nascimento" required>
                </div>

                <div>
                    <label for="edit_email">E-mail:</label>
                    <br>
                    <input type="email" id="edit_email" name="email" required>
                </div>

                <div>
                    <label for="edit_cpf">CPF:</label>
                    <br>
                    <input type="text" id="edit_cpf" name="cpf" maxlength="11" required>
                </div>

                <div>
                    <label for="edit_setor">Setor:</label>
                    <br>
                    <input type="text" id="edit_setor" name="setor" required>
                </div>

                <div>
                    <label for="edit_cargo">Cargo:</label>
                    <br>
                    <input type="text" id="edit_cargo" name="cargo" required>
                </div>
                <div>
                    <label for="edit_tipo_usuario">Perfil:</label>
                    <br>
                    <select id="edit_tipo_usuario" name="tipo_usuario" required>
                        <option value="funcionario">Funcionário</option>
                        <option value="administrador">Administrador</option>
                    </select>
                </div>
                <div>
                    <label for="edit_password">Nova Senha:</label>

                    <br>
                    <input type="password" id="edit_password" name="senha">
                </div>
                <div>
                    <label for="edit_status">Status:</label>
                    <br>
                    <select id="edit_status" name="status" required>
                        <option value="1">Ativo</option>
                        <option value="0">Inativo</option>
                    </select>
                </div>
                <br>
                <div>
                    <button type="button" onclick="document.getElementById('modaleditarfun').close()">Cancelar
                    </button>

                    <button type="submit">Salvar Alterações</button>
                </div>
            </form>
        </dialog>

        <script>
            function abrirModalEditar(botao) {
                const form = document.getElementById('formEditarFuncionario');

                form.action = botao.dataset.url;

                document.getElementById('edit_nome').value = botao.dataset.nome;

                document.getElementById('edit_data_nascimento').value = botao.dataset.nascimento;

                document.getElementById('edit_email').value = botao.dataset.email;

                document.getElementById('edit_cpf').value = botao.dataset.cpf;

                document.getElementById('edit_setor').value = botao.dataset.setor;

                document.getElementById('edit_cargo').value = botao.dataset.cargo;

                document.getElementById('edit_tipo_usuario').value = botao.dataset.tipo;

                document.getElementById('edit_status').value = botao.dataset.status;

                document.getElementById('edit_password').value = '';

                document.getElementById('modaleditarfun').showModal();

            }
        </script>
</body>

</html>
