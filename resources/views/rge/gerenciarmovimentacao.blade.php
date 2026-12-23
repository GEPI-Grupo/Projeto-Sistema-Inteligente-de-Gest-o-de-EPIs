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
        <?php if (count($movimentacoes) > 0) { ?>
        <h1>Histórico de Movimentações</h1>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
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
                        <td>{{ $movimentacao->id }}</td>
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
</body>
</html>