<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <main class="container">
        <section class="cards-estoque">
            <div class="card">
                <div class="card-header">
                    <span class="icone">&#128230;</span>
                    <h3>EPIs em estoque</h3>
                </div>
                <div class="card-body">
                    <p>{{ $totalEmEstoque ?? 5 }}</p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <span class="icone">&#9888;&#65039;</span>
                    <h3>EPIs Abaixo</h3>
                </div>
                <div class="card-body">
                    <p>{{ $totalAbaixo ?? 5 }}</p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <span class="icone">&#10060;</span>
                    <h3>EPIs Esgotado</h3>
                </div>
                <div class="card-body">
                    <p>{{ $totalEsgotado ?? 5 }}</p>
                </div>
            </div>
        </section class="posicao_estoque">
        <h2>Posição atual em estoque</h2>
        <p>Quantidade disponível sincronizada automaticamente com entradas, entregas e devoluções reutilizáveis.</p>
        
        <section>

        </section>
    </main>
</body>

</html>