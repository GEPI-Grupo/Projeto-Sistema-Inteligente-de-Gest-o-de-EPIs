<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/cadastrar.css') }}">
    <title>Cadastrar</title>
</head>

<body>
    <section class="container">
        <div>
            <?php if (session('sucesso')): ?>
            <p><?php echo htmlspecialchars(session('sucesso')); ?></p>
            <?php endif; ?>

            <?php if ($errors->any()): ?>
            <ul>
                <?php foreach ($errors->all() as $erro): ?>
                <li><?php echo htmlspecialchars($erro); ?></li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>

            <form action="{{ route('cadastrar-usuario') }}" method="POST">
                @csrf
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" maxlength="100" placeholder="Digite seu nome"
                    required>
                <br>
                <br>

                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" maxlength="150" placeholder="Digite sua senha"
                    required>
                <br>
                <br>

                <label for="data_nascimento">Data Nascimento</label>
                <input type="date" id="data" name="data_nascimento" required>
                <br>
                <br>

                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" maxlength="150" placeholder="Digite seu e-mail"
                    required>
                <br>
                <br>
                <label for="cpf">CPF</label>
                <input type="text" id="cpf" name="cpf" maxlength="12" placeholder="Digite seu CPF"
                    required>
                <br>
                <br>

                <label for="Tipo">Tipo</label>
                <select name="tipo" id="tipo">
                    <option value="">selecionar</option>
                    <option value="adm">Administrardor</option>
                    <option value="rge">Gestor</option>
                    <option value="funcionario">Funcionario</option>
                </select>
                <br>
                <br>

                <label for="Status">Status</label>
                <label> Ativo <input type="radio" value="1" name="status" required></label>
                <label> Inativo <input type="radio" value="0" name="status" required> </label>
                <button type="submit"> Cadastrar </button>
            </form>
        </div>
        <br>
        <br>
        <div class="cadastrarepi">

            <form action="{{ route('cadastrar-epi') }}" method="POST">
                @csrf
                <label for="nome_epi">Nome do EPI</label>
                <input type="text" id="nome_epi" name="nome_epi" maxlength="100" placeholder="Digite o nome do EPI"
                    required>
                <br>
                <br>

                <label for="descricao">Descrição</label>
                <input type="text" id="descricao" name="descricao" maxlength="300" placeholder="Digite a descrição"
                    required>
                <br>
                <br>

                <label for="vida_util">Vida Útil</label>
                <input type="text" id="vida_util" name="vida_util" maxlength="100" placeholder="Ex: 12 meses"
                    required>
                <br>
                <br>

                <label for="data_fabricacao">Data de Fabricação</label>
                <input type="date" id="data_fabricacao" name="data_fabricacao" required>
                <br>
                <br>

                <label for="quantidade_disponivel">Quantidade Disponível</label>
                <input type="number" id="quantidade_disponivel" name="quantidade_disponivel" min="0"
                    placeholder="Quantidade inicial" required>
                <br>
                <br>

                <label for="quantidade_minima">Quantidade Mínima</label>
                <input type="number" id="quantidade_minima" name="quantidade_minima" min="0"
                    placeholder="Quantidade mínima">
                <br>
                <br>

                <label for="localizacao">Localização</label>
                <input type="text" id="localizacao" name="localizacao" maxlength="100"
                    placeholder="Ex: Almoxarifado">
                <br>
                <br>

                <button type="submit"> Cadastrar EPI </button>
            </form>

        </div>
        <br>
        <br>

        <div>
            <form action="{{ route('cadastrar-fornecedor') }}" method="POST">
                @csrf
                <label for="nome_fornecedor">Nome do Fornecedor</label>
                <input type="text" id="nome_fornecedor" name="nome_fornecedor" maxlength="100" placeholder="Digite o nome do fornecedor" required>
                <br>
                <br>

                <label for="cnpj">CNPJ</label>
                <input type="text" id="cnpj" name="cnpj" maxlength="14" placeholder="Digite o CNPJ" required>
                <br>
                <br>

                <label for="telefone">Telefone</label>
                <input type="text" id="telefone" name="telefone" maxlength="15" placeholder="Digite o telefone">
                <br>
                <br>

                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" maxlength="150" placeholder="Digite o e-mail">
                <br>
                <br>

                <button type="submit"> Cadastrar Fornecedor </button>
            </form>
        </div>
    </section>

    <br>
    <section class="historico">
        <div>
            <?php if (session('sucesso')) { ?>
            <p><?= session('sucesso') ?></p>
            <?php } ?>

            <?php if ($usuarios->count() > 0) { ?>
            <table border="2">
                <thead>
                    <h1>Historico</h1>
                    <tr>
                        <th>Nome</th>
                        <th>Data Nascimento</th>
                        <th>E-mail</th>
                        <th>CPF</th>
                        <th>Tipo Usuario</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario) { ?>
                    <tr>
                        <td><?= $usuario->nome_usuario ?></td>
                        <td><?= $usuario->data_nascimento ?></td>
                        <td><?= $usuario->email ?></td>
                        <td><?= $usuario->cpf ?></td>
                        <td><?= $usuario->tipo_usuario ?></td>
                        <td>
                            <?php if ($usuario->status == 1) { ?>
                            Ativo
                            <?php } else { ?>
                            Inativo
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            <?php } else { ?>
            <p>Nenhum usuário cadastrado.</p>
            <?php } ?>
        </div>

        <br>
        <br>

        <div>

            <?php if ($epis->count() > 0) { ?>
            <table border="2">
                <thead>
                    <h1>Historico de EPIs</h1>
                    <tr>
                        <th>Nome</th>
                        <th>Descrição</th>
                        <th>Vida Útil</th>
                        <th>Data de Fabricação</th>
                        <th>Quantidade Disponível</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($epis as $epi) { ?>
                    <tr>
                        <td><?= $epi->nome_epi ?></td>
                        <td><?= $epi->descricao ?></td>
                        <td><?= $epi->vida_util ?></td>
                        <td><?= $epi->data_fabricacao ?></td>
                        <td><?= $epi->estoques->sum('quantidade_disponivel') ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            <?php } else { ?>
            <p>Nenhum EPI cadastrado.</p>
            <?php } ?>

        </div>

        <div>
            <?php if ($fornecedores->count() > 0) { ?>
            <table border="2">
                <thead>
                    <h1>Historico de Fornecedores</h1>
                    <tr>
                        <th>Nome</th>
                        <th>CNPJ</th>
                        <th>Telefone</th>
                        <th>E-mail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($fornecedores as $fornecedor) { ?>
                    <tr>
                        <td><?= $fornecedor->nome ?></td>
                        <td><?= $fornecedor->cnpj ?></td>
                        <td><?= $fornecedor->telefone ?></td>
                        <td><?= $fornecedor->email ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            <?php } else { ?>
            <p>Nenhum fornecedor cadastrado.</p>
            <?php } ?>
        </div>

    </section>
</body>

</html>
