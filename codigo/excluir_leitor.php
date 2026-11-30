<?php
require_once "verificar_sessao.php";
session_start();

require_once "../conexao.php";

$id = $_GET['id'];

$sql = "DELETE FROM leitores WHERE id = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $id);

mysqli_stmt_execute($comando);

header("Location: leitores.php");
exit;
?>