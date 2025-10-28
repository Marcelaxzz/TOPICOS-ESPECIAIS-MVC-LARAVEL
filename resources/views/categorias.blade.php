<!DOCTYPE html>
<html>
<head>
    <title>Categorias</title>
</head>
<body>
    <h1>Cadastro de Categorias</h1>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <form action="/categorias" method="POST">
        @csrf
        <input type="text" name="nome" placeholder="Nome da categoria" required>
        <button type="submit">Cadastrar</button>
    </form>

    <h2>Lista de Categorias</h2>
    <ul>
        @foreach($categorias as $categoria)
            <li>{{ $categoria->nome }}</li>
        @endforeach
    </ul>
    <footer style="margin-top:20px; font-size:12px; color:gray;">
    Atividade Tópicos Especiais-MVC Laravel <strong>Marcela Luiza Gonçalves Marques</strong>
</footer>
</body>
</html>
