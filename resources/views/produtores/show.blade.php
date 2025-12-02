<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $produtor->nome }}</title>
</head>
<body>
    
    <div> Nome: {{ $produtor->nome }}</div>
    <div> CPF: {{ $produtor->cpf }}</div>
    <div> Data Nascimento: {{ $produtor->dataNascimento }}</div>
    <div> Sexo: {{ $produtor->sexo }}</div>
    <div> E-mail: {{ $produtor->email }}</div>
    <div> Telefone: {{ $produtor->telefone }}</div>
    <div> Logradouro: {{ $produtor->logradouro }}</div>
    <div> Numero: {{ $produtor->numero }}</div>
    <div> Bairro: {{ $produtor->bairro }}</div>
    <div> Cidade: {{ $produtor->cidade }}</div>
    <div> Estado: {{ $produtor->estado }}</div>
    <div> CEP: {{ $produtor->cep }}</div>
    <div> Login: {{ $produtor->login }}</div>
    <div> Senha: {{ $produtor->senha }}</div>

    <a href="{{ route('produtores.index') }}">
        <button>Voltar</button>
    </a>
</body>
</html>