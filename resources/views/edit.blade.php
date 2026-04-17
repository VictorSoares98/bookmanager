<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar</title>
</head>
<body>
    <h1>Editar Livro</h1>

    <form action="/update/{{ $book->id }}" method="POST">
        @csrf
        <input type="text" name="titulo" value="{{ $book->titulo }}">
        <input type="text" name="autor" value="{{ $book->autor }}">
        <input type="number" name="ano" value="{{  $book->ano }}">

        <button type="submit">Atualizar</button>
    </form>

    <a href="/">Cancelar</a>
</body>
</html>
