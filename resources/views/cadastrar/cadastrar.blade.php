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


    </section>

    <br>
    <section class="historico">
        <div>
            <?php if (session('sucesso')) { ?>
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



    </section>
</body>

</html>
