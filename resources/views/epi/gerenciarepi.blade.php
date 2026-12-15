<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <section class="historico">
        <div>
            <?php if (session('sucesso')) { ?>
                <p><?= htmlspecialchars(session('sucesso')) ?></p>
            <?php } ?>

            <?php if ($epis->count() > 0) { ?>
                <table>
                    <thead>
                        <tr>
                            <h2>Historico</h2>
                            <th>Nome</th>
                            <th>Descrição</th>
                            <th>Vida util</th>
                            <th>Data de Fabricação</th>
                            <th>Quantidade Disponivel</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($epis as $epi){ ?>
                            <tr>
                                <td><?= $epi->nome_epi ?></td>
                                <td><?= $epi->descricao ?></td>
                                <td><?= $epi->vida_util ?></td>
                                <td><?= $epi->data_fabricacao ?></td>
                                <td><?= $epi->estoques->sum('qunatidade_disponivel') ?></td>
                            </tr>
                        <?php } ?>    
                    </tbody>
                </table>
                <?php }else{ ?>
                    <p>Nenhum EPI cadastrado.</p>
                <?php } ?>    
        </div>
        <div>
            <button type="submit">Cadastrar Novo EPI</button>
        </div>
    </section>
</body>

</html>