<?php
// Upload de arquivo em PHP procedural, com move_uploaded_file() (manual de upload).

session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}

function voltar($mensagem){
    $_SESSION['aviso'] = $mensagem;
    header("Location: pedidos.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    voltar('Envie o arquivo pelo formulário.');
}

// requisicao maior que post_max_size chega com $_POST e $_FILES vazios
if(!isset($_FILES['arquivo']) || !is_array($_FILES['arquivo']) || is_array($_FILES['arquivo']['error'])){
    voltar('Arquivo não recebido. Ele pode ser grande demais (máximo 2 MB).');
}

$arquivo = $_FILES['arquivo'];

// Atividade 2: mensagens especificas para cada erro
switch($arquivo['error']){
    case UPLOAD_ERR_OK:
        break;
    case UPLOAD_ERR_NO_FILE:
        voltar('Nenhum arquivo foi escolhido.');
    case UPLOAD_ERR_INI_SIZE:
    case UPLOAD_ERR_FORM_SIZE:
        voltar('O arquivo passa do limite do servidor (upload_max_filesize).');
    case UPLOAD_ERR_PARTIAL:
        voltar('O envio ficou incompleto. Tente novamente.');
    default:
        voltar('Falha no upload. Código: ' . $arquivo['error']);
}

$limite = 2 * 1024 * 1024;
if($arquivo['size'] <= 0 || $arquivo['size'] > $limite){
    voltar('O arquivo deve ter até 2 MB.');
}

// Atividade 3: alem de JPG, PNG e PDF, aceita WEBP (print de celular)
$tipos = [
    'image/jpeg'      => 'jpg',
    'image/png'       => 'png',
    'image/webp'      => 'webp',
    'application/pdf' => 'pdf'
];

// o tipo e conferido pelo conteudo, nao pela extensao nem pelo que o navegador diz
$info = finfo_open(FILEINFO_MIME_TYPE);
if($info === false){
    voltar('A verificação de arquivo falhou.');
}
$mime = finfo_file($info, $arquivo['tmp_name']);

if($mime === false || !isset($tipos[$mime])){
    voltar('Formato inválido: use JPG, PNG, WEBP ou PDF.');
}

require __DIR__ . '/app/consulta.php';

$numero = $_POST['numero'] ?? '';

$pedido = buscar_um($conexao, 'SELECT Id FROM vendas WHERE numero = ? AND usuario = ? LIMIT 1',
    [$numero, $_SESSION['usuario']]);

if(!$pedido){
    voltar('Pedido não encontrado.');
}

$pasta = __DIR__ . '/uploads/';
if(!is_dir($pasta) || !is_writable($pasta)){
    error_log('Tres16: sem permissao de escrita em ' . $pasta);
    voltar('A pasta uploads não existe ou está sem permissão de escrita.');
}

// nome gerado pelo servidor; o nome original do cliente nunca e usado
$nomeNovo = bin2hex(random_bytes(16)) . '.' . $tipos[$mime];
$destino = $pasta . $nomeNovo;

if(!move_uploaded_file($arquivo['tmp_name'], $destino)){
    voltar('Erro ao mover o arquivo para a pasta.');
}

consultar($conexao,
    'INSERT INTO comprovantes (usuario, numero, arquivo, tipo, tamanho, data_envio) VALUES (?, ?, ?, ?, ?, ?)',
    [$_SESSION['usuario'], $numero, $nomeNovo, $mime, $arquivo['size'], date('Y-m-d H:i:s')]);

// Atividade 4: registro simples em texto
file_put_contents($pasta . 'registro.txt',
    date('Y-m-d H:i:s') . ' | ' . $nomeNovo . ' | ' . $arquivo['size'] . " bytes\n",
    FILE_APPEND | LOCK_EX);

voltar('Comprovante enviado com sucesso!');
