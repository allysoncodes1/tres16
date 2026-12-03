<?php

session_start();

require __DIR__ . '/app/consulta.php';

$login = trim($_POST['login'] ?? '');

$linha = buscar_um($conexao, 'SELECT * FROM acesso WHERE usuario = ?', [$login]);

if(!$linha || !password_verify($_POST['senha'] ?? '', $linha['senha'])){
    header("Location: erro.php");
    exit;
}

session_regenerate_id(true);

// conta ainda sem e-mail confirmado nao entra
if(!$linha['email_verificado']){
    $_SESSION['verificar'] = $linha['usuario'];
    $_SESSION['aviso'] = 'Confirme seu e-mail para entrar. Se precisar, peça um novo código.';
    header("Location: verificar_email.php");
    exit;
}

$_SESSION['usuario'] = $linha['usuario'];

$dados = buscar_um($conexao, 'SELECT cpf FROM usuarios WHERE usuario = ?', [$linha['usuario']]);
$_SESSION['cpf'] = $dados['cpf'] ?? '';

header("Location: index.php");
exit;
