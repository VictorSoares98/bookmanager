<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulado</title>
</head>
<body>
    <h1>Livros Cadastrados</h1>
    <a href="/create">Novo Livro</a>

    <ul>
        @foreach($books as $book)
            <li>
                {{ $book->titulo }} - {{ $book->autor}} ({{ $book->ano }})

                <a href="/edit/{{ $book->id }}">Editar</a>

                <form action="/delete/{{ $book->id }}"  method="POST", style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Excluir</button>
                </form>
            </li>
        @endforeach
    </ul>
</body>
</html>
