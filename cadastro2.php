<?php
session_start();
$aviso = $_SESSION['aviso'] ?? '';
unset($_SESSION['aviso']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Etapa 2</title>
    <link rel="stylesheet" href="css/style.css?v=3">
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container-formulario">
    <form action="salvar_login.php" method="POST">
        <h2>Cadastro - Etapa 2</h2>
        <p class="etapa-info">Criar Acesso</p>
        <?php if($aviso){ ?><p class="aviso"><?php echo htmlspecialchars($aviso); ?></p><?php } ?>
        <input type="text" name="login" placeholder="Crie um login" maxlength="50" required>
        <input type="email" name="email" placeholder="Seu e-mail" maxlength="150" required>
        <input type="password" name="senha" placeholder="Crie uma senha" required>
        <button type="submit">Cadastrar e enviar código</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
