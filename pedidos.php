<?php

session_start();

include "app/cons.php";
require_once "app/DLL.php";

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}

$usuario = addslashes($_SESSION['usuario']);

$consulta = "SELECT * FROM vendas WHERE usuario = '$usuario' order by numero desc, Id";

$resultado = banco($server, $user, $password, $db, $consulta);

$compras = [];

while($linha = $resultado->fetch_assoc()){

    $compras[$linha['numero']][] = $linha;
}

require __DIR__ . '/app/consulta.php';

$comprovantes = [];

$lista = consultar($conexao, 'SELECT * FROM comprovantes WHERE usuario = ? ORDER BY Id', [$_SESSION['usuario']]);

while($linha = mysqli_fetch_assoc($lista)){

    $comprovantes[$linha['numero']][] = $linha;
}

$aviso = $_SESSION['aviso'] ?? '';
unset($_SESSION['aviso']);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Compras - Três16</title>
    <link rel="stylesheet" href="css/style.css?v=3">
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="carrinho-container">

<h1>Minhas Compras</h1>

<?php if($aviso){ ?><p class="aviso"><?php echo htmlspecialchars($aviso); ?></p><?php } ?>

<?php if(empty($compras)){ ?>

<div class="vazio">
    <p>Você ainda não fez nenhuma compra.</p>
    <a href="produtos.php"><button>Ver Produtos</button></a>
</div>

<?php } else { ?>

<?php foreach($compras as $numero => $itens){ ?>

<div class="item-carrinho">

<div class="item-info">

<h2>Venda <?php echo htmlspecialchars($numero); ?></h2>

<?php foreach($itens as $item){ ?>

<h3>
<?php echo htmlspecialchars($item['produto']); ?> - R$ <?php echo htmlspecialchars($item['valor']); ?>
</h3>

<?php } ?>

<p>
<strong>Pagamento:</strong>
<?php echo htmlspecialchars($itens[0]['pagamento']); ?>
</p>

<p>
<strong>Data:</strong>
<?php echo htmlspecialchars($itens[0]['data']); ?>
</p>

<div class="comprovantes">

<?php foreach($comprovantes[$numero] ?? [] as $i => $c){ ?>
<a href="ver_comprovante.php?id=<?php echo (int) $c['Id']; ?>" target="_blank">
Ver comprovante <?php echo $i + 1; ?> (<?php echo htmlspecialchars(strtoupper(pathinfo($c['arquivo'], PATHINFO_EXTENSION))); ?>)
</a>
<?php } ?>

<form action="enviar_comprovante.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="numero" value="<?php echo htmlspecialchars($numero); ?>">
    <label for="arquivo-<?php echo htmlspecialchars($numero); ?>">Comprovante de pagamento (JPG, PNG, WEBP ou PDF, até 2 MB)</label>
    <input type="file" id="arquivo-<?php echo htmlspecialchars($numero); ?>" name="arquivo" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
    <button type="submit">Enviar comprovante</button>
</form>

</div>

</div>

</div>

<?php } ?>

<?php } ?>

</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>
