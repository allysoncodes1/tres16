<?php
// A pasta uploads e bloqueada pelo .htaccess; so o dono ve o proprio arquivo, por aqui.

session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}

require __DIR__ . '/app/consulta.php';

$comprovante = buscar_um($conexao, 'SELECT * FROM comprovantes WHERE Id = ? AND usuario = ?',
    [intval($_GET['id'] ?? 0), $_SESSION['usuario']]);

$caminho = $comprovante ? __DIR__ . '/uploads/' . basename($comprovante['arquivo']) : '';

if(!$comprovante || !is_file($caminho)){
    http_response_code(404);
    exit('Comprovante não encontrado.');
}

header('Content-Type: ' . $comprovante['tipo']);
header('Content-Length: ' . filesize($caminho));
header('Content-Disposition: inline; filename="' . $comprovante['arquivo'] . '"');
header('X-Content-Type-Options: nosniff');
readfile($caminho);
