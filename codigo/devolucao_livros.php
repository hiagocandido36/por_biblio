<?php
require_once "verificar_sessao.php";
session_start();

require_once "../conexao.php";

$texto = $_GET['texto'] ?? '';

$sql = "SELECT emprestimos.*, leitores.nome, livros.titulo
        FROM emprestimos
        INNER JOIN leitores ON emprestimos.leitor_id = leitores.id
        INNER JOIN livros ON emprestimos.livro_id = livros.id
        WHERE leitores.nome LIKE ?
        OR livros.titulo LIKE ?";

$pesquisa = "%" . $texto . "%";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "ss", $pesquisa, $pesquisa);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Empréstimos</title>
</head>
<body>

    <h2>Empréstimos Cadastrados</h2>

    <form method="GET">
        Pesquisar empréstimo:

        <input type="text" name="texto"
        value="<?= htmlspecialchars($texto) ?>">

        <input type="submit" value="Pesquisar">
    </form>

    <br>

    <a href="emprestimos.php">Cadastrar novo empréstimo</a>

    <hr>

    <?php
    if (mysqli_num_rows($resultado) > 0) {

        while ($emprestimo = mysqli_fetch_assoc($resultado)) {

            echo "Leitor: " . htmlspecialchars($emprestimo['nome']) . "<br>";

            echo "Livro: " . htmlspecialchars($emprestimo['titulo']) . "<br>";

            echo "Data do Empréstimo: " . $emprestimo['data_emprestimo'] . "<br>";

            echo "Devolução Prevista: " . $emprestimo['data_devolucao_prevista'] . "<br>";

            if (!empty($emprestimo['data_devolucao_real'])) {
                echo "Data da Devolução: " . $emprestimo['data_devolucao_real'] . "<br>";
            }

            echo "Status: " . $emprestimo['status'] . "<br>";

            if ($emprestimo['status'] == 'ativo') {

                echo "<a href='emprestimo_devolver.php?id=" . (int)$emprestimo['id'] . "'
                onclick=\"return confirm('Deseja devolver este livro?')\">Devolver</a>";

            } else {

                echo "Livro devolvido.";

            }

            echo "<hr>";
        }

    } else {

        echo "Nenhum empréstimo encontrado.";

    }
    ?>

</body>
</html>