<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Produtor</title>
</head>

<body>

    <h2>Editar Produtor</h2>

    <form action="{{ route('produtor.update', $produtor->codProdutores) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nome:</label>
        <input type="text" name="nome" value="{{ $produtor->nome }}"><br><br>

        <label>CPF:</label>
        <input type="text" name="CPF" value="{{ $produtor->CPF }}"><br><br>

        <label>Data de Nascimento:</label>
        <input type="date" name="dataNascimento" value="{{ $produtor->dataNascimento }}"><br><br>

        <label>Sexo:</label>
        <input type="text" name="sexo" value="{{ $produtor->sexo }}"><br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ $produtor->email }}"><br><br>

        <label>Telefone:</label>
        <input type="text" name="telefone" value="{{ $produtor->telefone }}"><br><br>

        <label>Logradouro:</label>
        <input type="text" name="logradouro" value="{{ $produtor->logradouro }}"><br><br>

        <label>Número:</label>
        <input type="text" name="numero" value="{{ $produtor->numero }}"><br><br>

        <label>Bairro:</label>
        <input type="text" name="bairro" value="{{ $produtor->bairro }}"><br><br>

        <label>Cidade:</label>
        <input type="text" name="cidade" value="{{ $produtor->cidade }}"><br><br>

        <label>Estado:</label>
        <input type="text" name="estado" value="{{ $produtor->estado }}"><br><br>

        <label>CEP:</label>
        <input type="text" name="cep" value="{{ $produtor->cep }}"><br><br>

        <label>Login:</label>
        <input type="text" name="login" value="{{ $produtor->login }}"><br><br>

        <label>Senha:</label>
        <input type="password" name="senha" value="{{ $produtor->senha }}"><br><br>

        <label>Status:</label>
        <select name="produtor_status">
            <option value="Ativo" {{ $produtor->produtor_status == 'Ativo' ? 'selected' : '' }}>Ativo</option>
            <option value="Inativo" {{ $produtor->produtor_status == 'Inativo' ? 'selected' : '' }}>Inativo</option>
        </select>
        <br><br>

        <button type="submit">Salvar Alterações</button>
    </form>

    <br>

    <a href="{{ route('produtores.index') }}">
        <button>Voltar</button>
    </a>

</body>
</html>
