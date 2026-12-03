<?php

session_start();

require __DIR__ . '/app/consulta.php';

$dados = [];
foreach(['nome', 'cpf', 'endereco', 'bairro', 'cidade', 'estado', 'cep'] as $campo){
    $dados[$campo] = trim($_POST[$campo] ?? '');
}

if($dados['nome'] === '' || $dados['cpf'] === ''){
    header("Location: cadastro1.php");
    exit;
}

$linha = buscar_um($conexao, 'SELECT usuario FROM usuarios WHERE cpf = ?', [$dados['cpf']]);

// CPF que ja tem login nao pode ser reaproveitado nem sobrescrito
if($linha && $linha['usuario'] !== null){
    $_SESSION['aviso'] = 'Este CPF já tem cadastro. Entre com o seu login.';
    header("Location: login.php");
    exit;
}

if($linha){
    consultar($conexao,
        'UPDATE usuarios SET nome = ?, endereco = ?, bairro = ?, cidade = ?, estado = ?, cep = ? WHERE cpf = ?',
        [$dados['nome'], $dados['endereco'], $dados['bairro'], $dados['cidade'], $dados['estado'], $dados['cep'], $dados['cpf']]);
}else{
    consultar($conexao,
        'INSERT INTO usuarios (nome, cpf, endereco, bairro, cidade, estado, cep) VALUES (?, ?, ?, ?, ?, ?, ?)',
        array_values($dados));
}

$_SESSION['cpf']  = $dados['cpf'];
$_SESSION['nome'] = $dados['nome'];

header("Location: cadastro2.php");
exit;
