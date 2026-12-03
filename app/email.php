<?php
// Envio de e-mail com PHPMailer + SMTP (Metodo B do manual).
use PHPMailer\PHPMailer\PHPMailer;

const CODIGO_VALIDADE = 600;  // segundos (10 minutos)
const CODIGO_ESPERA = 60;     // intervalo minimo entre envios

// A senha fica FORA do htdocs: C:/xampp/config/smtp.php no Windows,
// /Applications/XAMPP/xamppfiles/config/smtp.php no Mac.
function caminho_smtp() {
    $caminho = getenv('TRES16_SMTP_CONFIG');
    return $caminho ?: dirname(__DIR__, 3) . '/config/smtp.php';
}

function enviar_codigo_email($destino, $usuario, $codigo) {
    $autoload = __DIR__ . '/../vendor/autoload.php';
    $arquivo = caminho_smtp();

    if (!is_file($autoload)) {
        error_log('Tres16: vendor/autoload.php nao existe. Rode: composer install');
        return false;
    }
    if (!is_readable($arquivo)) {
        error_log('Tres16: configuracao SMTP nao encontrada em ' . $arquivo);
        return false;
    }

    require_once $autoload;
    $config = require $arquivo;
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = $config['host'] ?? 'smtp.gmail.com';
        $mail->Port = $config['porta'] ?? 587;
        $mail->SMTPAuth = $config['autenticar'] ?? true;
        $mail->SMTPSecure = $config['seguranca'] ?? PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Username = $config['usuario'];
        $mail->Password = $config['senha'];
        $mail->Timeout = 15;
        $mail->CharSet = 'UTF-8';

        $mail->setFrom($config['usuario'], 'Três16');
        $mail->addAddress($destino);
        $mail->isHTML(true);
        $mail->Subject = 'Seu código de verificação - Três16';
        $mail->Body = '<p>Olá, <b>' . htmlspecialchars($usuario) . '</b>!</p>'
            . '<p>Seu código de verificação é:</p>'
            . '<h1 style="letter-spacing:6px">' . $codigo . '</h1>'
            . '<p>Ele vale por 10 minutos. Se você não se cadastrou, ignore esta mensagem.</p>';
        $mail->AltBody = "Olá, $usuario! Seu código de verificação da Três16 é $codigo (vale 10 minutos).";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Erro PHPMailer: ' . $mail->ErrorInfo);
        return false;
    }
}

// Gera um codigo novo, grava somente o hash no banco e envia por e-mail.
function gerar_e_enviar_codigo($conexao, $usuario, $email) {
    $codigo = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

    consultar($conexao,
        'UPDATE acesso SET codigo_hash = ?, codigo_expira = ?, codigo_enviado = ?, codigo_tentativas = 0 WHERE usuario = ?',
        [password_hash($codigo, PASSWORD_DEFAULT),
         date('Y-m-d H:i:s', time() + CODIGO_VALIDADE),
         date('Y-m-d H:i:s'),
         $usuario]);

    if (enviar_codigo_email($email, $usuario, $codigo)) {
        return true;
    }

    // se o envio falhou, o cliente pode tentar de novo sem esperar
    consultar($conexao, 'UPDATE acesso SET codigo_enviado = NULL WHERE usuario = ?', [$usuario]);
    return false;
}
