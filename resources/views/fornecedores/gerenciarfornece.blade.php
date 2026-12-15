<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <section>
    <?php if ($fornecedores->count() > 0) { ?>
            <table border="2">
                <thead>
                    <tr>
                    <h1>Historico de Fornecedores</h1>
                        <th>Nome</th>
                        <th>CNPJ</th>
                        <th>Telefone</th>
                        <th>E-mail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($fornecedores as $fornecedor) { ?>
                    <tr>
                        <td><?= $fornecedor->nome_fornecedor ?></td>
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
        <div>
            <button type="submit">Cadastrar Novo Fornecedor</button>
        </div>
    </section>
</body>
</html>