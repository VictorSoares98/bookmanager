<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar</title>
</head>
<body>
    <h1>Novo Livro</h1>

    <form action="/store" method="POST">
        @csrf
        <input type="text" name="titulo" placeholder="Título do Livro">
        <input type="text" name="autor" placeholder="Autor">
        <input type="number" name="ano" placeholder="Ano de Lançamento">

        <button type="submit">Salvar Livro</button>
    </form>

    <a href="/">Voltar</a>
</body>
</html>
