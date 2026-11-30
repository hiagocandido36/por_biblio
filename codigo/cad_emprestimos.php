<?php
require_once "verificar_sessao.php";
session_start();
require_once "../conexao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Empréstimo</title>
</head>
<body>

    <h2>Cadastro de Empréstimo</h2>

    <form action="salvar_emprestimo.php" method="post">

        Leitor: <br>
        <select name="leitor_id" required>
            <?php
            $sql = "SELECT * FROM leitores";
            $resultado = mysqli_query($conexao, $sql);

            while ($leitor = mysqli_fetch_assoc($resultado)) {
                echo "<option value='" . $leitor['id'] . "'>";
                echo $leitor['nome'];
                echo "</option>";
            }
            ?>
        </select>
        <br><br>

        Livro: <br>
        <select name="livro_id" required>
            <?php
            $sql = "SELECT * FROM livros WHERE quantidade_disponivel > 0";
            $resultado = mysqli_query($conexao, $sql);

            while ($livro = mysqli_fetch_assoc($resultado)) {
                echo "<option value='" . $livro['id'] . "'>";
                echo $livro['titulo'];
                echo "</option>";
            }
            ?>
        </select>
        <br><br>

        Data do Empréstimo: <br>
        <input type="date" name="data_emprestimo" required>
        <br><br>

        Data de Devolução: <br>
        <input type="date" name="data_devolucao_prevista" required>
        <br><br>

        <input type="submit" value="Cadastrar Empréstimo">

    </form>

</body>
</html>