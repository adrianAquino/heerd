<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Criar Produtor</title>
</head>

<body>
    <form action="{{ route('criar.produtor') }}" method="POST">
        @csrf
        <div>
            <label for="nome">Nome do Produtor</label>
            <input type="text" name="nome" id="nome">
        </div>
        <div>
            <label for="cpf">CPF</label>
            <input type="text" name="cpf" id="cpf">
        </div>
        <div>
            <label for="data_nascimento">Data Nascimento</label>
            <input type="date" name="dataNascimento" id="data_nascimento">
        </div>
        <div>
            <label for="sexo">Sexo</label>
            <input type="text" name="sexo" id="sexo">
        </div>
        <div>
            <label for="email">E-mail</label>
            <input type="email" name="email" id="email">
        </div>
        <div>
            <label for="telefone">Telefone</label>
            <input type="text" name="telefone" id="telefone">
        </div>
        <div>
            <label for="logradouro">Logradouro</label>
            <input type="text" name="logradouro" id="logradouro">
        </div>
        <div>
            <label for="numero">Número:</label>
            <input type="number" name="numero" id="numero">
        </div>
        <div>
            <label for="bairro">Bairro</label>
            <input type="text" name="bairro" id="bairro">
        </div>
        <div>
            <label for="cidade">Cidade</label>
            <input type="text" name="cidade" id="cidade">
        </div>
        <div>
            <label for="estado">Estado</label>
            <input type="text" name="estado" id="estado">
        </div>
        <div>
            <label for="cep">CEP</label>
            <input type="text" name="cep" id="cep">
        </div>
        <div>
            <label for="login">Login</label>
            <input type="text" name="login" id="login">
        </div>
        <div>
            <label for="senha">Senha</label>
            <input type="password" name="senha" id="senha">
        </div>
        <div>
            <label for="ativo">Ativo</label>
            <input type="checkbox" name="ativo" id="ativo" value="'">
        </div>
        <div>
            <button type="submit">Criar</button>
        </div>

    </form>
</body>

</html>