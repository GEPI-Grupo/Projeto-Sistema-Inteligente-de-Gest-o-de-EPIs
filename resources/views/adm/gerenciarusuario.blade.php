<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <main class="container">
        <h2></h2>
        <form action=""  method="GET">
        <input type="text" name="nome" placeholder="Nome" value="{{ request('nome') }}">
        <input type="text" name="cpf" placeholder="CPF" value="{{ request('cpf') }}">
        <input type="text" name="email" placeholder="E-mail" value="{{ request('email') }}">
        <button type="submit">Buscar</button>
    </form>
    </main>
</body>
</html>