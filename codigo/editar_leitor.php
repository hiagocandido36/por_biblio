<?php
require_once "../conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM leitores WHERE id = $id";
$resultado = mysqli_query($conexao, $sql);
$leitor = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Leitor</title>
</head>
<body>

    <h2>Editar Leitor</h2>

    <form action="salvar_edicao_leitor.php" method="post" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $leitor['id'] ?>">

        Nome: <br>
        <input type="text" name="nome" value="<?= $leitor['nome'] ?>" required>
        <br><br>

        E-mail: <br>
        <input type="email" name="email" value="<?= $leitor['email'] ?>" required>
        <br><br>

        Telefone: <br>
        <input type="text" name="telefone" value="<?= $leitor['telefone'] ?>" required>
        <br><br>

        Foto: <br>
        <input type="file" name="foto" accept="image/*">
        <br><br>

        <input type="submit" value="Salvar Alterações">

    </form>

</body>
</html>