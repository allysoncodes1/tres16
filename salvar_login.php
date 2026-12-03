<?php

session_start();

require __DIR__ . '/app/consulta.php';
require __DIR__ . '/app/email.php';

$usuario = trim($_POST['login'] ?? '');
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';
$cpf = $_SESSION['cpf'] ?? '';

function voltar($mensagem){
    $_SESSION['aviso'] = $mensagem;
    header("Location: cadastro2.php");
    exit;
}

if($cpf === ''){
    header("Location: cadastro1.php");
    exit;
}
if($usuario === '' || mb_strlen($usuario) > 50 || $senha === ''){
    voltar('Informe um login (até 50 caracteres) e uma senha.');
}
if(!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150){
    voltar('Informe um e-mail válido.');
}
if(buscar_um($conexao, 'SELECT Id FROM acesso WHERE usuario = ?', [$usuario])){
    voltar('Esse login já está em uso. Escolha outro.');
}
if(buscar_um($conexao, 'SELECT Id FROM acesso WHERE email = ?', [$email])){
    voltar('Esse e-mail já está cadastrado.');
}

consultar($conexao,
    'INSERT INTO acesso (usuario, senha, email, email_verificado) VALUES (?, ?, ?, 0)',
    [$usuario, password_hash($senha, PASSWORD_DEFAULT), $email]);

consultar($conexao, 'UPDATE usuarios SET usuario = ? WHERE cpf = ? AND usuario IS NULL', [$usuario, $cpf]);

unset($_SESSION['nome'], $_SESSION['cpf']);
$_SESSION['verificar'] = $usuario;

$_SESSION['aviso'] = gerar_e_enviar_codigo($conexao, $usuario, $email)
    ? 'Enviamos um código para o seu e-mail.'
    : 'Cadastro salvo, mas o e-mail não pôde ser enviado. Tente reenviar.';

header("Location: verificar_email.php");
exit;
