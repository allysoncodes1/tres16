<?php
// Consultas preparadas (protegem contra SQL injection), em estilo procedural.
require __DIR__ . '/cons.php';

$conexao = mysqli_connect($server, $user, $password, $db);
mysqli_set_charset($conexao, 'utf8mb4');

function consultar($conexao, $sql, $valores = []) {
    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_execute($comando, $valores);
    return mysqli_stmt_get_result($comando);
}

function buscar_um($conexao, $sql, $valores = []) {
    return mysqli_fetch_assoc(consultar($conexao, $sql, $valores));
}
