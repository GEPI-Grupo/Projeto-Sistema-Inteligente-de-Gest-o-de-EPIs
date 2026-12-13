<!DOCTYPE html>
<html lang="en">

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
                        <td> <a href='#'>Editar</a> | <a href='#'>Desativar</a> </td>
                    </tr>
                    <?php } ?>
                    <?php } ?>
                </tbody>
            </table>
            <?php } else { ?>
            <p>Nenhum usuário cadastrado.</p>
            <?php } ?>
            <button type="submit">Cadastrar novo funcionário</button>
        </div>
</body>

</html>
