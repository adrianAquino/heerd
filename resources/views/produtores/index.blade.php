<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Listagem de Produtores</title>
</head>

<body>

    <ul>
        @if ($produtores->isEmpty())
            <p>Nenhum produtor cadastrado.</p>
        @endif
        <a href="{{ route('novo.produtor') }}">
            <button>Criar Produtor</button>
        </a>
        <br>
        <br>

        @foreach ($produtores as $produtor)
            <a href="{{ route('produtores.show', $produtor->codProdutores) }}">
                <button>{{ $produtor->nome }}</button>
            </a>

            <a href="{{ route('produtor.edit', $produtor->codProdutores) }}">
                <button>Editar</button>
            </a>

            <form action="{{ route('excluir.produtor', $produtor->codProdutores) }}" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit">
                    Excluir
                </button>
            </form>
            <br>
        @endforeach

    </ul>
</body>

</html>