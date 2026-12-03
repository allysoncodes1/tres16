<?php

session_start();

require __DIR__ . '/app/consulta.php';
require __DIR__ . '/app/email.php';

// so chega aqui quem acabou de se cadastrar ou acertou a senha no login
$usuario = $_SESSION['verificar'] ?? '';
$conta = $usuario === '' ? null
    : buscar_um($conexao, 'SELECT * FROM acesso WHERE usuario = ?', [$usuario]);

if(!$conta || $conta['email_verificado']){
    unset($_SESSION['verificar']);
    header("Location: login.php");
    exit;
}

function voltar($mensagem){
    $_SESSION['aviso'] = $mensagem;
    header("Location: verificar_email.php");
    exit;
}

function segundos_para_reenviar($conta){
    if(!$conta['codigo_enviado']) return 0;
    return max(0, strtotime($conta['codigo_enviado']) + CODIGO_ESPERA - time());
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $acao = $_POST['acao'] ?? '';

    if($acao === 'verificar'){

        if($conta['codigo_tentativas'] >= 5){
            voltar('Muitas tentativas. Peça um novo código.');
        }
        if(!$conta['codigo_hash'] || strtotime($conta['codigo_expira']) < time()){
            voltar('O código expirou. Peça um novo.');
        }

        consultar($conexao, 'UPDATE acesso SET codigo_tentativas = codigo_tentativas + 1 WHERE usuario = ?', [$usuario]);

        if(!password_verify(trim($_POST['codigo'] ?? ''), $conta['codigo_hash'])){
            voltar('Código incorreto.');
        }

        consultar($conexao,
            'UPDATE acesso SET email_verificado = 1, codigo_hash = NULL, codigo_expira = NULL, codigo_enviado = NULL, codigo_tentativas = 0 WHERE usuario = ?',
            [$usuario]);

        unset($_SESSION['verificar']);
        $_SESSION['aviso'] = 'E-mail confirmado! Agora é só entrar.';
        header("Location: login.php");
        exit;
    }

    if($acao === 'reenviar' || $acao === 'trocar'){

        $espera = segundos_para_reenviar($conta);
        if($espera > 0){
            voltar("Aguarde $espera segundos para pedir outro código.");
        }

        $email = $conta['email'];

        if($acao === 'trocar'){
            $email = trim($_POST['email'] ?? '');
            if(!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150){
                voltar('Informe um e-mail válido.');
            }
            if(buscar_um($conexao, 'SELECT Id FROM acesso WHERE email = ? AND usuario <> ?', [$email, $usuario])){
                voltar('Esse e-mail já está cadastrado.');
            }
            consultar($conexao, 'UPDATE acesso SET email = ?, codigo_hash = NULL WHERE usuario = ?', [$email, $usuario]);
        }

        voltar(gerar_e_enviar_codigo($conexao, $usuario, $email)
            ? 'Novo código enviado.'
            : 'Não foi possível enviar o e-mail agora. Tente novamente.');
    }

    voltar('Ação inválida.');
}

$aviso = $_SESSION['aviso'] ?? '';
unset($_SESSION['aviso']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar e-mail - Três16</title>
    <link rel="stylesheet" href="css/style.css?v=3">
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container-formulario coluna">
    <form action="verificar_email.php" method="POST">
        <h2>Confirme seu e-mail</h2>
        <p class="etapa-info">Digite o código de 6 dígitos enviado para <strong><?php echo htmlspecialchars($conta['email']); ?></strong></p>
        <?php if($aviso){ ?><p class="aviso"><?php echo htmlspecialchars($aviso); ?></p><?php } ?>
        <input type="hidden" name="acao" value="verificar">
        <input type="text" name="codigo" placeholder="000000" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required>
        <button type="submit">Confirmar</button>
    </form>

    <form action="verificar_email.php" method="POST">
        <input type="hidden" name="acao" value="reenviar">
        <button type="submit" class="botao-secundario">Reenviar código</button>
    </form>

    <form action="verificar_email.php" method="POST">
        <p class="etapa-info">Digitou o e-mail errado?</p>
        <input type="hidden" name="acao" value="trocar">
        <input type="email" name="email" placeholder="E-mail correto" required>
        <button type="submit" class="botao-secundario">Trocar e-mail</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
