<?php
require_once "verificar_sessao.php";
session_start();

require_once "../conexao.php";

// Contar livros
$sql = "SELECT COUNT(*) AS total FROM livros";
$resultado = mysqli_query($conexao, $sql);
$livros = mysqli_fetch_assoc($resultado);

// Contar leitores
$sql = "SELECT COUNT(*) AS total FROM leitores";
$resultado = mysqli_query($conexao, $sql);
$leitores = mysqli_fetch_assoc($resultado);

// Contar empréstimos ativos
$sql = "SELECT COUNT(*) AS total FROM emprestimos WHERE status = 'ativo'";
$resultado = mysqli_query($conexao, $sql);
$ativos = mysqli_fetch_assoc($resultado);

// Contar livros devolvidos
$sql = "SELECT COUNT(*) AS total FROM emprestimos WHERE status = 'devolvido'";
$resultado = mysqli_query($conexao, $sql);
$devolvidos = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Inicial</title>
</head>
<body>

    <h2>Painel Inicial - Biblioteca</h2>

    <h3>Bem-vindo ao Sistema de Biblioteca!</h3>

    <hr>

    <h3>Resumo do Sistema</h3>

    <?php
    echo "Total de livros: " . $livros['total'] . "<br><br>";

    echo "Total de leitores: " . $leitores['total'] . "<br><br>";

    echo "Empréstimos ativos: " . $ativos['total'] . "<br><br>";

    echo "Livros devolvidos: " . $devolvidos['total'] . "<br><br>";
    ?>

    <hr>

    <h3>Menu</h3>

    <a href="cadastrar_livro.php">Cadastrar Livro</a>
    <br><br>

    <a href="listar_livros.php">Listar Livros</a>
    <br><br>

    <a href="cadastrar_leitor.php">Cadastrar Leitor</a>
    <br><br>

    <a href="leitores.php">Listar Leitores</a>
    <br><br>

    <a href="emprestimos.php">Cadastrar Empréstimo</a>
    <br><br>

    <a href="listar_emprestimos.php">Listar Empréstimos</a>
    <br><br>

    <a href="logout.php">Sair do Sistema</a>

</body>
</html>